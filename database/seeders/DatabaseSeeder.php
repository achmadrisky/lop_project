<?php

namespace Database\Seeders;

use App\Models\Bud;
use App\Models\Segmen;
use App\Models\StrategiGtm;
use App\Models\Treg;
use App\Models\User;
use App\Models\Witel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── TREG ─────────────────────────────────────────────────────────────
        $reg7 = Treg::firstOrCreate(
            ['kode' => 'REG-7'],
            ['nama' => 'Regional 7 KTI']
        );
        $reg5 = Treg::firstOrCreate(
            ['kode' => 'REG-5'],
            ['nama' => 'Regional 5 Jawa Timur']
        );

        // ── WITEL ─────────────────────────────────────────────────────────────
        Witel::firstOrCreate(['kode' => 'SULBAGTENG'], ['treg_id' => $reg7->id, 'nama' => 'Sulawesi Bagian Tengah']);
        Witel::firstOrCreate(['kode' => 'SULSEL'],     ['treg_id' => $reg7->id, 'nama' => 'Sulawesi Selatan']);
        Witel::firstOrCreate(['kode' => 'SULTENGG'],   ['treg_id' => $reg7->id, 'nama' => 'Sulawesi Tenggara']);
        Witel::firstOrCreate(['kode' => 'MANADO'],     ['treg_id' => $reg7->id, 'nama' => 'Manado']);

        // ── BUD ───────────────────────────────────────────────────────────────
        Bud::firstOrCreate(['kode' => 'DSS'], ['nama' => 'Data & Satellite Solution']);
        Bud::firstOrCreate(['kode' => 'ENT'], ['nama' => 'Enterprise']);
        Bud::firstOrCreate(['kode' => 'GOV'], ['nama' => 'Government']);

        // ── SEGMEN ────────────────────────────────────────────────────────────
        Segmen::firstOrCreate(['kode' => 'FRBS'], ['nama' => 'Financial, Retail, Banking & Services']);
        Segmen::firstOrCreate(['kode' => 'MFGR'], ['nama' => 'Manufacturing']);
        Segmen::firstOrCreate(['kode' => 'GOVT'], ['nama' => 'Government']);
        Segmen::firstOrCreate(['kode' => 'HLTH'], ['nama' => 'Health & Education']);
        Segmen::firstOrCreate(['kode' => 'TELC'], ['nama' => 'Telecom & Media']);

        // ── STRATEGI GTM ──────────────────────────────────────────────────────
        StrategiGtm::firstOrCreate(['nama' => 'OWN CHANNEL']);
        StrategiGtm::firstOrCreate(['nama' => 'PARTNERSHIP']);
        StrategiGtm::firstOrCreate(['nama' => 'INDIRECT']);
        StrategiGtm::firstOrCreate(['nama' => 'DIRECT']);

        // ── USERS ─────────────────────────────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@telkom.id'],
            [
                'nik'       => '199001001',
                'name'      => 'Administrator',
                'password'  => Hash::make('Admin@12345'),
                'role'      => 'admin',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'minerva@telkom.id'],
            [
                'nik'       => '200504',
                'name'      => 'minerva',
                'password'  => Hash::make('Am@12345'),
                'role'      => 'am',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'am2@telkom.id'],
            [
                'nik'       => '200505',
                'name'      => 'Account Manager 2',
                'password'  => Hash::make('Am@12345'),
                'role'      => 'am',
                'is_active' => true,
            ]
        );
    }
}