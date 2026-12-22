<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PmbReferenceDataSeeder extends Seeder
{
    public function run(): void
    {
        $timestamp = now();

        DB::table('agamas')->upsert([
            ['id_agama' => '1', 'nama_agama' => 'Islam', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_agama' => '2', 'nama_agama' => 'Kristen', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_agama' => '3', 'nama_agama' => 'Katolik', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_agama' => '4', 'nama_agama' => 'Hindu', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_agama' => '5', 'nama_agama' => 'Budha', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_agama' => '6', 'nama_agama' => 'Khonghucu', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_agama' => '7', 'nama_agama' => 'Penghayat Kepercayaan Terhadap Tuhan YME', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_agama' => '99', 'nama_agama' => 'Lainnya', 'created_at' => $timestamp, 'updated_at' => $timestamp],
        ], ['id_agama'], ['nama_agama', 'updated_at']);

        DB::table('alat_transportasis')->upsert([
            ['id_alat_transportasi' => '1', 'nama_alat_transportasi' => 'Jalan kaki', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_alat_transportasi' => '3', 'nama_alat_transportasi' => 'Angkutan umum/bus/pete-pete', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_alat_transportasi' => '4', 'nama_alat_transportasi' => 'Mobil/bus antar jemput', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_alat_transportasi' => '5', 'nama_alat_transportasi' => 'Kereta api', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_alat_transportasi' => '6', 'nama_alat_transportasi' => 'Ojek', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_alat_transportasi' => '7', 'nama_alat_transportasi' => 'Andong/bendi/sado/dokar/delman/becak', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_alat_transportasi' => '8', 'nama_alat_transportasi' => 'Perahu penyeberangan/rakit/getek', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_alat_transportasi' => '11', 'nama_alat_transportasi' => 'Kuda', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_alat_transportasi' => '12', 'nama_alat_transportasi' => 'Sepeda', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_alat_transportasi' => '13', 'nama_alat_transportasi' => 'Sepeda motor', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_alat_transportasi' => '14', 'nama_alat_transportasi' => 'Mobil pribadi', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_alat_transportasi' => '99', 'nama_alat_transportasi' => 'Lainnya', 'created_at' => $timestamp, 'updated_at' => $timestamp],
        ], ['id_alat_transportasi'], ['nama_alat_transportasi', 'updated_at']);

        DB::table('penghasilans')->upsert([
            ['id_penghasilan' => '0', 'nama_penghasilan' => 'Tidak disebutkan', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_penghasilan' => '11', 'nama_penghasilan' => 'Kurang dari Rp. 500,000', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_penghasilan' => '12', 'nama_penghasilan' => 'Rp. 500,000 - Rp. 999,999', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_penghasilan' => '13', 'nama_penghasilan' => 'Rp. 1,000,000 - Rp. 1,999,999', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_penghasilan' => '14', 'nama_penghasilan' => 'Rp. 2,000,000 - Rp. 4,999,999', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_penghasilan' => '15', 'nama_penghasilan' => 'Rp. 5,000,000 - Rp. 20,000,000', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_penghasilan' => '16', 'nama_penghasilan' => 'Lebih dari Rp. 20,000,000', 'created_at' => $timestamp, 'updated_at' => $timestamp],
        ], ['id_penghasilan'], ['nama_penghasilan', 'updated_at']);

        $wilayahPath = database_path('seeders/data/wilayahs.json');
        $wilayahRows = json_decode(file_get_contents($wilayahPath), true, 512, JSON_THROW_ON_ERROR);

        foreach (array_chunk($wilayahRows, 500) as $chunk) {
            $rows = array_map(fn (array $row) => $row + [
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ], $chunk);

            DB::table('wilayahs')->upsert(
                $rows,
                ['id_wilayah'],
                ['nama_wilayah', 'id_level_wilayah', 'id_negara', 'id_induk_wilayah', 'updated_at']
            );
        }

        $this->seedExtraReferences();
    }

    public function seedExtraReferences(): void
    {
        $timestamp = now();

        DB::table('jenjang_pendidikans')->upsert([
            ['id_jenjang_didik' => '0', 'nama_jenjang_didik' => 'Tidak sekolah', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '1', 'nama_jenjang_didik' => 'PAUD', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '2', 'nama_jenjang_didik' => 'TK / sederajat', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '3', 'nama_jenjang_didik' => 'Putus SD', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '4', 'nama_jenjang_didik' => 'SD / sederajat', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '5', 'nama_jenjang_didik' => 'SMP / sederajat', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '6', 'nama_jenjang_didik' => 'SMA / sederajat', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '7', 'nama_jenjang_didik' => 'Paket A', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '8', 'nama_jenjang_didik' => 'Paket B', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '9', 'nama_jenjang_didik' => 'Paket C', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '20', 'nama_jenjang_didik' => 'D1', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '21', 'nama_jenjang_didik' => 'D2', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '22', 'nama_jenjang_didik' => 'D3', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '23', 'nama_jenjang_didik' => 'D4', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '30', 'nama_jenjang_didik' => 'S1', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '31', 'nama_jenjang_didik' => 'Profesi', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '32', 'nama_jenjang_didik' => 'Sp-1', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '35', 'nama_jenjang_didik' => 'S2', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '36', 'nama_jenjang_didik' => 'S2 Terapan', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '37', 'nama_jenjang_didik' => 'Sp-2', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '40', 'nama_jenjang_didik' => 'S3', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '41', 'nama_jenjang_didik' => 'S3 Terapan', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '90', 'nama_jenjang_didik' => 'Non formal', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '91', 'nama_jenjang_didik' => 'Informal', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_jenjang_didik' => '99', 'nama_jenjang_didik' => 'Lainnya', 'created_at' => $timestamp, 'updated_at' => $timestamp],
        ], ['id_jenjang_didik'], ['nama_jenjang_didik', 'updated_at']);

        DB::table('pekerjaans')->upsert([
            ['id_pekerjaan' => '1', 'nama_pekerjaan' => 'Tidak bekerja', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '2', 'nama_pekerjaan' => 'Nelayan', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '3', 'nama_pekerjaan' => 'Petani', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '4', 'nama_pekerjaan' => 'Peternak', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '5', 'nama_pekerjaan' => 'PNS/TNI/Polri', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '6', 'nama_pekerjaan' => 'Karyawan Swasta', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '7', 'nama_pekerjaan' => 'Pedagang Kecil', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '8', 'nama_pekerjaan' => 'Pedagang Besar', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '9', 'nama_pekerjaan' => 'Wiraswasta', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '10', 'nama_pekerjaan' => 'Wirausaha', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '11', 'nama_pekerjaan' => 'Buruh', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '12', 'nama_pekerjaan' => 'Pensiunan', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '13', 'nama_pekerjaan' => 'Peneliti', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '14', 'nama_pekerjaan' => 'Tim Ahli / Konsultan', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '15', 'nama_pekerjaan' => 'Magang', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '16', 'nama_pekerjaan' => 'Tenaga Pengajar / Instruktur / Fasiltator', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '17', 'nama_pekerjaan' => 'Pimpinan / Manajerial', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '98', 'nama_pekerjaan' => 'Sudah Meninggal', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['id_pekerjaan' => '99', 'nama_pekerjaan' => 'Lainnya', 'created_at' => $timestamp, 'updated_at' => $timestamp],
        ], ['id_pekerjaan'], ['nama_pekerjaan', 'updated_at']);

        $negaraPath = database_path('seeders/data/negaras.json');
        $negaraRows = json_decode(file_get_contents($negaraPath), true, 512, JSON_THROW_ON_ERROR);

        foreach (array_chunk($negaraRows, 100) as $chunk) {
            $rows = array_map(fn (array $row) => $row + [
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ], $chunk);

            DB::table('negaras')->upsert(
                $rows,
                ['id_negara'],
                ['nama_negara', 'updated_at']
            );
        }
    }
}
