<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionAdminActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_does_not_see_borrow_and_return_buttons_in_transaction_menu(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('transactions.index'))
            ->assertOk()
            ->assertDontSee('Ambil Barang')
            ->assertDontSee('Kembalikan Barang')
            ->assertSee('Ekspor CSV')
            ->assertDontSee('Pindahkan Barang');
    }

    public function test_regular_user_sees_borrow_and_return_buttons_in_transaction_menu(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($user)
            ->get(route('transactions.index'))
            ->assertOk()
            ->assertSee('Ambil Barang')
            ->assertSee('Kembalikan Barang')
            ->assertSee('Ekspor CSV')
            ->assertDontSee('Pindahkan Barang');
    }

    public function test_admin_can_start_item_transfer_from_items_menu_next_to_add_item(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($admin)->get(route('items.index'));
        $response->assertOk()
            ->assertSeeInOrder(['Pindahkan Barang', 'Tambah Barang']);
    }

    public function test_transaction_menu_shows_item_code_column(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $item = \App\Models\Item::create([
            'code' => 'BRG-999',
            'name' => 'Buku Ensiklopedia',
            'quantity' => 1,
            'status' => 'Tersedia',
        ]);
        \App\Models\Transaction::create([
            'item_id' => $item->id,
            'user_id' => $user->id,
            'type' => 'borrow',
            'status' => 'Dipinjam',
            'from_location' => 'Perpustakaan',
            'to_location' => 'Ruang Baca',
            'quantity' => 1,
            'transaction_date' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('transactions.index'))
            ->assertOk()
            ->assertSee('<th>Barang</th>', false)
            ->assertSee('<th>Kode Barang</th>', false)
            ->assertSee('Buku Ensiklopedia')
            ->assertSee('BRG-999');
    }

    public function test_transaction_item_name_shows_brand_below_it(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $item = \App\Models\Item::create([
            'code' => 'BRG-BRAND-01',
            'name' => 'Komputer Desktop',
            'brand' => 'Dell',
            'quantity' => 1,
            'status' => 'Tersedia',
        ]);
        \App\Models\Transaction::create([
            'item_id' => $item->id,
            'user_id' => $user->id,
            'type' => 'borrow',
            'status' => 'Dipinjam',
            'quantity' => 1,
            'transaction_date' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('transactions.index'))
            ->assertOk()
            ->assertSee('<div>Komputer Desktop</div>', false)
            ->assertSee('<small class="text-secondary opacity-75">Dell</small>', false);
    }

    public function test_transaction_menu_filters_by_borrowing_staff_instead_of_user(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $staff = \App\Models\Staff::create(['name' => 'Siti Aminah', 'is_active' => true]);
        \App\Models\Staff::create(['name' => 'Budi Santoso', 'is_active' => true]);

        foreach ([
            ['code' => 'STAFF-FILTER-01', 'name' => 'Barang Siti', 'to_person' => $staff->name],
            ['code' => 'STAFF-FILTER-02', 'name' => 'Barang Budi', 'to_person' => 'Budi Santoso'],
        ] as $transactionData) {
            $item = \App\Models\Item::create([
                'code' => $transactionData['code'],
                'name' => $transactionData['name'],
                'quantity' => 1,
                'status' => 'Tersedia',
            ]);

            \App\Models\Transaction::create([
                'item_id' => $item->id,
                'user_id' => $admin->id,
                'type' => 'borrow',
                'status' => 'Dipinjam',
                'to_person' => $transactionData['to_person'],
                'quantity' => 1,
                'transaction_date' => now(),
            ]);
        }

        $this->actingAs($admin)
            ->get(route('transactions.index', ['staff_id' => $staff->id]))
            ->assertOk()
            ->assertSee('name="staff_id"', false)
            ->assertDontSee('name="user_id"', false)
            ->assertSee('STAFF-FILTER-01')
            ->assertDontSee('STAFF-FILTER-02');

        $export = $this->get(route('transactions.export', ['staff_id' => $staff->id]))
            ->assertDownload('transactions-export.csv');

        $this->assertStringContainsString('STAFF-FILTER-01', $export->streamedContent());
        $this->assertStringNotContainsString('STAFF-FILTER-02', $export->streamedContent());
    }
}
