<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Diagnosis;
use App\Models\Plant;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DiagnosisController extends Controller
{
    public function create(Request $request): View
    {
        // Ambil semua tanaman yang aktif dari database
        $plants = Plant::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Ambil hasil diagnosis jika ada parameter diagnosis
        $diagnosis = null;

        if ($request->filled('diagnosis')) {
            $diagnosis = Diagnosis::where('user_id', auth()->id())
                ->find($request->integer('diagnosis'));
        }

        // Kirim data tanaman dan diagnosis ke halaman Blade
        return view('farmer.diagnoses.create', compact(
            'plants',
            'diagnosis'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'plant' => [
            'required',
            'string',
            'exists:plants,name',
        ],
        'image' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
            ],
        ], [
            'plant.required' => 'Silakan pilih jenis tanaman.',
            'plant.exists' => 'Tanaman yang dipilih tidak valid.',
            'image.required' => 'Silakan unggah foto tanaman.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'image.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $plant = Plant::where('name', $validated['plant'])
            ->where('is_active', true)
            ->first();

        if (! $plant) {
            return back()
                ->withInput()
                ->withErrors([
                    'plant' => 'Tanaman tidak ditemukan atau sedang tidak aktif.',
                ]);
        }

        if (empty($plant->crop_code)) {
            return back()
                ->withInput()
                ->withErrors([
                    'plant' => 'Tanaman ini belum didukung oleh layanan diagnosis AI.',
                ]);
        }

        $imagePath = $request->file('image')
            ->store('diagnoses', 'public');

        try {
            $diagnosis = Diagnosis::create([
                'user_id' => $request->user()->id,
                'plant' => $validated['plant'],
                'image_path' => $imagePath,
                'status' => 'pending',
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($imagePath);

            throw $exception;
        }

        try {
            $imageContents = file_get_contents(
                $request->file('image')->getRealPath()
            );

            if ($imageContents === false) {
                throw new \RuntimeException('Foto gagal dibaca.');
            }

            $response = Http::withOptions([
                'verify' => 'C:\php\extras\ssl\cacert.pem',
            ])
                ->connectTimeout(20)
                ->timeout(120)
                ->withToken(config('services.plant_health.key'))
                ->attach(
                    'image',
                    $imageContents,
                    $request->file('image')->getClientOriginalName()
                )
                ->post(
                    config('services.plant_health.url'),
                    ['crop' => $plant->crop_code]
                );

            $data = $response->json();

            Log::info('Respons JSON PlantHealthEngine', [
                'diagnosis_id' => $diagnosis->id,
                'response' => $data,
            ]);

            if (! $response->successful() || ! is_array($data)) {
                $diagnosis->update([
                    'status' => 'failed',
                ]);

                Log::warning('PlantHealthEngine diagnosis failed', [
                    'http_status' => $response->status(),
                    'diagnosis_id' => $diagnosis->id,
                ]);

                return redirect()
                    ->route('farmer.diagnoses.create', [
                        'diagnosis' => $diagnosis->id,
                    ])
                    ->with(
                        'error',
                        'Analisis AI belum berhasil. Foto tetap tersimpan. Silakan coba lagi nanti.'
                    );
            }

            $result = $data['result'] ?? null;
            $disease = $data['disease'] ?? null;
            $treatment = $data['treatment'] ?? [];

            if (! in_array($result, ['ok', 'uncertain', 'not_a_plant'], true)) {
                $diagnosis->update([
                    'status' => 'failed',
                ]);

                return redirect()
                ->route('farmer.diagnoses.create', ['diagnosis' => $diagnosis->id])
                ->with(
                    'error',
                    'Respons AI tidak dikenali. Foto tetap tersimpan.'
                    );
            }

            
            $diseaseTranslations = [
                'leaf_mold' => 'Kapang Daun Tomat',
                'early_blight' => 'Bercak Kering Awal',
                'late_blight' => 'Hawar Daun',
                'bacterial_spot' => 'Bercak Bakteri',
                'healthy' => 'Tanaman Sehat',
            ];

            $diseaseKey = Str::of((string) $disease)
                ->lower()
                ->replace(' ', '_')
                ->toString();

            $translatedDisease = $disease
                ? ($diseaseTranslations[$diseaseKey]
                    ?? Str::of($disease)->replace('_', ' ')->title()->toString())
                : null;
            
            $recommendations = [];

            if ($result === 'ok') {
                $cure = is_string($treatment['cure'] ?? null)
                    ? trim($treatment['cure'])
                    : '';

                $prevention = is_string($treatment['prevention'] ?? null)
                    ? trim($treatment['prevention'])
                    : '';

                // Rekomendasi penanganan
                if ($cure !== '') {
                    $translatedCure = $this->translateToIndonesian($cure);

                    if ($translatedCure !== null) {
                        $recommendations[] =
                            'Penanganan: ' . $translatedCure;
                    } elseif ($diseaseKey === 'leaf_mold') {
                        $recommendations[] =
                            'Penanganan: Buang dan musnahkan daun yang terinfeksi. '
                            . 'Perbaiki sirkulasi udara dan kurangi kelembapan. '
                            . 'Gunakan fungisida yang sesuai dengan petunjuk label produk.';
                    } elseif ($diseaseKey === 'late_blight') {
                        $recommendations[] =
                            'Penanganan: Pangkas dan musnahkan bagian tanaman yang terinfeksi. '
                            . 'Hindari penyiraman yang membasahi daun dan gunakan fungisida '
                            . 'yang terdaftar untuk tanaman serta penyakit tersebut sesuai petunjuk label.';
                    } else {
                        $recommendations[] =
                            'Penanganan: Terjemahan belum tersedia. '
                            . 'Informasi asli: ' . $cure;
                    }
                }

                // Rekomendasi pencegahan
                if ($prevention !== '') {
                    $translatedPrevention =
                        $this->translateToIndonesian($prevention);

                    if ($translatedPrevention !== null) {
                        $recommendations[] =
                            'Pencegahan: ' . $translatedPrevention;
                    } elseif ($diseaseKey === 'leaf_mold') {
                        $recommendations[] =
                            'Pencegahan: Berikan jarak tanam yang cukup, '
                            . 'jaga sirkulasi udara, hindari penyiraman langsung ke daun, '
                            . 'bersihkan sisa tanaman, dan gunakan bibit sehat.';
                    } elseif ($diseaseKey === 'late_blight') {
                        $recommendations[] =
                            'Pencegahan: Gunakan bibit sehat, jaga kebersihan lahan, '
                            . 'berikan jarak tanam yang cukup, hindari kelembapan berlebihan, '
                            . 'dan pantau tanaman secara rutin.';
                    } else {
                        $recommendations[] =
                            'Pencegahan: Terjemahan belum tersedia. '
                            . 'Informasi asli: ' . $prevention;
                    }
                }

                // Terjemahan nama bahan aktif
                if (
                    ! empty($treatment['recommended_sprays'])
                    && is_array($treatment['recommended_sprays'])
                ) {
                    $sprayTranslations = [
                        'copper hydroxide' =>
                            'Tembaga hidroksida (Copper hydroxide)',

                        'copper oxychloride' =>
                            'Tembaga oksiklorida (Copper oxychloride)',

                        'metalaxyl + mancozeb combination fungicide' =>
                            'Fungisida kombinasi metalaksil + mankozeb',

                        'metalaxyl' =>
                            'Metalaksil (Metalaxyl)',

                        'mancozeb' =>
                            'Mankozeb (Mancozeb)',
                    ];

                    $sprays = array_map(
                        function ($spray) use ($sprayTranslations) {
                            $original = trim((string) $spray);
                            $key = strtolower($original);

                            return $sprayTranslations[$key] ?? $original;
                        },
                        $treatment['recommended_sprays']
                    );

                    $recommendations[] =
                        'Bahan aktif yang direkomendasikan: '
                        . implode(', ', $sprays);
                }
            }

            $recommendation = match ($result) {
                'not_a_plant' =>
                    'Foto tidak terdeteksi sebagai tanaman. Silakan unggah foto daun atau bagian tanaman yang terlihat jelas.',
                'uncertain' =>
                    'Hasil AI belum meyakinkan. Ambil foto yang lebih jelas dan konsultasikan dengan penyuluh pertanian.',
                default => implode("\n\n", $recommendations),
            };

            $diagnosis->update([
                'predicted_disease' => $result === 'not_a_plant'
                    ? null
                    : $translatedDisease,

                'confidence' => isset($data['confidence'])
                    ? (float) $data['confidence']
                    : null,

                'recommendation' => $recommendation,
                'status' => 'completed',
            ]);

            return redirect()
                ->route('farmer.diagnoses.create', [
                    'diagnosis' => $diagnosis->id,
                ])
                ->with(
                    'success',
                    match ($result) {
                        'ok' => 'Analisis AI berhasil. Hasil diagnosis sudah disimpan.',
                        'uncertain' => 'Analisis selesai, tetapi hasilnya belum meyakinkan.',
                        'not_a_plant' => 'Foto tidak dikenali sebagai tanaman. Silakan unggah foto tanaman yang jelas.',
                    }
                );
        } catch (ConnectionException $exception) {
            $diagnosis->update([
                'status' => 'failed',
            ]);

            Log::warning('PlantHealthEngine connection failed', [
                'diagnosis_id' => $diagnosis->id,
                'message' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('farmer.diagnoses.history')
                ->with(
                    'error',
                    'Layanan AI tidak dapat dihubungi. Foto tetap tersimpan. Silakan coba lagi nanti.'
                );
        } catch (\Throwable $exception) {
            $diagnosis->update([
                'status' => 'failed',
            ]);

            Log::error('Unexpected diagnosis error', [
                'diagnosis_id' => $diagnosis->id,
                'message' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('farmer.diagnoses.history')
                ->with(
                    'error',
                    'Terjadi kesalahan saat memproses diagnosis. Foto tetap tersimpan.'
                );
        }
    }

    public function history(): View
    {
        $diagnoses = Diagnosis::where('user_id', auth()->id())
            ->latest()
            ->paginate(8);

        return view('farmer.diagnoses.history', compact('diagnoses'));
    }

    
    
    private function translateToIndonesian(string $text): ?string
    {
        if (trim($text) === '') {
            return null;
        }

        $url = config('services.libretranslate.url');
        $apiKey = config('services.libretranslate.api_key');

        if (empty($url)) {
            Log::error('URL LibreTranslate belum dikonfigurasi.');
            return null;
        }

        try {
            $payload = [
                'q' => $text,
                'source' => 'en',
                'target' => 'id',
                'format' => 'text',
            ];

            if (! empty($apiKey)) {
                $payload['api_key'] = $apiKey;
            }

            $response = Http::asJson()
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(30)
                ->post($url, $payload);

            if (! $response->successful()) {
                Log::warning('Penerjemahan LibreTranslate gagal.', [
                    'http_status' => $response->status(),
                    'response' => substr($response->body(), 0, 500),
                ]);

                return null;
            }

            $translated = $response->json('translatedText');

            if (! is_string($translated) || trim($translated) === '') {
                Log::warning('Respons LibreTranslate tidak memiliki translatedText.', [
                    'response' => substr($response->body(), 0, 500),
                ]);

                return null;
            }

            return trim($translated);

        } catch (\Throwable $exception) {
            Log::warning('Layanan LibreTranslate tidak tersedia.', [
                'message' => $exception->getMessage(),
            ]);

            return null;
        }
    }

}
