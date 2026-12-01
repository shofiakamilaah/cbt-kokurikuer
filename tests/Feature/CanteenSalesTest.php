<?php

namespace Tests\Feature;

use App\Models\Canteen;
use App\Models\CanteenSale;
use App\Models\Classroom;
use App\Models\DutyAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CanteenSalesTest extends TestCase
{
    use RefreshDatabase;

    public function test_canteen_officer_can_view_sales_page_and_navbar_has_pencatatan_link(): void
    {
        $canteen = Canteen::create(['name' => 'Kantin Utama']);
        $classroom = Classroom::create(['name' => 'PPLG X-1', 'grade_level' => 10]);

        $user = User::create([
            'name' => 'Petugas Kantin',
            'email' => 'canteen@wikrama.test',
            'password' => bcrypt('password123'),
            'role' => 'student',
            'nis' => '12610019',
            'classroom_id' => $classroom->id,
        ]);

        DutyAssignment::create([
            'user_id' => $user->id,
            'assignment_date' => today()->toDateString(),
            'task_type' => 'canteen',
            'floor_id' => null,
            'canteen_id' => $canteen->id,
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->get(route('duty.sales.index'));

        $response->assertStatus(200);
        $response->assertSee('Pencatatan Penjualan');
        $response->assertSee('Input Data Makanan yang Dijual');
        $response->assertSee('Nama Makanan yang Dijual');
        $response->assertSee('Harga Satuan (Rp)');
        $response->assertSee('Stok Awal');
        $response->assertSee('Terjual Berapa');
        $response->assertSee('Total Hasil Penjualan Keseluruhan');
    }

    public function test_canteen_officer_can_store_and_calculate_sales(): void
    {
        $canteen = Canteen::create(['name' => 'Kantin Utama']);
        $classroom = Classroom::create(['name' => 'PPLG X-1', 'grade_level' => 10]);
        $user = User::create([
            'name' => 'Petugas Kantin',
            'email' => 'canteen@wikrama.test',
            'password' => bcrypt('password123'),
            'role' => 'student',
            'nis' => '12610019',
            'classroom_id' => $classroom->id,
        ]);

        DutyAssignment::create([
            'user_id' => $user->id,
            'assignment_date' => today()->toDateString(),
            'task_type' => 'canteen',
            'floor_id' => null,
            'canteen_id' => $canteen->id,
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->post(route('duty.sales.store'), [
            'item_name' => 'Roti Bakar Coklat',
            'price' => 5000,
            'initial_stock' => 20,
            'quantity' => 15,
        ]);

        $response->assertRedirect(route('duty.sales.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('canteen_sales', [
            'user_id' => $user->id,
            'item_name' => 'Roti Bakar Coklat',
            'price' => 5000,
            'initial_stock' => 20,
            'quantity' => 15,
        ]);

        // Check calculation: 15 * 5000 = 75000
        $sale = CanteenSale::where('item_name', 'Roti Bakar Coklat')->latest()->first();
        $this->assertEquals(75000, $sale->total);
        $this->assertEquals(5, $sale->remaining_stock);
    }

    public function test_canteen_officer_can_edit_the_price_and_remaining_stock_of_their_sale(): void
    {
        $canteen = Canteen::create(['name' => 'Kantin Utama']);
        $classroom = Classroom::create(['name' => 'PPLG X-1', 'grade_level' => 10]);
        $user = User::create([
            'name' => 'Petugas Kantin',
            'email' => 'canteen.edit@example.test',
            'password' => bcrypt('password123'),
            'role' => 'student',
            'nis' => '12610020',
            'classroom_id' => $classroom->id,
        ]);
        DutyAssignment::create([
            'user_id' => $user->id,
            'assignment_date' => today()->toDateString(),
            'task_type' => 'canteen',
            'canteen_id' => $canteen->id,
            'created_by' => $user->id,
        ]);
        $sale = CanteenSale::create([
            'user_id' => $user->id,
            'canteen_id' => $canteen->id,
            'sale_date' => today()->toDateString(),
            'item_name' => 'Pukis',
            'price' => 3000,
            'initial_stock' => 45,
            'quantity' => 45,
        ]);

        $this->actingAs($user)
            ->put(route('duty.sales.update', $sale), [
                'price' => 4000,
                'initial_stock' => 50,
                'remaining_stock' => 5,
            ])
            ->assertRedirect(route('duty.sales.index'))
            ->assertSessionHas('success', 'Catatan penjualan berhasil diperbarui.');

        $this->assertDatabaseHas('canteen_sales', [
            'id' => $sale->id,
            'price' => 4000,
            'initial_stock' => 50,
            'quantity' => 45,
        ]);
        $this->assertSame(180000, $sale->fresh()->total);
        $this->assertSame(5, $sale->fresh()->remaining_stock);

        $this->actingAs($user)
            ->get(route('duty.sales.index'))
            ->assertOk()
            ->assertSee(route('duty.sales.update', $sale), false)
            ->assertSee('Edit Harga dan Stok');
    }

    public function test_canteen_officer_cannot_set_remaining_stock_above_initial_stock(): void
    {
        $canteen = Canteen::create(['name' => 'Kantin Utama']);
        $classroom = Classroom::create(['name' => 'PPLG X-1', 'grade_level' => 10]);
        $user = User::create([
            'name' => 'Petugas Kantin',
            'email' => 'canteen.stock@example.test',
            'password' => bcrypt('password123'),
            'role' => 'student',
            'nis' => '12610021',
            'classroom_id' => $classroom->id,
        ]);
        DutyAssignment::create([
            'user_id' => $user->id,
            'assignment_date' => today()->toDateString(),
            'task_type' => 'canteen',
            'canteen_id' => $canteen->id,
            'created_by' => $user->id,
        ]);
        $sale = CanteenSale::create([
            'user_id' => $user->id,
            'canteen_id' => $canteen->id,
            'sale_date' => today()->toDateString(),
            'item_name' => 'Pukis',
            'price' => 3000,
            'initial_stock' => 10,
            'quantity' => 4,
        ]);

        $this->actingAs($user)
            ->put(route('duty.sales.update', $sale), [
                'price' => 4000,
                'initial_stock' => 10,
                'remaining_stock' => 11,
            ])
            ->assertSessionHasErrors('remaining_stock');

        $this->assertDatabaseHas('canteen_sales', [
            'id' => $sale->id,
            'price' => 3000,
            'quantity' => 4,
        ]);
    }

    public function test_canteen_officer_cannot_edit_another_officers_sale(): void
    {
        $canteen = Canteen::create(['name' => 'Kantin Utama']);
        $classroom = Classroom::create(['name' => 'PPLG X-1', 'grade_level' => 10]);
        $owner = User::create([
            'name' => 'Pemilik Penjualan',
            'email' => 'canteen.owner@example.test',
            'password' => bcrypt('password123'),
            'role' => 'student',
            'nis' => '12610022',
            'classroom_id' => $classroom->id,
        ]);
        $otherOfficer = User::create([
            'name' => 'Petugas Lain',
            'email' => 'canteen.other@example.test',
            'password' => bcrypt('password123'),
            'role' => 'student',
            'nis' => '12610023',
            'classroom_id' => $classroom->id,
        ]);
        foreach ([$owner, $otherOfficer] as $officer) {
            DutyAssignment::create([
                'user_id' => $officer->id,
                'assignment_date' => today()->toDateString(),
                'task_type' => 'canteen',
                'canteen_id' => $canteen->id,
                'created_by' => $officer->id,
            ]);
        }
        $sale = CanteenSale::create([
            'user_id' => $owner->id,
            'canteen_id' => $canteen->id,
            'sale_date' => today()->toDateString(),
            'item_name' => 'Pukis',
            'price' => 3000,
            'initial_stock' => 10,
            'quantity' => 4,
        ]);

        $this->actingAs($otherOfficer)
            ->put(route('duty.sales.update', $sale), [
                'price' => 4000,
                'initial_stock' => 10,
                'remaining_stock' => 1,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('canteen_sales', [
            'id' => $sale->id,
            'user_id' => $owner->id,
            'price' => 3000,
            'quantity' => 4,
        ]);
    }
}
