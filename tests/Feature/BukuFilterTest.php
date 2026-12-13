<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Kategori;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_kategori_tidak_valid_ditolak(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        $response = $this->post('/buku', [
            'kode' => 'BK999',
            'judul' => 'Pengujian Kategori Tidak Valid',
            'kategori_id' => 999,
        ]);

        $response->assertSessionHasErrors('kategori_id');

        $this->assertDatabaseMissing('bukus', [
            'kode' => 'BK999',
        ]);
    }
}
