<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class LibraryInventorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['id' => 1, 'name' => 'Peralatan Kantor', 'description' => 'Peralatan administrasi dan operasional kantor.'],
            ['id' => 2, 'name' => 'Perabot', 'description' => 'Meja, kursi, dan perabot perpustakaan.'],
            ['id' => 3, 'name' => 'Perlengkapan Perpustakaan', 'description' => 'Perlengkapan layanan dan pengelolaan perpustakaan.'],
            ['id' => 4, 'name' => 'Elektronik', 'description' => 'Perangkat elektronik dan teknologi.'],
            ['id' => 5, 'name' => 'Peralatan Kebersihan', 'description' => 'Peralatan kebersihan ruangan.'],
        ];

        $locations = [
            ['id' => 1, 'name' => 'Ruang Kepala Perpustakaan', 'description' => 'Lokasi inventaris demo.', 'is_active' => true],
            ['id' => 2, 'name' => 'Ruang Referensi', 'description' => 'Lokasi inventaris demo.', 'is_active' => true],
            ['id' => 3, 'name' => 'Ruang Baca', 'description' => 'Lokasi inventaris demo.', 'is_active' => true],
            ['id' => 4, 'name' => 'Ruang Administrasi', 'description' => 'Lokasi inventaris demo.', 'is_active' => true],
            ['id' => 5, 'name' => 'Gudang', 'description' => 'Lokasi inventaris demo.', 'is_active' => true],
            ['id' => 6, 'name' => 'Ruang Pengolahan', 'description' => 'Lokasi inventaris demo.', 'is_active' => true],
            ['id' => 7, 'name' => 'Ruang Sirkulasi', 'description' => 'Lokasi inventaris demo.', 'is_active' => true],
            ['id' => 8, 'name' => 'Ruang Penyimpanan', 'description' => 'Lokasi inventaris.', 'is_active' => true],
            ['id' => 10, 'name' => 'kamar', 'description' => 'tidur', 'is_active' => false],
        ];

        $itemColumns = [
            'id', 'category_id', 'location_id', 'code', 'name', 'brand', 'specification',
            'quantity', 'unit', 'condition', 'status', 'purchase_date', 'purchase_price',
            'description', 'photo', 'is_active',
        ];
        $items = array_map(
            fn (array $row) => array_combine($itemColumns, $row),
            [
                [2, 1, 2, 'INV-20800', 'Mesin Penghancur Kertas', 'Fellowes', 'penghancur kertas 70 watt', 1, 'Unit', 'Baik', 'Tersedia', '2026-11-11', 7500000, 'Data demo inventaris perpustakaan.', 'items/x8TXe4PS6y2X1wiUcshyS2k4AaKJroU4zKKVm250.jpg', true],
                [3, 2, 5, 'INV-99107', 'Kursi Kerja', 'Chitose', null, 1, 'Unit', 'Rusak', 'Tersedia', '2026-11-11', 1500000, 'Data demo inventaris perpustakaan.', 'items/vvxD8rF7oarhXyfk2BVHLp526IjIvncfXkKtYGUN.png', true],
                [5, 2, 6, 'INV-70237', 'Kursi Kerja', 'Indachi', null, 1, 'Unit', 'Perlu Perbaikan', 'Dipinjam', '2026-11-08', 770000, 'Data demo inventaris perpustakaan.', 'items/3qRP3nN2KxVHLFDHX70ksQqXM2hLiCDoiCBeAZ7o.png', true],
                [8, 4, 2, 'INV-46335', 'Laptop', 'ASUS', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-04', 9199000, 'Data demo inventaris perpustakaan.', 'items/vCupGxnVVHgSOCpDCa3OboLJ0k285PLeXCBFVgk5.jpg', true],
                [9, 1, 6, 'INV-32276', 'Kalkulator', 'Casio', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-06', 205000, 'Data demo inventaris perpustakaan.', 'items/2yFCvW7h8NgPY2p8IyTeZfzjbdLyVjW9DKPjmTRN.jpg', true],
                [10, 5, 7, 'INV-10454', 'Vacuum Cleaner', 'Electrolux', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-10-06', 1012000, 'Data demo inventaris perpustakaan.', 'items/0X16U4WN596zLUHXMg1yJCInBfSgP6coT0m8mv0G.jpg', true],
                [11, 1, 7, 'INV-44786', 'Stapler', 'Max', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-13', 18000, 'Data demo inventaris perpustakaan.', 'items/vPGVhxNk0pXq8SKHP9hdjOZ53MOq9yueYusN87dR.jpg', true],
                [12, 4, 8, 'INV-64775', 'Printer', 'Epson', 'Epson L3211', 1, 'Unit', 'Baik', 'Tersedia', '2026-11-09', 2295000, 'Data demo inventaris perpustakaan.', 'items/zPbGe93RJJTVEPskq0cTjsXQqbmKQ2Y4PVVvOcLc.jpg', true],
                [13, 4, 6, 'INV-94246', 'Proyektor', 'Epson', 'Epson Projector EB-E01 XGA 3LCD 3300 Lumens', 1, 'Unit', 'Baik', 'Tersedia', '2026-11-13', 5600000, 'Data demo inventaris perpustakaan.', 'items/wJ7spuX0oI9Y2WnCqCo7unvmVCTROHNs0fJWcwy0.jpg', true],
                [14, 1, 8, 'INV-82863', 'Mesin Penghancur Kertas', 'GBC', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-04', 2609000, 'Data demo inventaris perpustakaan.', 'items/Jy8MZLwqKka5SrzhMnDwlUsAlgybQjW6ZbWNWSjd.jpg', true],
                [15, 1, 4, 'INV-77692', 'Stapler', 'Kenko', null, 1, 'Unit', 'Baik', 'Tersedia', null, 0, 'Data demo inventaris perpustakaan.', null, true],
                [17, 5, 3, 'INV-11904', 'Vacuum Cleaner', 'Philips', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-07', 3800000, 'Data demo inventaris perpustakaan.', 'items/jTDZZyUT2IAUe1zmrLDJGClzncdqXYePIqf6t287.jpg', true],
                [18, 1, 1, 'INV-43338', 'Mesin Penghancur Kertas', 'Kozure', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-09', 1900000, 'Data demo inventaris perpustakaan.', 'items/oq2ezUYkSmlgIb8ZmJUv6QmB2OYXQEcZrafOQNUI.jpg', true],
                [23, 1, 1, 'INV-54350', 'Kalkulator', 'Citizen', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-10', 23000, 'Data demo inventaris perpustakaan.', 'items/nMIINPmKQQYabLrQajhi3xuKUxWRXabxYtaLIXXJ.jpg', true],
                [25, 5, 6, 'INV-83682', 'Pel Lantai', 'Vileda', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-03', 78000, 'Data demo inventaris perpustakaan.', 'items/fvZvNe4A2EYFd6D9BvTd8vI6LyRYjauesEEK5UEE.jpg', true],
                [26, 5, 3, 'INV-72604', 'Sapu Lantai', 'Bagus', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-04', 63000, 'Data demo inventaris perpustakaan.', 'items/89XL2LhVGHkCJCjStl8zGgkecoCpy88Z5rFHodyn.jpg', true],
                [27, 5, 2, 'INV-34856', 'Pel Lantai', 'bolde', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-06', 159000, 'Data demo inventaris perpustakaan.', 'items/1cZQYQMFvDQzAr7EtrYKYWHkopHY1nIcJGoUnFFa.jpg', true],
                [29, 4, 1, 'INV-11586', 'Proyektor', 'BenQ', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-04', 3399000, 'Data demo inventaris perpustakaan.', 'items/PuotcR80zbFFQJRe2tfvmDHj4XMpvUYRlC8LKuDy.jpg', true],
                [32, 5, 2, 'INV-87664', 'Sapu Lantai', 'Lion Star', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-06', 70000, 'Data demo inventaris perpustakaan.', 'items/vXAwiyFmmIc7ECD11npZKy7IfG71I5y235Us7PTA.jpg', true],
                [34, 5, 7, 'INV-59935', 'Tempat Sampah', 'Lion Star', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-07', 30000, 'Data demo inventaris perpustakaan.', 'items/Pm7rbQZGkMacBxBU3MvYUZmGAaProG6RlW0Kn6Vh.jpg', true],
                [35, 5, 7, 'INV-15565', 'Tempat Sampah', 'Napolly', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-12', 24000, 'Data demo inventaris perpustakaan.', 'items/02PbDMGvAhSxV37CuKEWa59DSAYlMzuMzSTCD3xt.jpg', true],
                [39, 4, 2, 'INV-18568', 'Laptop', 'Lenovo', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-13', 7400000, 'Data demo inventaris perpustakaan.', 'items/h8mZoQpyW2gdEBNRYJ02ecqBV740vjgAFENLuFij.jpg', true],
                [43, 4, 2, 'INV-80721', 'Laptop', 'HP', null, 1, 'Unit', 'Baik', 'Tersedia', '2026-11-02', 6750000, 'Data demo inventaris perpustakaan.', 'items/FyDFzMPU2uzzD22t7Xlw5UbqCnqtDqSF90bXQxut.jpg', true],
                [51, 1, 5, 'INV-0001', 'selotip', 'nachi', null, 1, 'pcs', 'Rusak', 'Rusak', '2026-11-09', 20000, null, 'items/3OvFN9hXbznzIaAiOk4LcVxblFSoLtvzGt5msnGn.jpg', true],
                [52, 1, 8, 'INV-0002', 'selotip', 'nachi', null, 1, 'pcs', 'Baik', 'Tersedia', '2026-11-09', 20000, null, 'items/3OvFN9hXbznzIaAiOk4LcVxblFSoLtvzGt5msnGn.jpg', true],
                [53, 1, 4, 'tsa-0003', 'lakban', 'nachi', null, 1, 'pcs', 'Baik', 'Dipinjam', '2026-11-01', 3000, null, 'items/3OvFN9hXbznzIaAiOk4LcVxblFSoLtvzGt5msnGn.jpg', true],
                [54, 1, 3, 'tsa-0004', 'lakban', 'nachi', null, 1, 'pcs', 'Perlu Perbaikan', 'Tersedia', '2026-11-03', 3000, null, 'items/3OvFN9hXbznzIaAiOk4LcVxblFSoLtvzGt5msnGn.jpg', true],
                [55, 1, 6, 'tsa-0005', 'lakban', 'nachi', null, 1, 'pcs', 'Baik', 'Tersedia', '2026-11-04', 3000, null, 'items/3OvFN9hXbznzIaAiOk4LcVxblFSoLtvzGt5msnGn.jpg', true],
                [56, 1, 8, 'INV-0003', 'pulpen', 'pilot', null, 1, 'pcs', 'Baik', 'Tersedia', '2026-11-16', 3000, null, 'items/cR0OusIetbDidr3YdwjXpoE4zUp4MY3CQOi4thab.jpg', true],
                [57, 1, 2, 'INV-0004', 'pulpen', 'pilot', null, 1, 'pcs', 'Baik', 'Tersedia', '2026-11-16', 3000, null, 'items/kn2K8pSkrVhc9qpaTRyZa1ic07cslovgqDBcx5gL.jpg', true],
                [58, 1, 1, 'INV-0005', 'pulpen', 'pilot', null, 1, 'pcs', 'Baik', 'Tersedia', '2026-11-16', 3000, null, 'items/9aXrnwVpTaloFQmgvNSaMyDkc2sfZrSfpXLlPIQn.jpg', true],
                [64, 1, 4, 'INV-0006', 'pulpen', 'kenko', null, 1, 'pcs', 'Baik', 'Tersedia', '2026-11-27', 27000, null, 'items/tujlTzKG3FmSjUmSu5rkl5u5OHq3Fk7gQo8T50mw.jpg', true],
                [65, 1, 3, 'INV-0007', 'pulpen', 'kenko', null, 1, 'pcs', 'Baik', 'Tersedia', '2026-11-27', 27000, null, 'items/tujlTzKG3FmSjUmSu5rkl5u5OHq3Fk7gQo8T50mw.jpg', true],
                [66, 1, 5, 'INV-0008', 'pulpen', 'kenko', null, 1, 'pcs', 'Rusak', 'Tersedia', '2026-11-27', 27000, null, 'items/tujlTzKG3FmSjUmSu5rkl5u5OHq3Fk7gQo8T50mw.jpg', true],
            ]
        );

        $transactionColumns = [
            'id', 'item_id', 'user_id', 'type', 'status', 'from_location', 'to_location',
            'from_person', 'to_person', 'quantity', 'transaction_date', 'loan_duration_days',
            'due_date', 'due_time', 'condition', 'notes', 'borrow_transaction_id',
        ];
        $transactions = array_map(
            fn (array $row) => array_combine($transactionColumns, $row),
            [
                [5, 55, 2, 'borrow', 'Ditemukan', 'Ruang Baca', 'Ruang Kepala Perpustakaan', 'Admin', 'Ana Wahyuni, S.Sos.', 1, '2026-11-12 13:59:00', null, '2026-11-14', '13:59:00', 'Baik', 'kerja', null],
                [6, 39, 2, 'borrow', 'Dikembalikan', 'Ruang Referensi', 'Ruang Administrasi', 'Admin', 'Ana Wahyuni, S.Sos.', 1, '2026-11-12 13:59:00', null, '2026-11-14', '13:59:00', 'Baik', 'kerja | Pengembalian oleh Ana Wahyuni, S.Sos., ke Ruang Referensi, kondisi Baik', null],
                [8, 55, 2, 'loss_report', 'Dikonfirmasi', 'Ruang Kepala Perpustakaan', null, 'Pegawai', 'Ana Wahyuni, S.Sos.', 1, '2026-11-12 16:52:37', null, null, null, 'Baik', 'ini hilang | Laporan kehilangan dikonfirmasi oleh Admin Inventaris pada 12-11-2026 16:53:39.', 5],
                [9, 55, 1, 'recovery', 'Ditemukan', 'Ruang Kepala Perpustakaan', 'Ruang Kepala Perpustakaan', 'Tidak diketahui', 'Admin Inventaris', 1, '2026-11-12 16:56:13', null, null, null, 'Baik', 'Barang ditemukan dan diperiksa. Status barang diperbarui menjadi Tersedia.', null],
                [10, 39, 2, 'return', 'Dikembalikan', 'Ruang Referensi', 'Ruang Referensi', 'Ana Wahyuni, S.Sos.', 'Admin', 1, '2026-11-12 17:03:00', null, null, null, 'Baik', null, 6],
                [14, 55, 2, 'borrow', 'Menunggu Persetujuan', 'Ruang Kepala Perpustakaan', 'Ruang Kepala Perpustakaan', 'Admin', 'Mansur Hidayat, S.IIP.', 1, '2026-11-15 07:15:46', null, '2026-11-17', '07:15:00', 'Baik', null, null],
                [15, 53, 2, 'loss_report', 'Dikonfirmasi', 'Ruang Administrasi', null, 'Pegawai', 'Ari Fatmawati Aisyah, SIP.', 1, '2026-11-15 07:17:32', null, null, null, 'Baik', 'lupa menaruh barang | Laporan kehilangan dikonfirmasi oleh Admin Inventaris pada 15-11-2026 07:17:52.', null],
                [17, 32, 2, 'loss_report', 'Dikonfirmasi', 'Ruang Referensi', null, 'Pegawai', 'Bagus', 1, '2026-11-16 13:16:17', null, null, null, 'Baik', 'lupa menaruh | Laporan kehilangan dikonfirmasi oleh Admin Inventaris pada 16-11-2026 13:16:50.', null],
                [19, 15, 2, 'borrow', 'Ditolak', 'Ruang Administrasi', 'Ruang Referensi', 'Admin', 'Esti Handayani, S.I.Pust.', 1, '2026-11-27 08:53:43', null, '2026-11-29', '08:53:00', 'Baik', null, null],
                [20, 57, 1, 'transfer', 'Dipindahkan', 'Ruang Administrasi', 'Ruang Referensi', 'Admin Inventaris', 'Admin Inventaris', 1, '2026-11-27 10:34:55', null, null, null, 'Baik', null, null],
                [21, 57, 2, 'borrow', 'Menunggu Persetujuan', 'Ruang Referensi', 'Ruang Baca', 'Admin', 'Ahmad Sugeng Riyadi', 1, '2026-11-27 10:38:20', null, '2026-11-29', '10:38:00', 'Baik', null, null],
                [22, 56, 2, 'borrow', 'Dikembalikan', 'Ruang Penyimpanan', 'Ruang Administrasi', 'Admin', 'Ahmad Sugeng Riyadi', 1, '2026-11-27 10:46:15', null, '2026-11-27', '10:49:00', 'Baik', 'menulis | Pengembalian oleh Ahmad Sugeng Riyadi, ke Ruang Penyimpanan, kondisi Baik', null],
                [23, 56, 2, 'return', 'Dikembalikan', 'Ruang Penyimpanan', 'Ruang Penyimpanan', 'Ahmad Sugeng Riyadi', 'Admin', 1, '2026-11-27 10:52:55', null, null, null, 'Baik', null, 22],
                [24, 58, 2, 'borrow', 'Ditemukan', 'Ruang Baca', 'Ruang Kepala Perpustakaan', 'Admin', 'Ahmad Sugeng Riyadi', 1, '2026-11-27 12:17:26', null, '2026-11-28', '12:17:00', 'Baik', 'membaca', null],
                [25, 5, 2, 'borrow', 'Dipinjam', 'Ruang Penyimpanan', 'Ruang Pengolahan', 'Admin', 'Hardika Dwi Hermawan, S.Pd., M.Sc', 1, '2026-11-27 12:59:41', null, '2026-11-27', '13:01:00', 'Perlu Perbaikan', 'untuk duduk', null],
                [26, 8, 2, 'borrow', 'Dikembalikan', 'Ruang Referensi', 'Ruang Administrasi', 'Admin', 'Muhammad Asharul Ma’ali, S.Kom.', 1, '2026-11-27 13:14:20', null, '2026-11-28', '13:14:00', 'Baik', 'kerja | Pengembalian oleh Ahmad Sugeng Riyadi, ke Ruang Referensi, kondisi Baik', null],
                [27, 8, 2, 'return', 'Dikembalikan', 'Ruang Referensi', 'Ruang Referensi', 'Ahmad Sugeng Riyadi', 'Admin', 1, '2026-11-27 13:16:00', null, null, null, 'Baik', null, 26],
                [28, 9, 1, 'transfer', 'Dipindahkan', 'Ruang Sirkulasi', 'Ruang Pengolahan', 'Admin Inventaris', 'Admin Inventaris', 1, '2026-11-27 13:23:40', null, null, null, 'Baik', null, null],
                [29, 55, 1, 'transfer', 'Dipindahkan', 'Ruang Kepala Perpustakaan', 'Ruang Pengolahan', 'Admin Inventaris', 'Admin Inventaris', 1, '2026-11-27 13:23:40', null, null, null, 'Baik', null, null],
                [30, 58, 2, 'loss_report', 'Dikonfirmasi', 'Ruang Kepala Perpustakaan', null, 'Pegawai', 'Ahmad Sugeng Riyadi', 1, '2026-11-27 13:29:30', null, null, null, 'Baik', 'barang hilang | Laporan kehilangan dikonfirmasi oleh Admin Inventaris pada 27-11-2026 13:29:55.', 24],
                [31, 58, 1, 'recovery', 'Ditemukan', 'Ruang Kepala Perpustakaan', 'Ruang Kepala Perpustakaan', 'Tidak diketahui', 'Admin Inventaris', 1, '2026-11-27 13:30:43', null, null, null, 'Baik', 'Barang ditemukan dan diperiksa. Status barang diperbarui menjadi Tersedia.', null],
            ]
        );

        DB::transaction(function () use ($categories, $locations, $items, $transactions): void {
            $this->insertSnapshotRows('categories', $categories, ['name']);
            $locationIds = $this->ensureLocations($locations);

            foreach ($items as &$item) {
                $item['location_id'] = $locationIds[$item['location_id']];
                if ($item['status'] === 'Rusak') {
                    $item['status'] = 'Tersedia';
                }
            }
            unset($item);

            $this->insertSnapshotRows('items', $items, ['code']);
            $this->insertSnapshotRows('transactions', $transactions, ['item_id', 'type', 'transaction_date']);
        });
    }

    private function ensureLocations(array $locations): array
    {
        $locationIds = [];
        $inserted = 0;
        $alreadyPresent = 0;

        foreach ($locations as $location) {
            $sourceId = $location['id'];
            unset($location['id']);

            $existing = DB::table('locations')->where('name', $location['name'])->first();
            if ($existing) {
                $locationIds[$sourceId] = $existing->id;
                $alreadyPresent++;
                continue;
            }

            $locationIds[$sourceId] = DB::table('locations')->insertGetId($location);
            $inserted++;
        }

        if ($this->command) {
            $this->command->info("locations: {$inserted} record ditambahkan, {$alreadyPresent} sudah ada.");
        }

        return $locationIds;
    }

    private function insertSnapshotRows(string $table, array $rows, array $identityColumns): void
    {
        $inserted = 0;
        $alreadyPresent = 0;

        foreach ($rows as $row) {
            $existing = DB::table($table)->where('id', $row['id'])->first();

            if ($existing) {
                foreach (array_merge(['id'], $identityColumns) as $column) {
                    if ((string) $existing->{$column} !== (string) $row[$column]) {
                        throw new RuntimeException("Data seeder {$table} bertabrakan dengan record id {$row['id']}.");
                    }
                }

                $alreadyPresent++;
                continue;
            }

            DB::table($table)->insert($row);
            $inserted++;
        }

        if ($this->command) {
            $this->command->info("{$table}: {$inserted} record ditambahkan, {$alreadyPresent} sudah ada.");
        }
    }
}
