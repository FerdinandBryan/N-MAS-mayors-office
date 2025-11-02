<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        DB::table('services')->truncate(); // Clear existing services

        $services = [
            // ASSISTIVE DEVICES
            [
                'name' => 'Wheelchair',
                'icon' => 'fas fa-wheelchair',
                'description' => 'Request for wheelchair assistive device',
                'color' => 'from-blue-500 to-blue-600',
                'category' => 'assistive',
                'requirements' => json_encode([
                    'Valid ID (ex. Voters ID or Certification, National ID)',
                    'Barangay Indigency (Request for Wheelchair) - Nakapangalan ang naglalakad at pasyente',
                    'Reseta Updated (at least 3 months)',
                    'Medical Certificate (if available)'
                ])
            ],
            [
                'name' => 'Nebulizer',
                'icon' => 'fas fa-lungs',
                'description' => 'Request for nebulizer assistive device',
                'color' => 'from-cyan-500 to-cyan-600',
                'category' => 'assistive',
                'requirements' => json_encode([
                    'Valid ID (ex. Voters ID or Certification, National ID)',
                    'Barangay Indigency (Request for Nebulizer) - Nakapangalan ang naglalakad at pasyente',
                    'Reseta Updated (at least 3 months)',
                    'Medical Certificate (if available)'
                ])
            ],
            [
                'name' => 'Walker',
                'icon' => 'fas fa-walking',
                'description' => 'Request for walker assistive device',
                'color' => 'from-teal-500 to-teal-600',
                'category' => 'assistive',
                'requirements' => json_encode([
                    'Valid ID (ex. Voters ID or Certification, National ID)',
                    'Barangay Indigency (Request for Walker) - Nakapangalan ang naglalakad at pasyente',
                    'Reseta Updated (at least 3 months)',
                    'Medical Certificate (if available)'
                ])
            ],
            [
                'name' => 'BP Monitor (Sphygmomanometer)',
                'icon' => 'fas fa-heartbeat',
                'description' => 'Request for blood pressure monitor',
                'color' => 'from-red-500 to-red-600',
                'category' => 'assistive',
                'requirements' => json_encode([
                    'Valid ID (ex. Voters ID or Certification, National ID)',
                    'Barangay Indigency (Request for BP Monitor/Sphygmomanometer) - Nakapangalan ang naglalakad at pasyente',
                    'Reseta Updated (at least 3 months)',
                    'Medical Certificate (if available)'
                ])
            ],
            [
                'name' => 'Cane',
                'icon' => 'fas fa-blind',
                'description' => 'Request for walking cane',
                'color' => 'from-amber-500 to-amber-600',
                'category' => 'assistive',
                'requirements' => json_encode([
                    'Valid ID (ex. Voters ID or Certification, National ID)',
                    'Barangay Indigency (Request for Cane) - Nakapangalan ang naglalakad at pasyente',
                    'Reseta Updated (at least 3 months)',
                    'Medical Certificate (if available)'
                ])
            ],
            [
                'name' => 'Crutches',
                'icon' => 'fas fa-user-injured',
                'description' => 'Request for crutches',
                'color' => 'from-orange-500 to-orange-600',
                'category' => 'assistive',
                'requirements' => json_encode([
                    'Valid ID (ex. Voters ID or Certification, National ID)',
                    'Barangay Indigency (Request for Crutches) - Nakapangalan ang naglalakad at pasyente',
                    'Reseta Updated (at least 3 months)',
                    'Medical Certificate (if available)'
                ])
            ],
            // FINANCIAL ASSISTANCE
            [
                'name' => 'Medical Assistance',
                'icon' => 'fas fa-hand-holding-medical',
                'description' => 'Financial assistance for medical needs',
                'color' => 'from-green-500 to-green-600',
                'category' => 'financial',
                'requirements' => json_encode([
                    'Valid ID (ex. Voters ID or Certification, National ID)',
                    'Barangay Indigency (for Financial Assistance purposes)',
                    'Reseta (at least 3 months latest)',
                    'Medical Certificate'
                ])
            ],
            [
                'name' => 'Burial Assistance',
                'icon' => 'fas fa-cross',
                'description' => 'Financial assistance for burial expenses',
                'color' => 'from-gray-600 to-gray-700',
                'category' => 'financial',
                'requirements' => json_encode([
                    'Valid ID (ex. Voters ID or Certification, National ID)',
                    'Barangay Indigency (for Burial Assistance purposes)',
                    'Death Certificate',
                    'Funeral Contract',
                    'Funeral Receipt if available'
                ])
            ],
            // PERMITS & LICENSES
            [
                'name' => 'Wedding Permit',
                'icon' => 'fas fa-heart',
                'description' => 'Apply for marriage license and wedding permit',
                'color' => 'from-pink-500 to-rose-600',
                'category' => 'permits',
                'requirements' => json_encode([
                    'Birth Certificate (PSA Copy) - Both parties',
                    'Valid Government ID - Both parties',
                    'CENOMAR (Certificate of No Marriage) - Both parties',
                    'Barangay Clearance - Both parties',
                    'Marriage License Application Form (duly accomplished)',
                    'Pre-Marriage Counseling Certificate (PMCC)',
                    'Parental Consent (if any party is below 25 years old)',
                    'Death Certificate of previous spouse (if widow/widower)',
                    'Passport-sized photos (2x2) - 4 copies each'
                ])
            ]
        ];

        foreach ($services as $service) {
            DB::table('services')->insert(array_merge($service, [
                'created_at' => now(),
                'updated_at' => now()
            ]));
        }
    }
}