<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Master Layanan ISP
        $services = [
            ['name' => 'General Pest Control', 'category' => 'Pest Control', 'unit' => 'm²', 'rate' => 15000, 'min_qty' => 50, 'badge' => 'Terlaris', 'has_warranty' => true, 'rating' => 4.9, 'projects_count' => 240, 'icon' => 'fa-bug', 'gradient' => 'from-sky-500 to-blue-600'],
            ['name' => 'Termite Control (Anti Rayap)', 'category' => 'Termite Control', 'unit' => 'm²', 'rate' => 35000, 'min_qty' => 50, 'badge' => 'Garansi 3 Thn', 'has_warranty' => true, 'rating' => 5.0, 'projects_count' => 185, 'icon' => 'fa-shield-halved', 'gradient' => 'from-amber-500 to-orange-500'],
            ['name' => 'Rodent Control (Hama Tikus)', 'category' => 'Pest Control', 'unit' => 'm²', 'rate' => 12000, 'min_qty' => 60, 'badge' => 'B2B / Gudang', 'has_warranty' => false, 'rating' => 4.8, 'projects_count' => 132, 'icon' => 'fa-crosshairs', 'gradient' => 'from-rose-500 to-red-600'],
            ['name' => 'Deep Cleaning & General Cleaning', 'category' => 'Cleaning Service', 'unit' => 'm²', 'rate' => 18000, 'min_qty' => 50, 'badge' => 'Facility Service', 'has_warranty' => true, 'rating' => 4.9, 'projects_count' => 198, 'icon' => 'fa-broom', 'gradient' => 'from-emerald-500 to-teal-600'],
            ['name' => 'Cold Fogging & Disinfektan', 'category' => 'Cleaning Service', 'unit' => 'm²', 'rate' => 10000, 'min_qty' => 50, 'badge' => 'Sterilisasi', 'has_warranty' => false, 'rating' => 4.8, 'projects_count' => 164, 'icon' => 'fa-spray-can-sparkles', 'gradient' => 'from-cyan-500 to-sky-500'],
            ['name' => 'Fumigasi Gudang & Arsip', 'category' => 'Pest Control', 'unit' => 'm²', 'rate' => 45000, 'min_qty' => 100, 'badge' => 'Bersertifikat', 'has_warranty' => true, 'rating' => 4.9, 'projects_count' => 76, 'icon' => 'fa-warehouse', 'gradient' => 'from-indigo-500 to-blue-700'],
            ['name' => 'Security & Parking Management', 'category' => 'Facility & Manpower', 'unit' => 'Personil', 'rate' => 4850000, 'min_qty' => 2, 'badge' => 'Outsourcing', 'has_warranty' => true, 'rating' => 4.9, 'projects_count' => 54, 'icon' => 'fa-user-shield', 'gradient' => 'from-slate-700 to-slate-900'],
            ['name' => 'Labour Supply & Daily Helper', 'category' => 'Facility & Manpower', 'unit' => 'Personil', 'rate' => 4200000, 'min_qty' => 2, 'badge' => 'Manpower', 'has_warranty' => false, 'rating' => 4.7, 'projects_count' => 89, 'icon' => 'fa-people-carry-box', 'gradient' => 'from-teal-600 to-emerald-700'],
        ];

        foreach ($services as $s) {
            DB::table('services')->insert(array_merge($s, [
                'slug' => Str::slug($s['name']),
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // 2. Voucher Default
        DB::table('vouchers')->insert([
            'code' => 'ISP10',
            'type' => 'percent',
            'value' => 10,
            'quota' => 500,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Tim Teknisi
        DB::table('technician_teams')->insert([
            ['name' => 'Tim Alpha', 'leader_name' => 'Budi Santoso', 'vehicle_plate' => 'B 9120 TGR', 'specialty' => 'Anti Rayap & Fumigasi', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tim Bravo', 'leader_name' => 'Rian Hidayat', 'vehicle_plate' => 'B 9441 TGR', 'specialty' => 'General Pest & Fogging', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tim Charlie', 'leader_name' => 'Dedi Kurniawan', 'vehicle_plate' => 'B 9802 TGR', 'specialty' => 'Deep Cleaning & Facility', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 4. Stok Chemical Awal
        DB::table('inventories')->insert([
            ['code' => 'CHM-01', 'name' => 'Termitisida Premise 200SL (1L)', 'category' => 'Chemical Rayap', 'stock' => 4, 'min_stock' => 10, 'unit' => 'Botol', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'CHM-02', 'name' => 'Insektisida Cypermethrin ULV (5L)', 'category' => 'Chemical Pest', 'stock' => 18, 'min_stock' => 8, 'unit' => 'Jerigen', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'CHM-03', 'name' => 'Rodentisida Blok Racun Tikus', 'category' => 'Chemical Rodent', 'stock' => 3, 'min_stock' => 10, 'unit' => 'Kg', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'CHM-04', 'name' => 'Disinfektan Food-Grade (20L)', 'category' => 'Cleaning', 'stock' => 14, 'min_stock' => 5, 'unit' => 'Jerigen', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
