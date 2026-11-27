@extends('layouts.app')

@section('title', 'Tambah Barang Baru')

@section('content')
<style>
    .form-page-container {
        width: 100%;
        padding-bottom: 40px;
    }
    .form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    body.dark-mode .form-card {
        background: #1e293b;
        border-color: rgba(255, 255, 255, 0.08);
    }
    .step-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .step-badge-group {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .step-number {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background-color: #2F3185;
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .step-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }
    body.dark-mode .step-title {
        color: #f1f5f9;
    }
    .status-pill {
        background: #f1f5f9;
        color: #64748b;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 20px;
    }
    body.dark-mode .status-pill {
        background: #334155;
        color: #cbd5e1;
    }
    .form-label-custom {
        font-size: 0.88rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
        display: block;
    }
    body.dark-mode .form-label-custom {
        color: #cbd5e1;
    }
    .form-control-custom,
    .form-select-custom {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 0.92rem;
        color: #1e293b;
        background-color: #ffffff;
        width: 100%;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    .form-control-custom:focus,
    .form-select-custom:focus {
        border-color: #2F3185;
        outline: none;
        box-shadow: 0 0 0 3px rgba(47, 49, 133, 0.12);
    }
    body.dark-mode .form-control-custom,
    body.dark-mode .form-select-custom {
        background-color: #0f172a;
        border-color: #334155;
        color: #f8fafc;
    }
    .price-input-group {
        display: flex !important;
        flex-wrap: nowrap !important;
        align-items: stretch;
        width: 100%;
    }
    .price-input-group .price-prefix {
        display: inline-flex;
        align-items: center;
        background-color: #f1f5f9;
        color: #475569;
        font-weight: 600;
        font-size: 0.92rem;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-right: none;
        border-radius: 8px 0 0 8px;
        white-space: nowrap;
    }
    body.dark-mode .price-input-group .price-prefix {
        background-color: #1e293b;
        color: #94a3b8;
        border-color: #334155;
    }
    .price-input-group .price-input {
        border-radius: 0 8px 8px 0 !important;
        flex: 1 1 auto;
        min-width: 0;
        width: auto !important;
    }
    .helper-text-custom {
        font-size: 0.78rem;
        color: #64748b;
        margin-top: 5px;
        display: block;
    }
    .required-hint {
        font-size: 0.78rem;
        color: #64748b;
        display: block;
        margin-top: 4px;
    }
    .photo-dropzone.is-invalid {
        border-color: #dc3545;
        background-color: rgba(220, 53, 69, 0.04);
    }
    .unsaved-changes-dialog {
        width: min(440px, calc(100% - 32px));
        max-width: 100%;
        border: 0;
        border-radius: 14px;
        padding: 24px;
        color: #1e293b;
        background: #ffffff;
        box-shadow: 0 18px 50px rgba(15, 23, 42, 0.24);
    }
    .unsaved-changes-dialog::backdrop {
        background: rgba(15, 23, 42, 0.48);
        backdrop-filter: blur(2px);
    }
    body.dark-mode .unsaved-changes-dialog {
        color: #f1f5f9;
        background: #1e293b;
    }
    body.dark-mode .helper-text-custom {
        color: #94a3b8;
    }
    .photo-dropzone {
        border: 1.5px dashed #cbd5e1;
        border-radius: 10px;
        padding: 24px 16px;
        text-align: center;
        background-color: #fafbfc;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .photo-dropzone:hover {
        background-color: #f1f5f9;
        border-color: #2F3185;
    }
    body.dark-mode .photo-dropzone {
        background-color: #0f172a;
        border-color: #334155;
    }
    .btn-brand-primary {
        background-color: #2F3185 !important;
        border-color: #2F3185 !important;
        color: #ffffff !important;
        font-weight: 600;
        border-radius: 8px;
        padding: 9px 20px;
    }
    .btn-brand-primary:hover {
        background-color: #24266b !important;
        border-color: #24266b !important;
    }
    .btn-cancel-custom {
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        font-weight: 600;
        border-radius: 8px;
        padding: 9px 20px;
    }
    .btn-cancel-custom:hover {
        background-color: #f8fafc;
        color: #0f172a;
    }
    body.dark-mode .btn-cancel-custom {
        background-color: #1e293b;
        border-color: #475569;
        color: #f1f5f9;
    }
    .brand-photo-card {
        border: 1px solid #1CBDB3;
        background: rgba(28, 189, 179, 0.08);
        border-radius: 8px;
    }
    body.dark-mode .brand-photo-card {
        background: rgba(28, 189, 179, 0.15);
        border-color: #1CBDB3;
    }
    .autocomplete-wrapper {
        position: relative;
    }
    .autocomplete-menu {
        position: absolute;
        z-index: 1060;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        max-height: 220px;
        overflow-y: auto;
        padding: 6px;
        border: 1px solid var(--border, #dee2e6);
        border-radius: 8px;
        background: var(--card-bg, #ffffff);
        color: var(--text, #2d2d2d);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }
    .autocomplete-menu.unit-row-autocomplete-menu {
        position: fixed;
        right: auto;
    }
    body.dark-mode .autocomplete-menu {
        background: #1e293b;
        color: #f8fafc;
        border-color: rgba(255, 255, 255, 0.12);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
    }
    .autocomplete-item {
        display: block;
        width: 100%;
        padding: 8px 12px;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: inherit;
        text-align: left;
        font-size: 0.9rem;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .autocomplete-item:hover,
    .autocomplete-item.active,
    .autocomplete-item:focus {
        background: var(--primary-soft, #f0ece5);
        color: var(--primary, #8f795d);
        outline: none;
    }
    body.dark-mode .autocomplete-item:hover,
    body.dark-mode .autocomplete-item.active,
    body.dark-mode .autocomplete-item:focus {
        background: rgba(212, 185, 141, 0.18);
        color: #e2cb9f;
    }
</style>

@php
    $initialQuantity = (int) old('quantity', 1);
    $initialPurchasePrice = old('purchase_price');
    $initialCodes = old('codes');
    if (!is_array($initialCodes) || empty($initialCodes)) {
        $initialCodes = App\Models\Item::generateCodes(max(1, $initialQuantity));
    } else {
        $seen = [];
        $fixedCodes = [];
        foreach ($initialCodes as $c) {
            $clower = mb_strtolower(trim((string)$c));
            if ($clower === '' || in_array($clower, $seen, true)) {
                $replacement = App\Models\Item::generateCodes(1, array_merge($seen, $fixedCodes))[0];
                $fixedCodes[] = $replacement;
                $seen[] = mb_strtolower($replacement);
            } else {
                $fixedCodes[] = (string)$c;
                $seen[] = $clower;
            }
        }
        $initialCodes = $fixedCodes;
    }
    $initialUnitLocations = old('unit_locations', []);
    $initialUnitLocations = is_array($initialUnitLocations) ? $initialUnitLocations : [];
    $initialBrand = old('brand', '');
    $startCode = $initialCodes[0] ?? App\Models\Item::generateCode();
@endphp

<div class="form-page-container">
    <!-- Top Back Link -->
    <div class="mb-3">
        <a href="{{ route('items.index') }}" class="text-decoration-none fw-semibold small" style="color: #2F3185;">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Barang
        </a>
    </div>

    <!-- Page Header -->
    <div class="mb-4">
        <h2 class="fw-bold mb-1" style="color: #1e293b; font-size: 1.75rem;">Tambah Barang Baru</h2>
    </div>

    <div class="alert alert-info mb-4" role="note">
        <i class="bi bi-info-circle me-1"></i>
        Lengkapi formulir dan klik <strong>Simpan barang</strong> sebelum berpindah ke menu lain. Isian yang belum tersimpan dapat terhapus dan perlu diulang.
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <div class="fw-semibold mb-1">Terjadi kesalahan pada input:</div>
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div id="clientValidationAlert" class="alert alert-danger mb-4 d-none" role="alert" aria-live="assertive"></div>

    <form id="itemCreateForm" action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf

        <!-- Nilai default tersembunyi untuk satuan, kondisi, status -->
        <input type="hidden" name="unit" value="{{ old('unit', 'pcs') }}">
        <input type="hidden" name="condition" value="{{ old('condition', 'Baik') }}">
        <input type="hidden" name="status" value="{{ old('status', 'Tersedia') }}">

        <!-- Container Hidden Codes untuk Pengiriman Form -->
        <div id="hiddenCodesContainer">
            @foreach($initialCodes as $code)
                <input type="hidden" name="codes[]" value="{{ $code }}">
            @endforeach
        </div>

        <!-- 1. INFORMASI UTAMA -->
        <div class="form-card">
            <div class="step-header">
                <div class="step-badge-group">
                    <span class="step-number">1</span>
                    <h5 class="step-title">Informasi utama</h5>
                </div>
            </div>

            <div class="row g-3">
                <!-- Baris 1: Nama Barang & Jumlah Unit -->
                <div class="col-md-8">
                    <label class="form-label-custom" for="itemName">
                        Nama barang <span class="text-danger">*</span>
                    </label>
                    <div class="autocomplete-wrapper" id="itemNamePicker">
                        <input type="text" 
                               id="itemName" 
                               name="name" 
                               class="form-control-custom" 
                               value="{{ old('name') }}" 
                               placeholder="Kalkulator" 
                               autocomplete="off" 
                               maxlength="255" 
                               aria-expanded="false" 
                               aria-controls="itemNameMenu" 
                               required>
                        <div id="itemNameMenu" class="autocomplete-menu" hidden>
                            <input type="search" id="itemNameSearch" class="form-control form-control-sm mb-2" placeholder="Cari nama barang..." autocomplete="off">
                            <button type="button" id="addItemName" class="btn btn-sm btn-outline-primary w-100 text-start mb-2" hidden></button>
                            <div id="itemNameOptions" style="max-height: 180px; overflow-y: auto;">
                                @foreach($itemNames as $itemName)
                                    <button type="button" class="autocomplete-item text-wrap" data-item-name="{{ $itemName }}">{{ $itemName }}</button>
                                @endforeach
                            </div>
                            <p id="itemNameEmpty" class="small text-secondary mb-0 p-1" hidden>Tidak ada nama barang yang cocok.</p>
                        </div>
                    </div>
                    <small class="required-hint" data-required-hint>Wajib diisi.</small>
                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label-custom" for="itemQuantity">
                        Jumlah unit <span class="text-danger">*</span>
                    </label>
                    <input type="number" 
                           id="itemQuantity" 
                           name="quantity" 
                           class="form-control-custom" 
                           value="{{ old('quantity', count($initialCodes) > 0 ? count($initialCodes) : 1) }}" 
                           placeholder="Contoh: 5" 
                           min="1" 
                           max="1000" 
                           required>
                    <span class="helper-text-custom" id="quantityHelperText">
                        Kode dibuat otomatis untuk tiap unit (INV-0001, INV-0002, dst.).
                    </span>
                    <small class="required-hint" data-required-hint>Wajib diisi.</small>
                    @error('quantity')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Baris 2: Kode Inventaris di bawah Nama Barang (Bisa Otomatis & Bisa Dicustom) -->
                <div class="col-md-8">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label-custom mb-0" for="startInventoryCode">
                            Kode inventaris
                        </label>
                        <button type="button" id="btnResetAutoCode" class="btn btn-sm btn-link text-decoration-none p-0 text-primary small" style="font-size: 0.8rem;">
                            <i class="bi bi-arrow-clockwise me-1"></i>Generate Otomatis
                        </button>
                    </div>
                    <input type="text" 
                           id="startInventoryCode" 
                           class="form-control-custom" 
                           value="{{ $startCode }}" 
                           placeholder="Contoh: INV-0001 atau ketik kode custom sendiri...">
                    <span class="helper-text-custom" id="codeHelperText">
                        Kode otomatis dari sistem, atau ketik kode custom Anda sendiri.
                    </span>

                    <!-- Detail kode, lokasi, dan merek untuk setiap unit -->
                    <div id="unitCodesPreviewWrap" class="mt-2 p-2 border rounded bg-light-subtle">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-semibold text-secondary">Rincian Kode per Unit (<span id="unitCountPreviewLabel">{{ count($initialCodes) }}</span> Unit):</span>
                        </div>
                        <div class="table-responsive" style="max-height: 320px; overflow-y: auto;">
                            <table class="table table-bordered align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Kode inventaris <span class="text-danger">*</span></th>
                                        <th scope="col">Lokasi <span class="text-danger">*</span></th>
                                    </tr>
                                </thead>
                                <tbody id="unitCodesGrid"></tbody>
                            </table>
                        </div>
                    </div>
                    <div id="codeDuplicateAlert" class="text-danger small mt-1 d-none">
                        <i class="bi bi-exclamation-triangle me-1"></i> Terdapat kode inventaris yang sama. Setiap unit harus memiliki kode berbeda.
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. DETAIL BARANG -->
        <div class="form-card">
            <div class="step-header">
                <div class="step-badge-group">
                    <span class="step-number">2</span>
                    <h5 class="step-title">Detail barang</h5>
                </div>
            </div>

            <div class="row g-3">
                <!-- Kategori -->
                <div class="col-md-6">
                    <label class="form-label-custom" for="itemCategory">
                        Kategori <span class="text-danger">*</span>
                    </label>
                    <div class="autocomplete-wrapper">
                        <input type="text"
                               id="itemCategory"
                               class="form-control-custom @error('category_id') is-invalid @enderror"
                               value="{{ old('category_id') ? ($categories->firstWhere('id', old('category_id'))?->name ?? '') : '' }}"
                               placeholder="Ketik atau pilih kategori"
                               autocomplete="off"
                               role="combobox"
                               aria-expanded="false"
                               aria-controls="itemCategoryMenu"
                               required>
                        <div id="itemCategoryMenu" class="autocomplete-menu" hidden>
                        @foreach($categories as $category)
                            <button type="button" class="autocomplete-item text-wrap" data-value="{{ $category->id }}">{{ $category->name }}</button>
                        @endforeach
                            <p class="small text-secondary mb-0 p-1" data-empty-message hidden>Tidak ada kategori yang cocok.</p>
                        </div>
                    </div>
                    <input type="hidden" id="itemCategoryValue" name="category_id" value="{{ old('category_id') }}">
                    <small class="required-hint" data-required-hint>Wajib diisi.</small>
                    @error('category_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label-custom" for="itemBrand">
                        Merek <span class="text-danger">*</span>
                    </label>
                    <div class="autocomplete-wrapper" id="itemBrandPicker">
                        <input type="text"
                               id="itemBrand"
                               name="brand"
                               class="form-control-custom @error('brand') is-invalid @enderror"
                               value="{{ $initialBrand }}"
                               placeholder="Ketik atau pilih merek"
                               autocomplete="off"
                               role="combobox"
                               aria-expanded="false"
                               aria-controls="itemBrandMenu"
                               maxlength="255"
                               required>
                        <div id="itemBrandMenu" class="autocomplete-menu" hidden></div>
                    </div>
                    <small class="required-hint" data-required-hint>Wajib diisi.</small>
                    @error('brand')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Spesifikasi -->
                <div class="col-md-6">
                    <label class="form-label-custom" for="itemSpecification">
                        Spesifikasi <span class="text-secondary small fw-normal">(opsional)</span>
                    </label>
                    <textarea id="itemSpecification" 
                              name="specification" 
                              class="form-control-custom" 
                              rows="3" 
                              placeholder="Contoh: Prosesor Core i5, RAM 8GB, SSD 512GB">{{ old('specification') }}</textarea>
                </div>

                <!-- Keterangan -->
                <div class="col-md-6">
                    <label class="form-label-custom" for="itemDescription">
                        Keterangan <span class="text-secondary small fw-normal">(opsional)</span>
                    </label>
                    <textarea id="itemDescription" 
                              name="description" 
                              class="form-control-custom @error('description') is-invalid @enderror"
                              rows="3" 
                              placeholder="Catatan tambahan, mis. kondisi atau penanggung jawab">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- 3. PEMBELIAN & FOTO -->
        <div class="form-card">
            <div class="step-header">
                <div class="step-badge-group">
                    <span class="step-number">3</span>
                    <h5 class="step-title">Pembelian &amp; foto</h5>
                </div>
            </div>

            <div class="row g-3">
                <!-- Tanggal Pembelian -->
                <div class="col-md-6">
                    <label class="form-label-custom" for="itemPurchaseDate">
                        Tanggal pembelian <span class="text-danger">*</span>
                    </label>
                    <input type="date" 
                           id="itemPurchaseDate" 
                           name="purchase_date" 
                           class="form-control-custom @error('purchase_date') is-invalid @enderror"
                           required
                           value="{{ old('purchase_date') }}">
                    <small class="required-hint" data-required-hint>Wajib diisi.</small>
                    @error('purchase_date')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Harga Pembelian -->
                <div class="col-md-6">
                    <label class="form-label-custom" for="purchasePriceDisplay">
                        Harga pembelian (per unit) <span class="text-danger">*</span>
                    </label>
                    <div class="price-input-group">
                        <span class="price-prefix">Rp</span>
                        <input type="text" 
                               id="purchasePriceDisplay" 
                               class="form-control-custom price-input" 
                               placeholder="0" 
                               autocomplete="off" 
                               inputmode="numeric" 
                               required
                               value="{{ $initialPurchasePrice !== null && $initialPurchasePrice !== '' ? number_format((float)$initialPurchasePrice, 0, ',', '.') : '' }}">
                    </div>
                    <input type="hidden" 
                           id="itemPurchasePrice" 
                           name="purchase_price" 
                           value="{{ old('purchase_price') }}">
                    @error('purchase_price')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    <small class="required-hint" data-required-hint>Wajib diisi.</small>
                </div>

                <!-- Foto Barang -->
                <div class="col-12">
                    <label class="form-label-custom">
                        Foto barang <span class="text-danger">*</span>
                    </label>

                    <!-- Dropzone Upload Foto -->
                    <div class="photo-dropzone @error('photo') is-invalid @enderror" id="photoDropzone">
                        <i class="bi bi-upload fs-3 text-secondary mb-2"></i>
                        <span class="fw-semibold text-dark small mb-1">Klik untuk memilih foto</span>
                        <span class="text-secondary small" style="font-size: 0.78rem;">Format JPG, JPEG, atau PNG. Maksimal 2 MB.</span>
                        <input type="file" 
                               id="itemPhotoInput" 
                               name="photo" 
                               class="d-none" 
                               required
                               accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                    </div>
                    <small class="required-hint" data-required-hint>Wajib diisi. Foto dari merek yang sudah tersimpan dapat digunakan otomatis.</small>
                    @error('photo')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    <!-- Preview Jika Pengguna Memilih File Baru -->
                    <div id="newPhotoPreviewCard" class="mt-2 p-2 border rounded bg-white d-none align-items-center gap-3">
                        <img id="newPhotoPreviewImg" src="" alt="Pratinjau Foto Baru" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                        <div class="flex-grow-1">
                            <span class="badge bg-success text-white mb-1" style="font-size: 0.75rem;">Foto Baru Dipilih</span>
                            <div id="newPhotoName" class="small text-truncate text-secondary"></div>
                        </div>
                        <button type="button" id="btnCancelNewPhoto" class="btn btn-sm btn-outline-danger" title="Batal ganti foto">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- FOOTER BUTTONS & KETERANGAN -->
        <div class="d-flex justify-content-between align-items-center mt-3 pt-2">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-brand-primary">
                    <i class="bi bi-check2 me-1"></i> Simpan barang
                </button>
                <a href="{{ route('items.index') }}" class="btn btn-cancel-custom">
                    Batal
                </a>
            </div>
        </div>
    </form>
</div>

<dialog id="unsavedChangesDialog" class="unsaved-changes-dialog" aria-labelledby="unsavedChangesTitle" aria-describedby="unsavedChangesMessage">
    <h5 id="unsavedChangesTitle" class="fw-bold mb-2">Perubahan belum disimpan</h5>
    <p id="unsavedChangesMessage" class="text-secondary mb-4">Jika berpindah halaman sekarang, isian barang akan hilang. Tetap keluar?</p>
    <div class="d-flex justify-content-end gap-2">
        <button type="button" id="stayOnItemForm" class="btn btn-cancel-custom">Lanjut mengisi</button>
        <button type="button" id="leaveItemForm" class="btn btn-danger">Keluar tanpa menyimpan</button>
    </div>
</dialog>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Data dari Backend
        const initialUnitLocations = @json(array_values($initialUnitLocations));
        const brandsByItemName = @json($brandsByItemName ?? []);
        const brandPhotos = @json($brandPhotos ?? []);
        const availableLocations = @json($locations->map(fn ($location) => [
            'id' => (string) $location->id,
            'name' => $location->name,
        ])->values());
        const existingDbCodes = new Set(@json($existingCodes ?? []).map(c => String(c).trim().toLowerCase()));
        
        // Elemen Form
        const createForm = document.getElementById('itemCreateForm');
        const clientValidationAlert = document.getElementById('clientValidationAlert');
        const unsavedChangesDialog = document.getElementById('unsavedChangesDialog');
        const stayOnItemFormButton = document.getElementById('stayOnItemForm');
        const leaveItemFormButton = document.getElementById('leaveItemForm');
        const itemNameInput = document.getElementById('itemName');
        const itemBrandInput = document.getElementById('itemBrand');
        const itemBrandPicker = document.getElementById('itemBrandPicker');
        const itemBrandMenu = document.getElementById('itemBrandMenu');
        const categoryInput = document.getElementById('itemCategory');
        const categoryValue = document.getElementById('itemCategoryValue');
        const purchaseDateInput = document.getElementById('itemPurchaseDate');
        const quantityInput = document.getElementById('itemQuantity');
        const startCodeInput = document.getElementById('startInventoryCode');
        const hiddenCodesContainer = document.getElementById('hiddenCodesContainer');
        const unitCodesGrid = document.getElementById('unitCodesGrid');
        const unitCountPreviewLabel = document.getElementById('unitCountPreviewLabel');
        const codeDuplicateAlert = document.getElementById('codeDuplicateAlert');
        const btnResetAutoCode = document.getElementById('btnResetAutoCode');
        const quantityHelperText = document.getElementById('quantityHelperText');
        const itemPhotoInput = document.getElementById('itemPhotoInput');
        const photoDropzone = document.getElementById('photoDropzone');
        const newPhotoPreviewCard = document.getElementById('newPhotoPreviewCard');
        const newPhotoPreviewImg = document.getElementById('newPhotoPreviewImg');
        const newPhotoName = document.getElementById('newPhotoName');
        const btnCancelNewPhoto = document.getElementById('btnCancelNewPhoto');
        const priceDisplay = document.getElementById('purchasePriceDisplay');
        const priceHidden = document.getElementById('itemPurchasePrice');
        const hasServerErrors = @json($errors->any());
        let hasUnsavedChanges = hasServerErrors;
        let isSubmitting = false;
        let pendingNavigation = null;

        function markFormDirty() {
            hasUnsavedChanges = true;
        }

        function setRequiredFieldState(input, valid, hint) {
            input.classList.toggle('is-invalid', !valid);
            if (hint) hint.classList.toggle('text-danger', !valid);
        }

        function brandHasSavedPhoto(brand) {
            const normalizedBrand = (brand || '').trim().toLocaleLowerCase('id');
            return Object.keys(brandPhotos).some((name) =>
                name.trim().toLocaleLowerCase('id') === normalizedBrand && Boolean(brandPhotos[name].path)
            );
        }

        function validateRequiredFields(showAlert = false) {
            const missingFields = [];
            const validate = (valid, input, label, hint) => {
                setRequiredFieldState(input, valid, hint);
                if (!valid) missingFields.push({ label, input });
            };

            validate(itemNameInput.value.trim() !== '', itemNameInput, 'Nama barang', itemNameInput.closest('.col-md-8').querySelector('[data-required-hint]'));
            validate(quantityInput.value !== '' && quantityInput.checkValidity(), quantityInput, 'Jumlah unit', quantityInput.parentElement.querySelector('[data-required-hint]'));
            validate(categoryValue.value.trim() !== '', categoryInput, 'Kategori', categoryInput.closest('.col-md-6').querySelector('[data-required-hint]'));
            validate(itemBrandInput.value.trim() !== '', itemBrandInput, 'Merek barang', itemBrandInput.closest('.col-md-6').querySelector('[data-required-hint]'));
            validate(purchaseDateInput.value.trim() !== '', purchaseDateInput, 'Tanggal pembelian', purchaseDateInput.parentElement.querySelector('[data-required-hint]'));
            validate(priceHidden.value.trim() !== '', priceDisplay, 'Harga pembelian', priceDisplay.closest('.col-md-6').querySelector('[data-required-hint]'));

            Array.from(unitCodesGrid.querySelectorAll('tr')).forEach((row, index) => {
                const codeInput = row.querySelector('.unit-individual-code');
                const locationInput = row.querySelector('.unit-individual-location');
                const locationIdInput = row.querySelector('.unit-individual-location-id');
                validate(codeInput.value.trim() !== '', codeInput, `Kode inventaris unit ${index + 1}`, codeInput.parentElement.querySelector('[data-required-hint]'));
                validate(locationIdInput.value.trim() !== '', locationInput, `Lokasi unit ${index + 1}`, row.querySelector('.unit-location-hint'));
            });

            const photoProvided = itemPhotoInput.files.length > 0
                || brandHasSavedPhoto(itemBrandInput.value);
            validate(photoProvided, photoDropzone, 'Foto barang', photoDropzone.parentElement.querySelector('[data-required-hint]'));

            if (showAlert && missingFields.length) {
                clientValidationAlert.textContent = `Kolom wajib diisi: ${missingFields.map((field) => field.label).join(', ')}.`;
                clientValidationAlert.classList.remove('d-none');
                clientValidationAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
                missingFields[0].input.focus({ preventScroll: true });
            } else if (missingFields.length === 0) {
                clientValidationAlert.classList.add('d-none');
            }

            return missingFields;
        }

        createForm.addEventListener('submit', (event) => {
            if (validateRequiredFields(true).length) {
                event.preventDefault();
                return;
            }
            isSubmitting = true;
        });
        createForm.addEventListener('input', () => {
            markFormDirty();
            validateRequiredFields();
        });
        createForm.addEventListener('change', () => {
            markFormDirty();
            validateRequiredFields();
        });
        window.addEventListener('beforeunload', (event) => {
            if (!hasUnsavedChanges || isSubmitting) return;
            event.preventDefault();
            event.returnValue = '';
        });
        document.addEventListener('click', (event) => {
            const link = event.target.closest('a[href]');
            if (!link || !hasUnsavedChanges || isSubmitting) return;
            if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            if ((link.target && link.target !== '_self') || link.hasAttribute('download')) return;

            const destination = new URL(link.href, window.location.href);
            if (destination.origin !== window.location.origin
                || (destination.pathname === window.location.pathname && destination.search === window.location.search)) return;

            event.preventDefault();
            event.stopImmediatePropagation();
            pendingNavigation = destination.href;
            unsavedChangesDialog.showModal();
        }, true);

        stayOnItemFormButton.addEventListener('click', () => {
            pendingNavigation = null;
            unsavedChangesDialog.close();
        });
        leaveItemFormButton.addEventListener('click', () => {
            const destination = pendingNavigation;
            pendingNavigation = null;
            hasUnsavedChanges = false;
            isSubmitting = true;
            unsavedChangesDialog.close();
            if (destination) window.location.assign(destination);
        });
        unsavedChangesDialog.addEventListener('cancel', () => {
            pendingNavigation = null;
        });

        function setupSearchableReference(inputId, hiddenId) {
            const input = document.getElementById(inputId);
            const hidden = document.getElementById(hiddenId);
            const menu = document.getElementById(`${inputId}Menu`);
            if (!input || !hidden || !menu) return;

            const options = Array.from(menu.querySelectorAll('.autocomplete-item'));
            const emptyMessage = menu.querySelector('[data-empty-message]');
            const wrapper = input.closest('.autocomplete-wrapper');

            const render = () => {
                const query = input.value.trim().toLocaleLowerCase('id');
                let visibleCount = 0;
                options.forEach((option) => {
                    const matches = option.textContent.trim().toLocaleLowerCase('id').includes(query);
                    option.hidden = !matches;
                    if (matches) visibleCount++;
                });
                if (emptyMessage) emptyMessage.hidden = visibleCount > 0;
                menu.hidden = false;
                input.setAttribute('aria-expanded', 'true');
            };

            input.addEventListener('focus', render);
            input.addEventListener('input', () => {
                hidden.value = '';
                render();
            });
            input.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    menu.hidden = true;
                    input.setAttribute('aria-expanded', 'false');
                } else if (event.key === 'Enter' && !menu.hidden) {
                    const firstOption = options.find((option) => !option.hidden);
                    if (firstOption) {
                        event.preventDefault();
                        firstOption.click();
                    }
                }
            });
            options.forEach((option) => {
                option.addEventListener('click', () => {
                    markFormDirty();
                    input.value = option.textContent.trim();
                    hidden.value = option.dataset.value;
                    menu.hidden = true;
                    input.setAttribute('aria-expanded', 'false');
                    validateRequiredFields();
                });
            });
            document.addEventListener('click', (event) => {
                if (!wrapper.contains(event.target)) {
                    menu.hidden = true;
                    input.setAttribute('aria-expanded', 'false');
                }
            });
        }

        setupSearchableReference('itemCategory', 'itemCategoryValue');

        // 2. Format Harga Pembelian (Rupiah)
        if (priceDisplay && priceHidden) {
            const formatRupiah = (val) => {
                const digits = String(val).replace(/\D/g, '');
                if (!digits) return '';
                return new Intl.NumberFormat('id-ID').format(parseInt(digits, 10));
            };
            priceDisplay.addEventListener('input', () => {
                const raw = priceDisplay.value.replace(/\D/g, '');
                priceHidden.value = raw ? raw : '';
                priceDisplay.value = raw ? formatRupiah(raw) : '';
            });
        }

        // 3. Logika Kode Inventaris (Otomatis & Bisa Dicustom)
        function getNextAutoCode(count, startSeq = 1) {
            let seq = Math.max(1, startSeq);
            while (true) {
                const candidates = generateSequenceFromPattern('INV-' + String(seq).padStart(4, '0'), count);
                if (candidates.every((candidate) => !existingDbCodes.has(candidate.toLowerCase()))) {
                    return candidates[0];
                }
                seq++;
            }
        }

        function generateSequenceFromPattern(baseCode, count) {
            const codes = [];
            baseCode = (baseCode || '').trim();
            if (!baseCode) return [];

            const match = baseCode.match(/^(.*?)(\d+)$/);
            if (match) {
                const prefix = match[1];
                const numStr = match[2];
                const numLen = numStr.length;
                const startNum = parseInt(numStr, 10);

                for (let i = 0; i < count; i++) {
                    const currentNum = startNum + i;
                    const padded = String(currentNum).padStart(numLen, '0');
                    codes.push(prefix + padded);
                }
            } else {
                for (let i = 0; i < count; i++) {
                    codes.push(`${baseCode}-${i + 1}`);
                }
            }
            return codes;
        }

        function checkDuplicates(codes) {
            const counts = {};
            codes.forEach(c => {
                const lower = c.trim().toLowerCase();
                if (lower) counts[lower] = (counts[lower] || 0) + 1;
            });
            return Object.values(counts).some(cnt => cnt > 1);
        }

        function syncAllCodes(isReset = false) {
            const qty = Math.max(1, parseInt(quantityInput.value || 1, 10));
            let currentBase = (startCodeInput.value || '').trim();

            if (isReset || !currentBase) {
                const currentAutoCode = currentBase.match(/^INV-(\d+)$/i);
                const nextSequence = currentAutoCode
                    ? parseInt(currentAutoCode[1], 10) + qty
                    : 1;
                currentBase = getNextAutoCode(qty, nextSequence);
                startCodeInput.value = currentBase;
            }

            // Generate codes berdasarkan pattern baseCode
            const codes = generateSequenceFromPattern(currentBase, qty);

            // Sync ke hidden inputs
            hiddenCodesContainer.innerHTML = '';
            codes.forEach(c => {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'codes[]';
                hidden.value = c;
                hiddenCodesContainer.appendChild(hidden);
            });

            unitCountPreviewLabel.textContent = qty;
            renderUnitGrid(codes);
            if (quantityHelperText) {
                quantityHelperText.textContent = `Kode dibuat otomatis untuk tiap unit (${codes[0] || currentBase}).`;
            }

            if (codeDuplicateAlert) {
                codeDuplicateAlert.classList.toggle('d-none', !checkDuplicates(codes));
            }
        }

        function renderUnitGrid(codes) {
            const existingRows = Array.from(unitCodesGrid.querySelectorAll('tr'));
            unitCodesGrid.innerHTML = '';
            codes.forEach((code, index) => {
                const row = document.createElement('tr');
                const codeCell = document.createElement('td');
                const locationCell = document.createElement('td');
                const codeInput = document.createElement('input');
                const codeHint = document.createElement('small');
                const locationWrapper = document.createElement('div');
                const locationInput = document.createElement('input');
                const locationIdInput = document.createElement('input');
                const locationMenu = document.createElement('div');
                const locationHint = document.createElement('small');
                const previousRow = existingRows[index];
                const locationId = previousRow
                    ? previousRow.querySelector('.unit-individual-location-id').value
                    : (initialUnitLocations[index] || '');

                codeInput.type = 'text';
                codeInput.className = 'form-control form-control-sm unit-individual-code';
                codeInput.dataset.index = index;
                codeInput.required = true;
                codeInput.value = code;

                locationWrapper.className = 'autocomplete-wrapper';
                locationInput.type = 'text';
                locationInput.className = 'form-control form-control-sm unit-individual-location';
                locationInput.placeholder = 'Ketik atau pilih lokasi';
                locationInput.setAttribute('aria-label', `Lokasi unit ${index + 1}`);
                locationInput.setAttribute('role', 'combobox');
                locationInput.setAttribute('aria-expanded', 'false');
                locationInput.setAttribute('aria-controls', `unitLocationMenu${index}`);
                locationInput.autocomplete = 'off';
                locationInput.required = true;
                locationIdInput.type = 'hidden';
                locationIdInput.className = 'unit-individual-location-id';
                locationIdInput.name = 'unit_locations[]';
                const savedLocation = availableLocations.find((location) => location.id === String(locationId));
                locationIdInput.value = savedLocation ? savedLocation.id : '';
                locationInput.value = savedLocation ? savedLocation.name : '';
                locationHint.className = 'required-hint unit-location-hint';
                locationHint.dataset.requiredHint = '';
                locationHint.textContent = 'Wajib diisi.';
                locationMenu.id = `unitLocationMenu${index}`;
                locationMenu.className = 'autocomplete-menu unit-row-autocomplete-menu';
                locationMenu.hidden = true;
                locationWrapper.append(locationInput, locationIdInput, locationMenu);

                codeHint.className = 'required-hint';
                codeHint.dataset.requiredHint = '';
                codeHint.textContent = 'Wajib diisi.';
                codeCell.append(codeInput, codeHint);
                locationCell.append(locationWrapper, locationHint);
                row.append(codeCell, locationCell);
                unitCodesGrid.appendChild(row);
            });
        }

        function getBrandsForCurrentItemName() {
            const currentName = (document.getElementById('itemName').value || '').trim();
            if (!currentName) return [];

            if (Array.isArray(brandsByItemName[currentName])) {
                return brandsByItemName[currentName];
            }

            const matchingName = Object.keys(brandsByItemName).find(
                (name) => name.trim().toLocaleLowerCase('id') === currentName.toLocaleLowerCase('id')
            );
            return matchingName ? brandsByItemName[matchingName] : [];
        }

        function renderLocationMenu(row) {
            const input = row.querySelector('.unit-individual-location');
            const menu = row.querySelector('.unit-individual-location').closest('.autocomplete-wrapper').querySelector('.autocomplete-menu');
            const query = input.value.trim().toLocaleLowerCase('id');
            const matches = availableLocations.filter((location) =>
                location.name.toLocaleLowerCase('id').includes(query)
            );

            menu.innerHTML = '';
            matches.forEach((location) => {
                const option = document.createElement('button');
                option.type = 'button';
                option.className = 'autocomplete-item text-wrap';
                option.dataset.locationId = location.id;
                option.textContent = location.name;
                menu.appendChild(option);
            });
            if (matches.length === 0) {
                const emptyMessage = document.createElement('p');
                emptyMessage.className = 'small text-secondary mb-0 p-1';
                emptyMessage.textContent = 'Tidak ada lokasi yang cocok.';
                menu.appendChild(emptyMessage);
            }
            positionUnitMenu(input, menu);
            menu.hidden = false;
            input.setAttribute('aria-expanded', 'true');
        }

        function renderBrandMenu() {
            const query = itemBrandInput.value.trim().toLocaleLowerCase('id');
            const brands = getBrandsForCurrentItemName();
            const matches = brands.filter((brand) => brand.toLocaleLowerCase('id').includes(query));

            itemBrandMenu.innerHTML = '';
            matches.forEach((brand) => {
                const option = document.createElement('button');
                option.type = 'button';
                option.className = 'autocomplete-item text-wrap';
                option.dataset.brand = brand;
                option.textContent = brand;
                itemBrandMenu.appendChild(option);
            });
            if (matches.length === 0) {
                const emptyMessage = document.createElement('p');
                emptyMessage.className = 'small text-secondary mb-0 p-1';
                emptyMessage.textContent = brands.length
                    ? 'Tidak ada merek yang cocok. Merek baru tetap bisa diketik.'
                    : 'Belum ada merek untuk nama barang ini. Merek baru bisa diketik.';
                itemBrandMenu.appendChild(emptyMessage);
            }
            itemBrandMenu.hidden = false;
            itemBrandInput.setAttribute('aria-expanded', 'true');
        }

        function closeRowAutocomplete(wrapper) {
            const menu = wrapper.querySelector('.autocomplete-menu');
            const input = wrapper.querySelector('[role="combobox"]');
            if (menu) menu.hidden = true;
            if (input) input.setAttribute('aria-expanded', 'false');
        }

        function positionUnitMenu(input, menu) {
            const bounds = input.getBoundingClientRect();
            const gap = 4;
            const availableBelow = window.innerHeight - bounds.bottom - gap - 8;
            const availableAbove = bounds.top - gap - 8;

            menu.style.left = `${bounds.left}px`;
            menu.style.width = `${bounds.width}px`;
            if (availableBelow < 180 && availableAbove > availableBelow) {
                menu.style.top = 'auto';
                menu.style.bottom = `${window.innerHeight - bounds.top + gap}px`;
                menu.style.maxHeight = `${Math.max(80, Math.min(220, availableAbove))}px`;
            } else {
                menu.style.top = `${bounds.bottom + gap}px`;
                menu.style.bottom = 'auto';
                menu.style.maxHeight = `${Math.max(80, Math.min(220, availableBelow))}px`;
            }
        }

        unitCodesGrid.addEventListener('focusin', (event) => {
            const row = event.target.closest('tr');
            if (!row) return;
            if (event.target.classList.contains('unit-individual-location')) {
                renderLocationMenu(row);
            }
        });

        unitCodesGrid.addEventListener('click', (event) => {
            const row = event.target.closest('tr');
            if (!row) return;
            if (event.target.classList.contains('unit-individual-location')) {
                renderLocationMenu(row);
                return;
            }
            const locationOption = event.target.closest('[data-location-id]');
            if (locationOption) {
                markFormDirty();
                row.querySelector('.unit-individual-location').value = locationOption.textContent.trim();
                row.querySelector('.unit-individual-location-id').value = locationOption.dataset.locationId;
                closeRowAutocomplete(locationOption.closest('.autocomplete-wrapper'));
                validateRequiredFields();
            }
        });

        unitCodesGrid.addEventListener('input', (event) => {
            const row = event.target.closest('tr');
            if (!row) return;
            if (event.target.classList.contains('unit-individual-location')) {
                row.querySelector('.unit-individual-location-id').value = '';
                renderLocationMenu(row);
            }
        });

        unitCodesGrid.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                const wrapper = event.target.closest('.autocomplete-wrapper');
                if (wrapper) closeRowAutocomplete(wrapper);
                return;
            }
            if (event.key === 'Enter' && event.target.matches('.unit-individual-location')) {
                const wrapper = event.target.closest('.autocomplete-wrapper');
                const firstOption = wrapper.querySelector('.autocomplete-menu [data-location-id]');
                if (firstOption) {
                    event.preventDefault();
                    firstOption.click();
                }
            }
        });

        itemBrandInput.addEventListener('focus', renderBrandMenu);
        itemBrandInput.addEventListener('input', renderBrandMenu);
        itemBrandInput.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                itemBrandMenu.hidden = true;
                itemBrandInput.setAttribute('aria-expanded', 'false');
            } else if (event.key === 'Enter' && !itemBrandMenu.hidden) {
                const firstOption = itemBrandMenu.querySelector('[data-brand]');
                if (firstOption) {
                    event.preventDefault();
                    firstOption.click();
                }
            }
        });
        itemBrandMenu.addEventListener('click', (event) => {
            const brandOption = event.target.closest('[data-brand]');
            if (!brandOption) return;
            markFormDirty();
            itemBrandInput.value = brandOption.dataset.brand;
            itemBrandMenu.hidden = true;
            itemBrandInput.setAttribute('aria-expanded', 'false');
            validateRequiredFields();
        });

        document.addEventListener('click', (event) => {
            unitCodesGrid.querySelectorAll('.autocomplete-wrapper').forEach((wrapper) => {
                if (!wrapper.contains(event.target)) closeRowAutocomplete(wrapper);
            });
            if (!itemBrandPicker.contains(event.target)) {
                itemBrandMenu.hidden = true;
                itemBrandInput.setAttribute('aria-expanded', 'false');
            }
        });
        document.addEventListener('scroll', (event) => {
            if (event.target instanceof Element && event.target.closest('.unit-row-autocomplete-menu')) return;
            unitCodesGrid.querySelectorAll('.autocomplete-wrapper').forEach(closeRowAutocomplete);
            itemBrandMenu.hidden = true;
            itemBrandInput.setAttribute('aria-expanded', 'false');
        }, true);

        // Listener saat Jumlah Unit diubah
        quantityInput.addEventListener('input', () => syncAllCodes(false));

        // Listener saat Kode Inventaris utama diedit custom
        startCodeInput.addEventListener('input', () => syncAllCodes(false));

        // Listener saat tombol Reset Otomatis ditekan
        if (btnResetAutoCode) {
            btnResetAutoCode.addEventListener('click', () => {
                markFormDirty();
                syncAllCodes(true);
            });
        }

        // Listener saat kode pada unit tertentu diedit manual di dalam grid
        unitCodesGrid.addEventListener('input', (e) => {
            if (e.target.classList.contains('unit-individual-code')) {
                const idx = parseInt(e.target.dataset.index, 10);
                const hiddenInputs = hiddenCodesContainer.querySelectorAll('input[name="codes[]"]');
                if (hiddenInputs[idx]) {
                    hiddenInputs[idx].value = e.target.value.trim();
                }
                const allCodes = Array.from(unitCodesGrid.querySelectorAll('.unit-individual-code')).map(i => i.value.trim());
                if (codeDuplicateAlert) {
                    codeDuplicateAlert.classList.toggle('d-none', !checkDuplicates(allCodes));
                }
            }
        });

        // 4. Click pada Dropzone untuk Buka File Dialog
        if (photoDropzone) {
            photoDropzone.addEventListener('click', () => {
                itemPhotoInput.click();
            });
        }

        // 5. Autocomplete Helper untuk Nama Barang
        function setupPicker(inputId, menuId, optionsId, searchId, addBtnId, emptyId, attribute) {
            const input = document.getElementById(inputId);
            const menu = document.getElementById(menuId);
            const optionsContainer = document.getElementById(optionsId);
            const search = document.getElementById(searchId);
            const addBtn = document.getElementById(addBtnId);
            const empty = document.getElementById(emptyId);

            if (!input || !menu || !optionsContainer) return;

            const getOptions = () => [...optionsContainer.querySelectorAll('[' + attribute + ']')];

            const filter = () => {
                const term = (search.value || '').trim().toLocaleLowerCase('id');
                let matches = 0;
                getOptions().forEach(opt => {
                    const val = opt.getAttribute(attribute).toLocaleLowerCase('id');
                    const isMatch = val.includes(term);
                    opt.style.display = isMatch ? 'block' : 'none';
                    if (isMatch) matches++;
                });
                const exact = getOptions().some(opt => opt.getAttribute(attribute).toLocaleLowerCase('id') === term);
                if (addBtn) {
                    addBtn.hidden = !term || exact;
                    addBtn.textContent = '+ Gunakan "' + search.value.trim() + '"';
                }
                if (empty) {
                    empty.hidden = matches > 0;
                }
            };

            const open = (focusSearch = false) => {
                if (search) search.value = input.value;
                filter();
                menu.hidden = false;
                input.setAttribute('aria-expanded', 'true');
                if (focusSearch && search) search.focus();
            };

            const close = () => {
                menu.hidden = true;
                input.setAttribute('aria-expanded', 'false');
            };

            const select = (value) => {
                input.value = value;
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
                close();
                input.focus();
            };

            input.addEventListener('click', () => open(true));
            input.addEventListener('focus', () => open(false));
            input.addEventListener('input', () => {
                if (search) search.value = input.value;
                filter();
            });

            if (search) {
                search.addEventListener('input', filter);
                search.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        const visible = getOptions().find(opt => opt.style.display !== 'none');
                        if (addBtn && !addBtn.hidden) {
                            select(search.value.trim());
                        } else if (visible) {
                            select(visible.getAttribute(attribute));
                        }
                    } else if (e.key === 'Escape') {
                        close();
                    }
                });
            }

            if (addBtn) {
                addBtn.addEventListener('click', () => {
                    select(search ? search.value.trim() : input.value.trim());
                });
            }

            optionsContainer.addEventListener('click', (e) => {
                const btn = e.target.closest('[' + attribute + ']');
                if (btn) {
                    select(btn.getAttribute(attribute));
                }
            });

            document.addEventListener('click', (e) => {
                if (!input.closest('.autocomplete-wrapper')?.contains(e.target)) {
                    close();
                }
            });
        }

        setupPicker('itemName', 'itemNameMenu', 'itemNameOptions', 'itemNameSearch', 'addItemName', 'itemNameEmpty', 'data-item-name');

        // Preview File Baru
        itemPhotoInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    newPhotoPreviewImg.src = event.target.result;
                    newPhotoName.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
                    newPhotoPreviewCard.classList.remove('d-none');
                    newPhotoPreviewCard.classList.add('d-flex');
                };
                reader.readAsDataURL(file);
            } else {
                newPhotoPreviewCard.classList.remove('d-flex');
                newPhotoPreviewCard.classList.add('d-none');
            }
        });

        // Batalkan File Baru
        btnCancelNewPhoto.addEventListener('click', () => {
            itemPhotoInput.value = '';
            newPhotoPreviewCard.classList.remove('d-flex');
            newPhotoPreviewCard.classList.add('d-none');
        });

        // Inisialisasi awal
        syncAllCodes(false);
        if (hasServerErrors) validateRequiredFields();
    });
</script>
@endsection
