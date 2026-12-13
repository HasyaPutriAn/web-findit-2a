<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ItemsModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_items_can_be_created_and_viewed_with_an_uploaded_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('items.store'), [
            'nama_barang' => 'Laptop kampus',
            'kategori' => 'Elektronik',
            'jenis' => 'found',
            'deskripsi' => 'Laptop hitam ditemukan di perpustakaan.',
            'warna' => 'Hitam',
            'merek' => 'Lenovo',
            'foto' => $this->fakeImage('laptop.png'),
        ]);

        $item = Item::firstOrFail();
        $response->assertRedirect(route('items.show', $item));
        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'nama_barang' => 'Laptop kampus',
            'jenis' => 'found',
        ]);
        Storage::disk('public')->assertExists($item->foto);

        $this->get(route('items.show', $item))
            ->assertOk()
            ->assertSeeText('Laptop kampus')
            ->assertSeeText('Elektronik')
            ->assertSee('src="/storage/'.$item->foto.'"', false);
    }

    public function test_items_can_be_searched_and_filtered_by_category_and_type(): void
    {
        Item::create([
            'nama_barang' => 'Dompet biru',
            'kategori' => 'Aksesori',
            'jenis' => 'lost',
            'deskripsi' => 'Dompet kulit tertinggal.',
        ]);
        Item::create([
            'nama_barang' => 'Botol minum',
            'kategori' => 'Perlengkapan',
            'jenis' => 'found',
            'deskripsi' => 'Botol di ruang kelas.',
        ]);

        $this->get(route('items.index', [
            'q' => 'Dompet',
            'kategori' => 'Aksesori',
            'jenis' => 'lost',
        ]))
            ->assertOk()
            ->assertSeeText('Dompet biru')
            ->assertDontSeeText('Botol minum');
    }

    public function test_items_can_be_updated_and_deleted_with_photo_cleanup(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('items/old.jpg', 'old-photo');
        $user = User::factory()->create();
        $item = Item::create([
            'nama_barang' => 'Payung',
            'kategori' => 'Aksesori',
            'jenis' => 'lost',
            'deskripsi' => 'Payung lipat.',
            'foto' => 'items/old.jpg',
        ]);

        $this->actingAs($user)->put(route('items.update', $item), [
            'nama_barang' => 'Payung hitam',
            'kategori' => 'Aksesori',
            'jenis' => 'lost',
            'deskripsi' => 'Payung lipat warna hitam.',
            'foto' => $this->fakeImage('new.png'),
        ])->assertRedirect(route('items.show', $item));

        $item->refresh();
        $this->assertSame('Payung hitam', $item->nama_barang);
        Storage::disk('public')->assertMissing('items/old.jpg');
        Storage::disk('public')->assertExists($item->foto);

        $this->delete(route('items.destroy', $item))->assertRedirect(route('items.index'));
        $this->assertDatabaseMissing('items', ['id' => $item->id]);
        Storage::disk('public')->assertMissing($item->foto);
    }

    public function test_guests_cannot_create_items_and_invalid_input_is_rejected(): void
    {
        $this->post(route('items.store'), [])->assertForbidden();

        $this->actingAs(User::factory()->create())
            ->from(route('items.create'))
            ->post(route('items.store'), [
                'nama_barang' => '',
                'kategori' => '',
                'jenis' => 'invalid',
                'deskripsi' => '',
            ])
            ->assertRedirect(route('items.create'))
            ->assertSessionHasErrors(['nama_barang', 'kategori', 'jenis', 'deskripsi']);
    }

    private function fakeImage(string $name): UploadedFile
    {
        $image = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l3cAAAAASUVORK5CYII=', true);

        return UploadedFile::fake()->createWithContent($name, $image);
    }
}
