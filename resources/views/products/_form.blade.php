<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name', $product?->name) }}" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
        <select name="category_id" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id', $product?->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Jenis Tembakau <span class="text-danger">*</span></label>
        <input type="text" name="tobacco_type" value="{{ old('tobacco_type', $product?->tobacco_type) }}" class="form-control" placeholder="Gunung / Tegal / Sawah" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Varietas</label>
        <input type="text" name="variety" value="{{ old('variety', $product?->variety) }}" class="form-control" placeholder="Contoh: Prancak 95">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Kualitas / Grade <span class="text-danger">*</span></label>
        <select name="grade" class="form-select" required>
            @foreach($grades as $grade)
                <option value="{{ $grade }}" {{ old('grade', $product?->grade) === $grade ? 'selected' : '' }}>{{ $grade }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Berat Kemasan <span class="text-danger">*</span></label>
        <input type="number" step="0.01" name="weight" value="{{ old('weight', $product?->weight ?? 50) }}" class="form-control" required>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Satuan Berat <span class="text-danger">*</span></label>
        <select name="weight_unit" class="form-select" required>
            @foreach(['kg', 'kuintal', 'ton'] as $unit)
                <option value="{{ $unit }}" {{ old('weight_unit', $product?->weight_unit ?? 'kg') === $unit ? 'selected' : '' }}>{{ $unit }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Harga Awal / kg (Rp) <span class="text-danger">*</span></label>
        <input type="number" step="500" name="initial_price" value="{{ old('initial_price', $product?->initial_price) }}" class="form-control" required>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Stok Tersedia <span class="text-danger">*</span></label>
        <input type="number" step="0.01" name="stock" value="{{ old('stock', $product?->stock) }}" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Kecamatan Asal <span class="text-danger">*</span></label>
        <select name="origin_kecamatan" class="form-select" required>
            @foreach($kecamatans as $kec)
                <option value="{{ $kec }}" {{ old('origin_kecamatan', $product?->origin_kecamatan) === $kec ? 'selected' : '' }}>{{ $kec }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-5">
        <label class="form-label fw-semibold">Detail Lokasi Asal <span class="text-danger">*</span></label>
        <input type="text" name="origin_location" value="{{ old('origin_location', $product?->origin_location) }}" class="form-control" placeholder="Desa / Dusun, Kecamatan" required>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Status Produk <span class="text-danger">*</span></label>
        <select name="status" class="form-select" required>
            @foreach(['active' => 'Aktif', 'draft' => 'Draft', 'sold_out' => 'Habis', 'archived' => 'Arsip'] as $val => $label)
                <option value="{{ $val }}" {{ old('status', $product?->status ?? 'active') === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Deskripsi Produk <span class="text-danger">*</span></label>
        <textarea name="description" rows="4" class="form-control" required>{{ old('description', $product?->description) }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Foto Produk (Maks 5 file, JPG/PNG/WEBP maks 2MB)</label>
        <input type="file" name="images[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
    </div>
</div>
