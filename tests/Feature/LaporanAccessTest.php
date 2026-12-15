<?php

namespace Tests\Feature;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_only_see_approved_public_reports_and_their_own_status(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $otherStudent = User::factory()->create(['role' => 'student']);
        $ownPendingReport = $this->createReport($student, 'Laporan menunggu', 'pending');
        $this->createReport($otherStudent, 'Laporan privat', 'pending');
        $approvedReport = $this->createReport($otherStudent, 'Laporan disetujui', 'approved');

        $this->actingAs($student)
            ->get(route('laporan.index'))
            ->assertOk()
            ->assertSeeText('Laporan disetujui')
            ->assertDontSeeText('Laporan menunggu')
            ->assertDontSeeText('Laporan privat');

        $this->get(route('laporan.show', $ownPendingReport))
            ->assertOk()
            ->assertSeeText('Menunggu Verifikasi')
            ->assertDontSee('Tinjau laporan')
            ->assertDontSee('Edit Laporan')
            ->assertDontSee('Hapus Laporan');

        $this->get(route('laporan.show', $approvedReport))
            ->assertOk()
            ->assertDontSee('Tinjau laporan')
            ->assertDontSee('Edit Laporan')
            ->assertDontSee('Hapus Laporan');

        $this->get(route('laporan.show', Laporan::where('location', 'Laporan privat')->firstOrFail()))
            ->assertNotFound();
    }

    public function test_only_admins_can_review_or_manage_reports(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $admin = User::factory()->create(['role' => 'admin']);
        $report = $this->createReport($student, 'Laporan untuk ditinjau', 'pending');
        $changes = [
            'type' => 'found',
            'location' => 'Lokasi baru',
            'incident_date' => today()->toDateString(),
            'description' => 'Deskripsi baru',
        ];

        $this->actingAs($student)
            ->get(route('laporan.edit', $report))
            ->assertForbidden();
        $this->put(route('laporan.update', $report), $changes)->assertForbidden();
        $this->delete(route('laporan.destroy', $report))->assertForbidden();
        $this->patch(route('laporan.verifikasi', $report), ['status' => 'approved'])->assertForbidden();
        $this->assertDatabaseHas('laporan', ['id' => $report->id, 'status' => 'pending']);

        $this->actingAs($admin)
            ->get(route('laporan.show', $report))
            ->assertOk()
            ->assertSee('Tinjau laporan')
            ->assertSee('Edit Laporan')
            ->assertSee('Hapus Laporan');

        $this->patch(route('laporan.verifikasi', $report), ['status' => 'approved'])
            ->assertRedirect();
        $this->assertDatabaseHas('laporan', [
            'id' => $report->id,
            'status' => 'approved',
            'verified_by' => $admin->id,
        ]);
    }

    public function test_guests_cannot_open_report_submission_or_personal_report_pages(): void
    {
        config(['app.env' => 'local']);
        $reporter = User::factory()->create(['role' => 'student']);
        $pendingReport = $this->createReport($reporter, 'Laporan belum ditinjau', 'pending');

        $this->get(route('laporan.create'))->assertRedirect(route('login'));
        $this->get(route('laporan.saya'))->assertRedirect(route('login'));
        $this->get(route('laporan.show', $pendingReport))->assertNotFound();
    }

    private function createReport(User $reporter, string $location, string $status): Laporan
    {
        return Laporan::create([
            'user_id' => $reporter->id,
            'type' => 'found',
            'location' => $location,
            'incident_date' => today(),
            'description' => 'Deskripsi ' . $location,
            'status' => $status,
        ]);
    }
}
