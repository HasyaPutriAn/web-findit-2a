<?php

namespace Tests\Feature;

use App\Models\HandoverRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HandoverModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_and_view_a_handover_record(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('handovers.store'), [
                'item_name' => 'Dompet biru',
                'recipient_name' => 'Mahasiswa Penerima',
                'recipient_identity' => '20260001',
                'recipient_phone' => '081234567890',
                'handover_location' => 'Pos keamanan kampus',
                'notes' => 'Diterima dalam kondisi baik.',
            ])
            ->assertRedirect(route('handovers.index'))
            ->assertSessionHas('success');

        $record = HandoverRecord::firstOrFail();
        $this->assertSame('completed', $record->status);
        $this->assertSame($admin->id, $record->handed_over_by);
        $this->assertStringStartsWith('BAST-'.now()->format('Ymd').'-', $record->handover_code);

        $this->get(route('handovers.index'))
            ->assertOk()
            ->assertSeeText($record->handover_code)
            ->assertSeeText('Dompet biru')
            ->assertSeeText('Mahasiswa Penerima');
    }

    public function test_only_admins_can_create_handover_records(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)
            ->get(route('handovers.index'))
            ->assertForbidden();

        $this->actingAs($student)
            ->post(route('handovers.store'), [])
            ->assertForbidden();

        $this->assertDatabaseCount('handover_records', 0);
    }
}
