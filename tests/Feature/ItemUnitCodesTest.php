<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Category;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ItemUnitCodesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_create_form_shows_unit_code_and_location_columns_with_one_brand_field_in_details(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]))
            ->get(route('items.create'))
            ->assertOk()
            ->assertSee('<th scope="col">Kode inventaris <span class="text-danger">*</span></th>', false)
            ->assertSee('<th scope="col">Lokasi <span class="text-danger">*</span></th>', false)
            ->assertDontSee('<th scope="col">Merek <span class="text-danger">*</span></th>', false)
            ->assertSee('id="itemBrand"', false)
            ->assertSee('name="brand"', false)
            ->assertSee('Keterangan <span class="text-secondary small fw-normal">(opsional)</span>', false)
            ->assertSee('id="clientValidationAlert"', false)
            ->assertSee('Kolom wajib diisi:', false)
            ->assertSee('Lengkapi formulir dan klik', false)
            ->assertSee("addEventListener('beforeunload'", false)
            ->assertSee('id="unsavedChangesDialog"', false)
            ->assertSee('unsavedChangesDialog.showModal()', false)
            ->assertDontSee("window.confirm('Isian tambah barang belum disimpan.", false);
    }

    public function test_create_form_brand_suggestions_are_grouped_by_existing_item_name(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        Item::create([
            'code' => 'SAPU-OLD-01',
            'name' => 'Sapu',
            'brand' => 'CleanCo',
            'quantity' => 1,
            'status' => 'Tersedia',
            'is_active' => true,
        ]);
        Item::create([
            'code' => 'SAPU-OLD-02',
            'name' => 'Sapu',
            'brand' => 'MopPro',
            'quantity' => 1,
            'status' => 'Tersedia',
            'is_active' => true,
        ]);
        Item::create([
            'code' => 'EMBER-OLD-01',
            'name' => 'Ember',
            'brand' => 'Plastik Jaya',
            'quantity' => 1,
            'status' => 'Tersedia',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('items.create'))
            ->assertOk()
            ->assertViewHas('brandsByItemName', function ($brandsByName) {
                return ($brandsByName['Sapu'] ?? []) === ['CleanCo', 'MopPro']
                    && ($brandsByName['Ember'] ?? []) === ['Plastik Jaya'];
            });
    }

    public function test_each_unit_is_saved_with_its_own_code(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
        $this->post(route('items.store'), $this->payload())
            ->assertSessionHasNoErrors()->assertRedirect(route('items.index'));

        $this->assertDatabaseCount('items', 3);
        foreach (['SAPU-01', 'SAPU-02', 'SAPU-03'] as $code) {
            $this->assertDatabaseHas('items', ['code' => $code, 'name' => 'Sapu', 'quantity' => 1]);
        }
    }

    public function test_description_is_optional_when_creating_items(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
        $payload = $this->payload();
        $payload['description'] = '';

        $this->post(route('items.store'), $payload)
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('items.index'));

        $this->assertDatabaseHas('items', [
            'code' => 'SAPU-01',
            'description' => null,
        ]);
    }

    public function test_missing_purchase_price_returns_a_named_validation_error(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
        $payload = $this->payload();
        $payload['purchase_price'] = '';

        $this->post(route('items.store'), $payload)
            ->assertSessionHasErrors(['purchase_price' => 'Harga pembelian wajib diisi.']);

        $this->assertDatabaseCount('items', 0);
    }

    public function test_missing_name_and_quantity_return_named_validation_errors(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
        $payload = $this->payload();
        unset($payload['name'], $payload['quantity']);

        $this->post(route('items.store'), $payload)
            ->assertSessionHasErrors([
                'name' => 'Nama barang wajib diisi.',
                'quantity' => 'Jumlah unit wajib diisi.',
            ]);

        $this->assertDatabaseCount('items', 0);
    }

    public function test_other_required_fields_are_reported_while_specification_stays_optional(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
        $payload = $this->payload();
        $payload['category_id'] = '';
        $payload['unit_locations'] = ['', '', ''];
        $payload['brand'] = '';
        $payload['description'] = '';
        $payload['purchase_date'] = '';
        $payload['photo'] = null;

        $this->post(route('items.store'), $payload)
            ->assertSessionHasErrors([
                'category_id' => 'Kategori wajib diisi.',
                'unit_locations.0' => 'Lokasi unit wajib diisi.',
                'brand' => 'Merek barang wajib diisi.',
                'purchase_date' => 'Tanggal pembelian wajib diisi.',
                'photo' => 'Foto barang wajib diunggah atau tersedia dari merek.',
            ])
            ->assertSessionDoesntHaveErrors('specification');

        $this->assertDatabaseCount('items', 0);
    }

    public function test_each_unit_uses_the_same_brand_and_can_have_its_own_location(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
        $roomA = Location::create(['name' => 'Ruang A', 'is_active' => true]);
        $roomB = Location::create(['name' => 'Ruang B', 'is_active' => true]);
        $roomC = Location::create(['name' => 'Ruang C', 'is_active' => true]);

        $this->post(route('items.store'), array_merge($this->payload(), [
            'unit_locations' => [$roomA->id, $roomB->id, $roomC->id],
            'brand' => 'Merek Sama',
        ]))->assertSessionHasNoErrors()->assertRedirect(route('items.index'));

        $this->assertDatabaseHas('items', [
            'code' => 'SAPU-01',
            'location_id' => $roomA->id,
            'brand' => 'Merek Sama',
        ]);
        $this->assertDatabaseHas('items', [
            'code' => 'SAPU-02',
            'location_id' => $roomB->id,
            'brand' => 'Merek Sama',
        ]);
        $this->assertDatabaseHas('items', [
            'code' => 'SAPU-03',
            'location_id' => $roomC->id,
            'brand' => 'Merek Sama',
        ]);
    }

    public function test_duplicate_existing_or_missing_codes_do_not_save_any_units(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
        $payload = $this->payload();
        $payload['codes'] = ['SAPU-01', 'SAPU-01', 'SAPU-03'];
        $this->post(route('items.store'), $payload)->assertSessionHasErrors('codes.0');
        $this->assertDatabaseCount('items', 0);

        $payload['codes'] = ['SAPU-01'];
        $this->post(route('items.store'), $payload)->assertSessionHasErrors('codes');
        $this->assertDatabaseCount('items', 0);

        Item::create(['code' => 'SAPU-01', 'name' => 'Sapu lama', 'quantity' => 1, 'status' => 'Tersedia']);
        $this->post(route('items.store'), $this->payload())->assertSessionHasErrors('codes.0');
        $this->assertDatabaseCount('items', 1);
    }

    public function test_multiple_item_rows_save_each_item_with_its_own_codes_and_details(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
        $this->post(route('items.store'), [
            'items' => [
                [
                    'name' => 'Sapu',
                    'brand' => 'CleanCo',
                    'quantity' => 2,
                    'codes' => ['MULTI-SAPU-01', 'MULTI-SAPU-02'],
                    'purchase_price' => 25000,
                    'unit' => 'pcs',
                    'condition' => 'Baik',
                    'status' => 'Tersedia',
                    'specification' => 'Gagang panjang',
                ],
                [
                    'name' => 'Ember',
                    'brand' => 'Plastik Jaya',
                    'quantity' => 1,
                    'codes' => ['MULTI-EMBER-01'],
                    'purchase_price' => 15000,
                    'unit' => 'unit',
                    'condition' => 'Baik',
                    'status' => 'Tersedia',
                    'description' => 'Untuk kebersihan',
                ],
            ],
        ])->assertSessionHasNoErrors()->assertRedirect(route('items.index'));

        $this->assertDatabaseCount('items', 3);
        $this->assertDatabaseHas('items', [
            'code' => 'MULTI-SAPU-02',
            'name' => 'Sapu',
            'brand' => 'CleanCo',
            'quantity' => 1,
            'specification' => 'Gagang panjang',
        ]);
        $this->assertDatabaseHas('items', [
            'code' => 'MULTI-EMBER-01',
            'name' => 'Ember',
            'brand' => 'Plastik Jaya',
            'quantity' => 1,
            'description' => 'Untuk kebersihan',
        ]);
    }

    public function test_multiple_item_rows_reject_duplicate_codes_without_saving_any_items(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
        $this->post(route('items.store'), [
            'items' => [
                ['name' => 'Sapu', 'quantity' => 1, 'codes' => ['DUP-CODE'], 'purchase_price' => 0, 'unit' => 'pcs', 'condition' => 'Baik', 'status' => 'Tersedia'],
                ['name' => 'Ember', 'quantity' => 1, 'codes' => ['dup-code'], 'purchase_price' => 0, 'unit' => 'pcs', 'condition' => 'Baik', 'status' => 'Tersedia'],
            ],
        ])->assertSessionHasErrors('items.1.codes.0');

        $this->assertDatabaseCount('items', 0);
    }

    public function test_multiple_item_rows_require_one_inventory_code_per_unit(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
        $this->post(route('items.store'), [
            'items' => [
                ['name' => 'Sapu', 'quantity' => 2, 'codes' => ['ONLY-ONE'], 'purchase_price' => 0, 'unit' => 'pcs', 'condition' => 'Baik', 'status' => 'Tersedia'],
            ],
        ])->assertSessionHasErrors('items.0.codes');

        $this->assertDatabaseCount('items', 0);
    }

    private function payload(): array
    {
        $category = Category::firstOrCreate(['name' => 'Kategori Uji']);
        $location = Location::firstOrCreate(['name' => 'Lokasi Uji'], ['is_active' => true]);

        return [
            'name' => 'Sapu',
            'category_id' => $category->id,
            'quantity' => 3,
            'codes' => ['SAPU-01', 'SAPU-02', 'SAPU-03'],
            'unit_locations' => array_fill(0, 3, $location->id),
            'brand' => 'Merek A',
            'description' => 'Barang untuk keperluan kebersihan.',
            'purchase_date' => '2026-01-01',
            'purchase_price' => 0,
            'photo' => UploadedFile::fake()->image('sapu.jpg'),
            'unit' => 'pcs',
            'condition' => 'Baik',
            'status' => 'Tersedia',
        ];
    }
}
