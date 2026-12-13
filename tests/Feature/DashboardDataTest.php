<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_uses_database_totals_and_recent_reports(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin FindIt',
            'role' => 'admin',
        ]);
        User::factory()->count(2)->create(['role' => 'student']);
        $reporter = User::factory()->create([
            'name' => 'Mahasiswa Pelapor',
            'role' => 'student',
        ]);

        Laporan::create([
            'user_id' => $reporter->id,
            'type' => 'found',
            'location' => 'Perpustakaan lantai dua',
            'incident_date' => today(),
            'description' => 'Tas hitam tertinggal.',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Selamat datang, Admin FindIt')
            ->assertSeeText('Mahasiswa Pelapor')
            ->assertSeeText('Perpustakaan lantai dua')
            ->assertSeeText('Klaim menunggu');
    }

    public function test_student_dashboard_shows_own_report_counts_and_latest_found_items(): void
    {
        $student = User::factory()->create([
            'name' => 'Hasya Putri',
            'role' => 'student',
        ]);

        Laporan::create([
            'user_id' => $student->id,
            'type' => 'lost',
            'location' => 'Aula kampus',
            'incident_date' => today(),
            'description' => 'Kartu mahasiswa.',
            'status' => 'pending',
        ]);

        Item::create([
            'nama_barang' => 'Botol minum biru',
            'kategori' => 'Perlengkapan',
            'jenis' => 'found',
            'deskripsi' => 'Ditemukan di kantin.',
        ]);

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSeeText('Halo, Hasya Putri')
            ->assertSeeText('Aula kampus')
            ->assertSeeText('Botol minum biru')
            ->assertSeeText('Fitur klaim belum tersambung ke database aplikasi');
    }
}
