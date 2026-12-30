<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Facility;
use App\Models\User;
use App\Models\Zone;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_directory_renders_with_all_seeded_facilities(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Janti Park Directory');
        $response->assertSee('Kolam Busa');
        $response->assertSee('Kolam Renang Anak-anak');
        $response->assertSee('Musholla');
        $response->assertSee('Login Pengelola');
        $this->assertEquals(29, Facility::count());
    }

    public function test_kiosk_mode_hides_admin_login_and_shows_quick_tap(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/kiosk');

        $response->assertStatus(200);
        $response->assertSee('Peta &amp; Informasi Fasilitas Janti Park', false);
        $response->assertSee('Toilet / Bilas');
        $response->assertSee('Reset Denah');
        $response->assertDontSee('Login Pengelola');
    }

    public function test_api_facilities_supports_search_and_category_filter(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->getJson('/api/facilities?q=Musholla');
        $response->assertStatus(200)
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.name', 'Musholla');

        $waterResponse = $this->getJson('/api/facilities?category=wahana-air');
        $waterResponse->assertStatus(200)
            ->assertJsonPath('count', 7);
    }

    public function test_admin_can_login_and_create_and_update_facility_coordinates(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@jantipark.com')->firstOrFail();
        $category = Category::firstOrFail();
        $zone = Zone::firstOrFail();

        $this->get('/admin/facilities')->assertRedirect('/login');
        $this->get('/login')->assertStatus(200)->assertSee('Login Pengelola');

        $this->actingAs($admin)->get('/admin/facilities')->assertStatus(200)->assertSee('Panel Pengelola Janti Park');
        $this->actingAs($admin)->get('/admin/facilities/create')->assertStatus(200)->assertSee('Map Coordinate Picker');

        $this->actingAs($admin)
            ->post('/admin/facilities', [
                'name' => 'Pos Informasi Baru',
                'icon' => 'ticket',
                'category_id' => $category->id,
                'zone_id' => $zone->id,
                'description' => 'Pusat informasi pengunjung baru di dekat loket.',
                'coord_x' => 65.25,
                'coord_y' => 78.50,
                'open_hours' => '08.00 - 16.00 WIB',
                'is_accessible' => '1',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/facilities');

        $facility = Facility::where('name', 'Pos Informasi Baru')->firstOrFail();
        $this->assertEquals('ticket', $facility->icon);
        $this->assertEquals(65.25, $facility->coord_x);
        $this->assertEquals(78.50, $facility->coord_y);

        $this->actingAs($admin)
            ->put("/admin/facilities/{$facility->id}", [
                'name' => 'Pos Informasi Baru',
                'icon' => 'shield',
                'category_id' => $category->id,
                'zone_id' => $zone->id,
                'description' => 'Pusat informasi pengunjung baru di dekat loket.',
                'coord_x' => 70.00,
                'coord_y' => 80.00,
                'open_hours' => '08.00 - 16.00 WIB',
                'is_accessible' => '1',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/facilities');

        $this->assertEquals(70.00, $facility->fresh()->coord_x);
        $this->assertEquals('shield', $facility->fresh()->icon);
    }
}
