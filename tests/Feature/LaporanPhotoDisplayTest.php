<?php

namespace Tests\Feature;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanPhotoDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_my_reports_show_uploaded_and_linked_photos(): void
    {
        $user = User::factory()->create();
        $uploadedPath = 'laporan/foto-barang.jpg';
        $linkedPhoto = 'https://example.com/foto-barang.png';

        Laporan::create([
            'user_id' => $user->id,
            'type' => 'found',
            'location' => 'Perpustakaan',
            'incident_date' => now()->toDateString(),
            'image_path' => $uploadedPath,
            'status' => 'pending',
        ]);
        Laporan::create([
            'user_id' => $user->id,
            'type' => 'lost',
            'location' => 'Kantin',
            'incident_date' => now()->toDateString(),
            'image_url' => $linkedPhoto,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->get('http://localhost:8000/laporan/saya');

        $response->assertOk()
            ->assertSee('http://localhost:8000/storage/'.$uploadedPath, false)
            ->assertSee($linkedPhoto, false)
            ->assertSee('Buka foto', false);
    }

    public function test_report_detail_has_a_link_to_open_the_photo(): void
    {
        $user = User::factory()->create();
        $laporan = Laporan::create([
            'user_id' => $user->id,
            'type' => 'found',
            'location' => 'Perpustakaan',
            'incident_date' => now()->toDateString(),
            'image_url' => 'https://example.com/foto-barang.png',
            'status' => 'approved',
        ]);

        $this->get(route('laporan.show', $laporan))
            ->assertOk()
            ->assertSee('Buka foto ukuran penuh', false)
            ->assertSee('https://example.com/foto-barang.png', false);
    }
}
