@extends('layouts.app')

@section('title', 'Lokasi')

@section('content')
    <div class="card p-4 mb-4">
        <h4 class="mb-3">Tambah Lokasi</h4>
        <form action="{{ route('locations.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Nama Lokasi</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Deskripsi</label>
                    <input type="text" name="description" class="form-control">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Simpan</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h4 class="mb-0">Daftar Lokasi</h4>
            <div class="col-12 col-md-5 col-lg-4">
                <label for="locationListSearch" class="visually-hidden">Cari lokasi</label>
                <input type="search" id="locationListSearch" class="form-control" placeholder="Cari nama atau deskripsi lokasi..." aria-label="Cari nama atau deskripsi lokasi" aria-controls="locationList" data-list-search="locationList" data-empty-message="locationListSearchEmpty">
            </div>
        </div>
        <div class="table-wrap table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="locationList">
                    @forelse($locations as $location)
                        <tr data-search="{{ $location->name }} {{ $location->description }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $location->name }}</td>
                            <td>{{ $location->description ?? '-' }}</td>
                            <td><span class="badge {{ $location->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $location->is_active ? 'Aktif' : 'Arsip' }}</span></td>
                            <td>
                                <a href="{{ route('locations.edit', $location) }}" class="btn btn-sm btn-secondary">Edit</a>
                                @if($location->is_active)
                                    <button type="button"
                                            class="btn btn-sm btn-danger btn-archive-location"
                                            data-bs-toggle="modal"
                                            data-bs-target="#archiveLocationModal"
                                            data-location-name="{{ $location->name }}"
                                            data-delete-url="{{ route('locations.destroy', $location) }}">
                                        Arsipkan
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary">Belum ada lokasi.</td>
                        </tr>
                    @endforelse
                    <tr id="locationListSearchEmpty" hidden>
                        <td colspan="5" class="text-center text-secondary" role="status">Tidak ada lokasi yang cocok dengan pencarian.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="archiveLocationModal" tabindex="-1" aria-labelledby="archiveLocationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header py-2 px-3 border-0">
                    <h6 class="modal-title fw-semibold text-danger d-flex align-items-center gap-2" id="archiveLocationModalLabel">
                        <i class="bi bi-exclamation-triangle-fill"></i> Konfirmasi Arsip Lokasi
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body py-2 px-3">
                    <p class="mb-2 text-secondary">Apakah Anda yakin ingin mengarsipkan lokasi berikut?</p>
                    <div class="p-2 mb-3 bg-light rounded border">
                        <div class="fw-semibold text-dark" id="modalArchiveLocationName"></div>
                    </div>
                    <div class="alert alert-warning py-2 px-3 small mb-0 d-flex align-items-center gap-2 border-0">
                        <i class="bi bi-info-circle-fill fs-5 text-warning flex-shrink-0"></i>
                        <div>Lokasi yang diarsipkan tidak muncul sebagai lokasi aktif. Data barang dan riwayat transaksi tetap tersimpan.</div>
                    </div>
                </div>
                <div class="modal-footer py-2 px-3 border-0">
                    <button type="button" class="btn btn-sm btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                    <form id="archiveLocationForm" action="" method="POST" class="m-0 d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger px-3">Ya, Arsipkan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const archiveModal = document.getElementById('archiveLocationModal');
            const archiveForm = document.getElementById('archiveLocationForm');
            const archiveLocationName = document.getElementById('modalArchiveLocationName');

            if (!archiveModal || !archiveForm || !archiveLocationName) return;

            archiveModal.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                if (!(trigger instanceof HTMLElement)) return;

                archiveLocationName.textContent = trigger.dataset.locationName || '';
                archiveForm.action = trigger.dataset.deleteUrl || '';
            });
        });
    </script>

    <script src="{{ asset('js/list-search.js') }}"></script>
@endsection
