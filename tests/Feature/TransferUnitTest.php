<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Location;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransferUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_transfer_form_can_search_items_and_shows_their_current_location(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $origin = Location::ensureActive('Ruang Penyimpanan');
        Item::create([
            'code' => 'TRANSFER-SEARCH',
            'name' => 'Kursi Lipat',
            'brand' => 'UMS',
            'location_id' => $origin->id,
            'quantity' => 1,
            'status' => 'Tersedia',
        ]);

        $this->actingAs($admin)->get(route('transactions.transfer'))
            ->assertOk()
            ->assertSee('id="transferItemSearch"', false)
            ->assertSee('aria-multiselectable="true"', false)
            ->assertSee('name="item_ids[]"', false)
            ->assertSee('data-search="TRANSFER-SEARCH Kursi Lipat UMS"', false)
            ->assertSee('data-location="Ruang Penyimpanan"', false)
            ->assertDontSee('name="transferred_by"', false)
            ->assertDontSee('name="transaction_time"', false)
            ->assertDontSee('name="reason"', false)
            ->assertDontSee('name="notes"', false)
            ->assertDontSee('name="from_location"', false);
    }

    public function test_transfer_source_location_is_derived_from_the_selected_item(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $origin = Location::ensureActive('Ruang Penyimpanan');
        $destination = Location::create(['name' => 'Ruang Baca']);
        $item = Item::create([
            'code' => 'TRANSFER-SOURCE',
            'name' => 'Kursi',
            'location_id' => $origin->id,
            'quantity' => 1,
            'status' => 'Tersedia',
        ]);

        $this->actingAs($admin)->post(route('transactions.transfer'), [
            'item_ids' => [$item->id],
            'from_location' => 'Lokasi palsu',
            'to_location' => $destination->name,
            'transaction_date' => now()->toDateString(),
        ])->assertRedirect(route('transactions.index'));

        $this->assertDatabaseHas('transactions', [
            'item_id' => $item->id,
            'type' => 'transfer',
            'from_location' => 'Ruang Penyimpanan',
            'to_location' => 'Ruang Baca',
            'from_person' => $admin->name,
            'to_person' => $admin->name,
        ]);
    }

    public function test_transfer_updates_unit_location_without_changing_availability_status(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $origin = Location::ensureActive('Ruang Penyimpanan');
        $destination = Location::create(['name' => 'Ruang Baca']);
        $item = Item::create([
            'code' => 'TRANSFER-001',
            'name' => 'Kursi',
            'location_id' => $origin->id,
            'quantity' => 1,
            'status' => 'Tersedia',
        ]);

        $this->actingAs($admin)->get(route('transactions.transfer'))
            ->assertOk()
            ->assertSee('id="transferItemSearch"', false)
            ->assertSee('role="listbox" aria-label="Pilih barang"', false)
            ->assertSee('aria-multiselectable="true"', false)
            ->assertSee('data-location="Ruang Penyimpanan"', false)
            ->assertDontSee('name="transferred_by"', false)
            ->assertDontSee('name="transaction_time"', false)
            ->assertDontSee('name="reason"', false)
            ->assertDontSee('name="notes"', false)
            ->assertDontSee('name="from_location"', false);

        $this->post(route('transactions.transfer'), [
            'item_ids' => [$item->id],
            'from_location' => 'Lokasi palsu',
            'to_location' => $destination->name,
            'transaction_date' => now()->toDateString(),
        ])->assertRedirect(route('transactions.index'));

        $this->assertSame('Tersedia', $item->fresh()->status);
        $this->assertSame($destination->id, $item->fresh()->location_id);
        $this->assertDatabaseHas('transactions', [
            'item_id' => $item->id,
            'type' => 'transfer',
            'status' => 'Dipindahkan',
            'from_location' => $origin->name,
            'to_location' => $destination->name,
            'quantity' => 1,
        ]);
    }

    public function test_transfer_rejects_a_unit_with_an_active_loan(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $origin = Location::ensureActive('Ruang Penyimpanan');
        Location::create(['name' => 'Ruang Baca']);
        $item = Item::create([
            'code' => 'TRANSFER-002',
            'name' => 'Kursi',
            'location_id' => $origin->id,
            'quantity' => 1,
            'status' => 'Dipinjam',
        ]);
        Transaction::create([
            'item_id' => $item->id,
            'type' => 'borrow',
            'status' => 'Dipinjam',
            'quantity' => 1,
            'transaction_date' => now(),
        ]);

        $this->actingAs($admin)->from(route('transactions.transfer'))->post(route('transactions.transfer'), [
            'item_ids' => [$item->id],
            'to_location' => 'Ruang Baca',
            'transaction_date' => now()->toDateString(),
        ])->assertRedirect(route('transactions.transfer'))
            ->assertSessionHasErrors('item_ids');

        $this->assertSame($origin->id, $item->fresh()->location_id);
        $this->assertDatabaseCount('transactions', 1);
    }

    public function test_damaged_items_are_not_offered_or_accepted_for_transfer(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $destination = Location::create(['name' => 'Ruang Baca', 'is_active' => true]);
        $damagedItem = Item::create([
            'code' => 'TRANSFER-DAMAGED',
            'name' => 'Barang Rusak',
            'quantity' => 1,
            'condition' => 'Rusak',
            'status' => 'Tersedia',
        ]);

        $this->actingAs($admin)->get(route('transactions.transfer'))
            ->assertOk()
            ->assertDontSee('TRANSFER-DAMAGED')
            ->assertDontSee('Barang Rusak');

        $this->post(route('transactions.transfer'), [
            'item_ids' => [$damagedItem->id],
            'to_location' => $destination->name,
            'transaction_date' => now()->toDateString(),
        ])->assertSessionHasErrors('item_ids');

        $this->assertDatabaseMissing('transactions', ['item_id' => $damagedItem->id, 'type' => 'transfer']);
    }

    public function test_multiple_units_can_be_transferred_to_the_same_location_in_one_request(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $originA = Location::ensureActive('Ruang Penyimpanan A');
        $originB = Location::ensureActive('Ruang Penyimpanan B');
        $destination = Location::create(['name' => 'Ruang Baca', 'is_active' => true]);
        $firstItem = Item::create([
            'code' => 'TRANSFER-MULTI-01',
            'name' => 'Kursi A',
            'location_id' => $originA->id,
            'quantity' => 1,
            'status' => 'Tersedia',
        ]);
        $secondItem = Item::create([
            'code' => 'TRANSFER-MULTI-02',
            'name' => 'Kursi B',
            'location_id' => $originB->id,
            'quantity' => 1,
            'status' => 'Tersedia',
        ]);
        $transferDate = now()->subDay()->toDateString();

        $this->actingAs($admin)->post(route('transactions.transfer'), [
            'item_ids' => [$firstItem->id, $secondItem->id],
            'to_location' => $destination->name,
            'transaction_date' => $transferDate,
        ])->assertRedirect(route('transactions.index'))
            ->assertSessionHas('success', 'Perpindahan untuk 2 barang berhasil dicatat.');

        $this->assertSame($destination->id, $firstItem->fresh()->location_id);
        $this->assertSame($destination->id, $secondItem->fresh()->location_id);
        $this->assertDatabaseCount('transactions', 2);

        foreach ([
            [$firstItem, $originA],
            [$secondItem, $originB],
        ] as [$item, $origin]) {
            $transaction = Transaction::where('item_id', $item->id)->where('type', 'transfer')->firstOrFail();
            $this->assertSame($origin->name, $transaction->from_location);
            $this->assertSame($destination->name, $transaction->to_location);
            $this->assertSame($admin->name, $transaction->from_person);
            $this->assertSame($transferDate, $transaction->transaction_date->toDateString());
            $this->assertNull($transaction->notes);
        }
    }

    public function test_invalid_item_in_multiple_transfer_does_not_move_any_items(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $origin = Location::ensureActive('Ruang Penyimpanan');
        $destination = Location::create(['name' => 'Ruang Baca', 'is_active' => true]);
        $availableItem = Item::create([
            'code' => 'TRANSFER-MIXED-01',
            'name' => 'Kursi baik',
            'location_id' => $origin->id,
            'quantity' => 1,
            'status' => 'Tersedia',
        ]);
        $damagedItem = Item::create([
            'code' => 'TRANSFER-MIXED-02',
            'name' => 'Kursi rusak',
            'location_id' => $origin->id,
            'quantity' => 1,
            'condition' => 'Rusak',
            'status' => 'Tersedia',
        ]);
        $damagedItemLocation = $damagedItem->location_id;

        $this->actingAs($admin)->from(route('transactions.transfer'))->post(route('transactions.transfer'), [
            'item_ids' => [$availableItem->id, $damagedItem->id],
            'to_location' => $destination->name,
            'transaction_date' => now()->toDateString(),
        ])->assertRedirect(route('transactions.transfer'))
            ->assertSessionHasErrors('item_ids');

        $this->assertSame($origin->id, $availableItem->fresh()->location_id);
        $this->assertSame($damagedItemLocation, $damagedItem->fresh()->location_id);
        $this->assertDatabaseCount('transactions', 0);
    }
}
