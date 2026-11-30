<?php

namespace Tests\Feature;

use App\Models\DetailKunjungan;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KunjunganStokTest extends TestCase
{
    use RefreshDatabase;

    private function createSiswa(): Siswa
    {
        return Siswa::create([
            'nisn' => '1234567890',
            'nama' => 'Budi Santoso',
            'kelas' => 'XI',
            'jurusan' => 'IPA',
            'jenis_kelamin' => 'laki-laki',
            'password' => bcrypt('password'),
        ]);
    }

    private function createObat(string $nama = 'Paracetamol', int $stok = 20): Obat
    {
        return Obat::create([
            'nama_obat' => $nama,
            'kategori' => 'Analgesik',
            'jumlah_stok' => $stok,
            'satuan' => 'Tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);
    }

    public function test_store_kunjungan_reduces_obat_stock_and_defines_relationships(): void
    {
        $siswa = $this->createSiswa();
        $obatA = $this->createObat('Paracetamol', 20);
        $obatB = $this->createObat('Antasida', 10);

        $response = $this->withSession(['login' => true, 'role' => 'admin'])
            ->post(route('admin.kunjungan.store'), [
                'siswa_id' => $siswa->id,
                'tanggal_keluhan' => '2026-11-30 10:00:00',
                'keluhan' => 'Demam dan maag',
                'obat_id' => [$obatA->id, $obatA->id, $obatB->id],
                'jumlah_obat' => [2, 3, 4],
            ]);

        $response->assertRedirect(route('admin.kunjungan.index'));

        $this->assertEquals(15, $obatA->fresh()->jumlah_stok);
        $this->assertEquals(6, $obatB->fresh()->jumlah_stok);

        $kunjungan = Kunjungan::firstOrFail();
        $this->assertCount(2, $kunjungan->detailKunjungans);
        $this->assertCount(2, $kunjungan->obats);
        $this->assertCount(1, $obatA->fresh()->detailKunjungans);
        $this->assertCount(1, $obatA->fresh()->kunjungans);
        $this->assertEquals(5, $obatA->kunjungans()->first()->pivot->jumlah_obat);
    }

    public function test_store_kunjungan_fails_when_stock_is_insufficient(): void
    {
        $siswa = $this->createSiswa();
        $obat = $this->createObat('Paracetamol', 3);

        $response = $this->withSession(['login' => true, 'role' => 'admin'])
            ->post(route('admin.kunjungan.store'), [
                'siswa_id' => $siswa->id,
                'tanggal_keluhan' => '2026-11-30 10:00:00',
                'keluhan' => 'Demam',
                'obat_id' => [$obat->id],
                'jumlah_obat' => [5],
            ]);

        $response->assertSessionHasErrors('obat_id');
        $this->assertEquals(3, $obat->fresh()->jumlah_stok);
        $this->assertDatabaseCount('kunjungans', 0);
        $this->assertDatabaseCount('detail_kunjungans', 0);
    }

    public function test_update_kunjungan_restores_stock_when_quantity_is_reduced_or_removed(): void
    {
        $siswa = $this->createSiswa();
        $obatA = $this->createObat('Paracetamol', 20);
        $obatB = $this->createObat('Antasida', 10);

        $this->withSession(['login' => true, 'role' => 'admin'])
            ->post(route('admin.kunjungan.store'), [
                'siswa_id' => $siswa->id,
                'tanggal_keluhan' => '2026-11-30 10:00:00',
                'keluhan' => 'Demam',
                'obat_id' => [$obatA->id, $obatB->id],
                'jumlah_obat' => [6, 4],
            ]);

        $this->assertEquals(14, $obatA->fresh()->jumlah_stok);
        $this->assertEquals(6, $obatB->fresh()->jumlah_stok);

        $kunjungan = Kunjungan::firstOrFail();

        // Reduce Paracetamol from 6 to 2 (restores 4 -> 18) and remove Antasida (restores 4 -> 10)
        $response = $this->withSession(['login' => true, 'role' => 'admin'])
            ->put(route('admin.kunjungan.update', $kunjungan), [
                'siswa_id' => $siswa->id,
                'tanggal_keluhan' => '2026-11-30 10:00:00',
                'keluhan' => 'Demam membaik',
                'obat_id' => [$obatA->id],
                'jumlah_obat' => [2],
            ]);

        $response->assertRedirect(route('admin.kunjungan.index'));
        $this->assertEquals(18, $obatA->fresh()->jumlah_stok);
        $this->assertEquals(10, $obatB->fresh()->jumlah_stok);
        $this->assertEquals(2, $kunjungan->detailKunjungans()->first()->jumlah_obat);
    }

    public function test_update_kunjungan_rolls_back_when_new_quantity_exceeds_available_stock(): void
    {
        $siswa = $this->createSiswa();
        $obat = $this->createObat('Paracetamol', 10);

        $this->withSession(['login' => true, 'role' => 'admin'])
            ->post(route('admin.kunjungan.store'), [
                'siswa_id' => $siswa->id,
                'tanggal_keluhan' => '2026-11-30 10:00:00',
                'keluhan' => 'Demam',
                'obat_id' => [$obat->id],
                'jumlah_obat' => [4],
            ]);

        $this->assertEquals(6, $obat->fresh()->jumlah_stok);
        $kunjungan = Kunjungan::firstOrFail();

        // Available including restored is 6 + 4 = 10, requesting 12 should fail & rollback
        $response = $this->withSession(['login' => true, 'role' => 'admin'])
            ->put(route('admin.kunjungan.update', $kunjungan), [
                'siswa_id' => $siswa->id,
                'tanggal_keluhan' => '2026-11-30 10:00:00',
                'keluhan' => 'Demam',
                'obat_id' => [$obat->id],
                'jumlah_obat' => [12],
            ]);

        $response->assertSessionHasErrors('obat_id');
        $this->assertEquals(6, $obat->fresh()->jumlah_stok);
        $this->assertEquals(4, DetailKunjungan::where('kunjungan_id', $kunjungan->id)->value('jumlah_obat'));
    }

    public function test_destroy_kunjungan_restores_obat_stock(): void
    {
        $siswa = $this->createSiswa();
        $obat = $this->createObat('Paracetamol', 15);

        $this->withSession(['login' => true, 'role' => 'admin'])
            ->post(route('admin.kunjungan.store'), [
                'siswa_id' => $siswa->id,
                'tanggal_keluhan' => '2026-11-30 10:00:00',
                'keluhan' => 'Demam',
                'obat_id' => [$obat->id],
                'jumlah_obat' => [5],
            ]);

        $this->assertEquals(10, $obat->fresh()->jumlah_stok);
        $kunjungan = Kunjungan::firstOrFail();

        $response = $this->withSession(['login' => true, 'role' => 'admin'])
            ->delete(route('admin.kunjungan.destroy', $kunjungan));

        $response->assertRedirect(route('admin.kunjungan.index'));
        $this->assertEquals(15, $obat->fresh()->jumlah_stok);
        $this->assertDatabaseCount('kunjungans', 0);
    }
}
