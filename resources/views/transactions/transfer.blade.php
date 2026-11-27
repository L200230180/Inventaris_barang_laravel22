@extends('layouts.app')

@section('title', 'Perpindahan Barang')

@section('content')
    <style>
        .transfer-item-picker { position: relative; }
        .transfer-item-results { position: absolute; z-index: 1050; top: calc(100% + .25rem); width: 100%; max-height: 260px; overflow-y: auto; padding: .35rem; border: 1px solid var(--border, #dee2e6); border-radius: 8px; background: var(--card-bg, #fff); color: var(--text); box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .12); }
        .transfer-item-results[hidden], .transfer-item-option[hidden] { display: none; }
        .transfer-item-option { padding: .55rem .65rem; border-radius: 6px; cursor: pointer; }
        .transfer-item-option:hover, .transfer-item-option:focus { outline: none; background: var(--primary-soft); }
        .transfer-item-option[aria-selected="true"] { background: var(--primary-soft); }
        .transfer-selected-list { display: grid; gap: .5rem; }
        .transfer-selected-item { display: flex; justify-content: space-between; align-items: center; gap: 1rem; padding: .65rem .75rem; border: 1px solid var(--border, #dee2e6); border-radius: 8px; }
    </style>
    @php($selectedItemIds = array_map('strval', (array) old('item_ids', [])))
    <div class="card p-4">
        <h4 class="mb-3">Perpindahan Barang</h4>
        <form action="{{ route('transactions.transfer') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="transferItemSearch">Barang</label>
                    <div class="transfer-item-picker">
                        <input type="search" id="transferItemSearch" class="form-control" placeholder="Ketik nama, merek, atau kode barang..." role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="transferItemList" autocomplete="off">
                        <div class="form-text">Pilih satu atau beberapa barang. Pilih ulang untuk membatalkan pilihan.</div>
                        <div id="transferItemList" class="transfer-item-results" role="listbox" aria-label="Pilih barang" aria-multiselectable="true" hidden>
                            @foreach($items as $item)
                                <div class="transfer-item-option" role="option" aria-selected="false" tabindex="-1" data-value="{{ $item->id }}" data-label="{{ $item->code }} - {{ $item->name }}{{ $item->brand ? ' - ' . $item->brand : '' }}" data-search="{{ $item->code }} {{ $item->name }} {{ $item->brand }}" data-location="{{ $item->location?->name ?? '' }}">
                                    <div class="fw-semibold">{{ $item->code }} - {{ $item->name }}@if($item->brand) <span class="text-secondary">· {{ $item->brand }}</span>@endif</div>
                                    <div class="small text-secondary">Dari lokasi: {{ $item->location?->name ?? 'Belum ditentukan' }}</div>
                                </div>
                            @endforeach
                            <div id="transferItemEmpty" class="small text-secondary p-2" role="status" hidden>Barang tidak ditemukan.</div>
                        </div>
                        <select id="transferItems" name="item_ids[]" class="d-none" multiple>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" @selected(in_array((string) $item->id, $selectedItemIds, true))>{{ $item->code }} - {{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Barang dipilih</label>
                    <div id="transferSelectedItems" class="transfer-selected-list" aria-live="polite"></div>
                    @error('item_ids')<div class="text-danger small">{{ $message }}</div>@enderror
                    @error('item_ids.*')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ke lokasi</label>
                    <select name="to_location" class="form-select" data-searchable-select required>
                        @foreach($locations as $location)
                            <option value="{{ $location->name }}" @selected(old('to_location') === $location->name)>{{ $location->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Perpindahan</label>
                    <input type="date" name="transaction_date" class="form-control" value="{{ old('transaction_date', now()->format('Y-m-d')) }}" required>
                    <div class="form-text">Waktu perpindahan dicatat otomatis.</div>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const search = document.getElementById('transferItemSearch');
            const list = document.getElementById('transferItemList');
            const select = document.getElementById('transferItems');
            const selectedItemsContainer = document.getElementById('transferSelectedItems');
            const empty = document.getElementById('transferItemEmpty');
            const options = [...list.querySelectorAll('[role="option"]')];
            const selectOptions = [...select.options];
            const selectedItems = new Map();

            const filterItems = () => {
                const query = search.value.trim().toLocaleLowerCase('id');
                let visibleCount = 0;
                options.forEach(option => {
                    option.hidden = !option.dataset.search.toLocaleLowerCase('id').includes(query);
                    if (!option.hidden) visibleCount++;
                });
                empty.hidden = visibleCount > 0;
            };
            const renderSelectedItems = () => {
                selectedItemsContainer.innerHTML = '';
                selectOptions.forEach(selectOption => {
                    selectOption.selected = selectedItems.has(selectOption.value);
                });
                options.forEach(option => {
                    option.setAttribute('aria-selected', String(selectedItems.has(option.dataset.value)));
                });

                if (selectedItems.size === 0) {
                    const emptyMessage = document.createElement('div');
                    emptyMessage.className = 'text-secondary small';
                    emptyMessage.textContent = 'Belum ada barang dipilih.';
                    selectedItemsContainer.appendChild(emptyMessage);
                    return;
                }

                selectedItems.forEach(option => {
                    const row = document.createElement('div');
                    row.className = 'transfer-selected-item';
                    const details = document.createElement('div');
                    const label = document.createElement('div');
                    const location = document.createElement('div');
                    const removeButton = document.createElement('button');

                    label.className = 'fw-semibold';
                    label.textContent = option.dataset.label;
                    location.className = 'small text-secondary';
                    location.textContent = `Dari lokasi: ${option.dataset.location || 'Belum ditentukan'}`;
                    details.append(label, location);

                    removeButton.type = 'button';
                    removeButton.className = 'btn btn-sm btn-outline-danger';
                    removeButton.dataset.removeItem = option.dataset.value;
                    removeButton.textContent = 'Hapus';
                    removeButton.setAttribute('aria-label', `Hapus ${option.dataset.label} dari pilihan`);
                    row.append(details, removeButton);
                    selectedItemsContainer.appendChild(row);
                });
            };

            selectOptions.forEach(selectOption => {
                if (selectOption.selected) {
                    const option = options.find(itemOption => itemOption.dataset.value === selectOption.value);
                    if (option) selectedItems.set(option.dataset.value, option);
                }
            });
            renderSelectedItems();

            search.addEventListener('focus', () => {
                filterItems();
                list.hidden = false;
                search.setAttribute('aria-expanded', 'true');
            });
            search.addEventListener('input', () => {
                filterItems();
                list.hidden = false;
                search.setAttribute('aria-expanded', 'true');
            });
            options.forEach(option => option.addEventListener('click', () => {
                if (selectedItems.has(option.dataset.value)) {
                    selectedItems.delete(option.dataset.value);
                } else {
                    selectedItems.set(option.dataset.value, option);
                }
                renderSelectedItems();
            }));
            selectedItemsContainer.addEventListener('click', event => {
                const removeButton = event.target.closest('[data-remove-item]');
                if (!removeButton) return;
                selectedItems.delete(removeButton.dataset.removeItem);
                renderSelectedItems();
            });
            search.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    list.hidden = true;
                    search.setAttribute('aria-expanded', 'false');
                }
                if (event.key === 'Enter' && !list.hidden) {
                    const match = options.find(option => !option.hidden);
                    if (match) {
                        event.preventDefault();
                        match.click();
                    }
                }
            });
            document.addEventListener('click', event => {
                if (!event.target.closest('.transfer-item-picker')) {
                    list.hidden = true;
                    search.setAttribute('aria-expanded', 'false');
                }
            });
        });
    </script>
@endsection
