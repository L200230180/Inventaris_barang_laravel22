<?php

namespace Tests\Feature;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryInventorySeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_loads_the_phpmyadmin_snapshot_and_is_safe_to_rerun(): void
    {
        $this->seed();

        $this->assertDatabaseCount('categories', 5);
        $this->assertDatabaseCount('locations', 9);
        $this->assertDatabaseCount('items', 34);
        $this->assertDatabaseCount('transactions', 21);
        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('staff', 27);
        $this->assertDatabaseHas('items', [
            'id' => 66,
            'code' => 'INV-0008',
            'condition' => 'Rusak',
            'status' => 'Tersedia',
        ]);
        $this->assertDatabaseHas('transactions', [
            'id' => 31,
            'item_id' => 58,
            'type' => 'recovery',
            'status' => 'Ditemukan',
        ]);

        Item::where('id', 66)->update(['name' => 'Barang yang sudah diedit']);
        $this->seed();

        $this->assertDatabaseCount('categories', 5);
        $this->assertDatabaseCount('locations', 9);
        $this->assertDatabaseCount('items', 34);
        $this->assertDatabaseCount('transactions', 21);
        $this->assertDatabaseHas('items', [
            'id' => 66,
            'name' => 'Barang yang sudah diedit',
        ]);
    }
}