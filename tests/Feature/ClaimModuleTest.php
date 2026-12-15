<?php

namespace Tests\Feature;

use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClaimModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_submit_one_claim_for_a_found_item_and_track_its_status(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $item = $this->createItem('found');
        $proof = 'Ada goresan kecil berbentuk huruf A di sisi kanan barang.';

        $this->actingAs($student)
            ->get(route('claims.create', $item))
            ->assertOk()
            ->assertSeeText($item->nama_barang)
            ->assertSee('name="proof_description"', false);

        $this->post(route('claims.store', $item), [
            'proof_description' => $proof,
            'contact_phone' => '081234567890',
        ])->assertRedirect(route('claims.index'))
            ->assertSessionHas('success');

        $claim = Claim::firstOrFail();
        $this->assertSame($student->id, $claim->user_id);
        $this->assertSame($item->id, $claim->item_id);
        $this->assertSame('pending', $claim->status);

        $this->get(route('claims.index'))
            ->assertOk()
            ->assertSeeText('Menunggu pemeriksaan')
            ->assertSeeText($item->nama_barang);

        $this->post(route('claims.store', $item), [
            'proof_description' => $proof,
        ])->assertRedirect(route('claims.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('claims', 1);
    }

    public function test_claims_are_private_and_only_admins_can_review_them(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $otherStudent = User::factory()->create(['role' => 'student']);
        $admin = User::factory()->create(['role' => 'admin']);
        $item = $this->createItem('found');

        $claim = Claim::create([
            'user_id' => $student->id,
            'item_id' => $item->id,
            'proof_description' => 'Bukti rahasia hanya untuk pemeriksaan admin.',
            'status' => 'pending',
        ]);

        $this->actingAs($otherStudent)
            ->get(route('claims.index'))
            ->assertOk()
            ->assertDontSeeText('Bukti rahasia hanya untuk pemeriksaan admin.');

        $this->patch(route('claims.review', $claim), [
            'status' => 'approved',
        ])->assertForbidden();

        $this->actingAs($admin)
            ->get(route('claims.index'))
            ->assertOk()
            ->assertSeeText('Bukti rahasia hanya untuk pemeriksaan admin.')
            ->assertSeeText($student->name);

        $this->patch(route('claims.review', $claim), [
            'status' => 'rejected',
        ])->assertSessionHasErrors('admin_note');

        $this->patch(route('claims.review', $claim), [
            'status' => 'approved',
            'admin_note' => 'Bukti cocok. Silakan hubungi admin.',
        ])->assertRedirect(route('claims.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('claims', [
            'id' => $claim->id,
            'status' => 'approved',
            'reviewed_by' => $admin->id,
            'admin_note' => 'Bukti cocok. Silakan hubungi admin.',
        ]);

        $this->actingAs($student)
            ->get(route('claims.index'))
            ->assertOk()
            ->assertSeeText('Disetujui')
            ->assertSeeText('Bukti cocok. Silakan hubungi admin.');
    }

    public function test_lost_items_cannot_be_claimed_and_claimed_items_cannot_be_deleted(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $lostItem = $this->createItem('lost');

        $this->actingAs($student)
            ->get(route('claims.create', $lostItem))
            ->assertNotFound();

        $this->post(route('claims.store', $lostItem), [
            'proof_description' => 'Bukti panjang untuk mencoba mengklaim barang hilang.',
        ])->assertNotFound();

        $foundItem = $this->createItem('found');
        Claim::create([
            'user_id' => $student->id,
            'item_id' => $foundItem->id,
            'proof_description' => 'Barang tersebut memiliki tanda unik yang saya ketahui.',
        ]);

        $this->delete(route('items.destroy', $foundItem))
            ->assertRedirect(route('items.show', $foundItem))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('items', ['id' => $foundItem->id]);
    }

    private function createItem(string $type): Item
    {
        return Item::create([
            'nama_barang' => $type === 'found' ? 'Dompet hitam' : 'Tas biru',
            'kategori' => 'Aksesori',
            'jenis' => $type,
            'deskripsi' => 'Barang ditemukan di lingkungan kampus.',
        ]);
    }
}
