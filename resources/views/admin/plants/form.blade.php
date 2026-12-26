<div class="mb-3">
    <label class="form-label">Nama Tanaman <span class="text-danger">*</span></label>
    <input type="text"
           name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $plant?->name) }}"
           placeholder="Contoh: Tomat"
           required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama Ilmiah</label>
    <input type="text"
           name="scientific_name"
           class="form-control @error('scientific_name') is-invalid @enderror"
           value="{{ old('scientific_name', $plant?->scientific_name) }}"
           placeholder="Contoh: Solanum lycopersicum">
    @error('scientific_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Dukungan AI --}}
<div class="mb-3">
    <label for="crop_code" class="form-label">
        Dukungan Diagnosis AI
    </label>

    <select name="crop_code"
            id="crop_code"
            class="form-select @error('crop_code') is-invalid @enderror">

        <option value=""
            @selected(old('crop_code', $plant?->crop_code) === null ||
                      old('crop_code', $plant?->crop_code) === '')>
            Tidak didukung AI
        </option>

        <option value="tomato"
            @selected(old('crop_code', $plant?->crop_code) === 'tomato')>
            Tomat
        </option>

        <option value="potato"
            @selected(old('crop_code', $plant?->crop_code) === 'potato')>
            Kentang
        </option>

        <option value="maize"
            @selected(old('crop_code', $plant?->crop_code) === 'maize')>
            Jagung
        </option>
    </select>

    @error('crop_code')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <small class="text-muted">
        Pilih jenis tanaman yang didukung oleh layanan AI.
        Kosongkan jika tanaman belum didukung.
    </small>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi Tanaman</label>
    <textarea name="description"
              rows="4"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Tuliskan informasi singkat tentang tanaman...">{{ old('description', $plant?->description) }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Foto Tanaman</label>
    <input type="file"
           name="image"
           accept=".jpg,.jpeg,.png,.webp"
           class="form-control @error('image') is-invalid @enderror">
    <small class="text-muted">Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>

    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if ($plant?->image)
        <div class="mt-3">
            <img src="{{ asset('storage/' . $plant->image) }}"
                 alt="{{ $plant->name }}"
                 style="width:120px;height:100px;object-fit:cover;border-radius:10px;">
        </div>
    @endif
</div>

<div class="mb-4">
    <label class="form-label">Status Tanaman</label>
    <select name="is_active" class="form-select" required>
        <option value="1" @selected((string) old('is_active', $plant?->is_active ?? 1) === '1')>
            Aktif
        </option>
        <option value="0" @selected((string) old('is_active', $plant?->is_active ?? 1) === '0')>
            Nonaktif
        </option>
    </select>
</div>
