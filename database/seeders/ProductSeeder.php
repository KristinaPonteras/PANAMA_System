<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [

            [
                'name' => 'Paracetamol 500mg',
                'description' => 'Pain reliever and fever reducer',
                'price' => 8,
            ],

            [
                'name' => 'Biogesic 500mg',
                'description' => 'For fever and mild pain',
                'price' => 10,
            ],

            [
                'name' => 'Ibuprofen 200mg',
                'description' => 'Anti-inflammatory medicine',
                'price' => 12,
            ],

            [
                'name' => 'Amoxicillin 500mg',
                'description' => 'Antibiotic for bacterial infections',
                'price' => 25,
            ],

            [
                'name' => 'Cetirizine 10mg',
                'description' => 'Allergy relief tablet',
                'price' => 15,
            ],

            [
                'name' => 'Neozep Forte',
                'description' => 'Cold and flu relief medicine',
                'price' => 9,
            ],

            [
                'name' => 'Diatabs',
                'description' => 'Anti-diarrheal medicine',
                'price' => 7,
            ],

            [
                'name' => 'Kremil-S',
                'description' => 'Antacid chewable tablet',
                'price' => 6,
            ],

            [
                'name' => 'Solmux Syrup',
                'description' => 'Cough with phlegm medicine',
                'price' => 120,
            ],

            [
                'name' => 'Tuseran Forte',
                'description' => 'For cough and colds',
                'price' => 11,
            ],

            [
                'name' => 'Vitamin C 500mg',
                'description' => 'Immune system booster',
                'price' => 14,
            ],

            [
                'name' => 'Enervon',
                'description' => 'Multivitamins supplement',
                'price' => 12,
            ],

            [
                'name' => 'Fern-C',
                'description' => 'Sodium ascorbate vitamin C',
                'price' => 16,
            ],

            [
                'name' => 'Bioflu',
                'description' => 'Flu and fever relief',
                'price' => 13,
            ],

            [
                'name' => 'Mefenamic Acid 500mg',
                'description' => 'Pain reliever medicine',
                'price' => 18,
            ],

            [
                'name' => 'Alaxan FR',
                'description' => 'Muscle pain relief tablet',
                'price' => 17,
            ],

            [
                'name' => 'Bactidol',
                'description' => 'Mouthwash antiseptic',
                'price' => 95,
            ],

            [
                'name' => 'Betadine Solution',
                'description' => 'Antiseptic wound cleaner',
                'price' => 85,
            ],

            [
                'name' => 'Hydrogen Peroxide',
                'description' => 'Wound disinfectant',
                'price' => 35,
            ],

            [
                'name' => 'Ethyl Alcohol 70%',
                'description' => 'Disinfectant alcohol',
                'price' => 75,
            ],

            [
                'name' => 'Hand Sanitizer',
                'description' => 'Kills germs instantly',
                'price' => 45,
            ],

            [
                'name' => 'Face Mask',
                'description' => 'Disposable medical mask',
                'price' => 5,
            ],

            [
                'name' => 'Digital Thermometer',
                'description' => 'Body temperature reader',
                'price' => 250,
            ],

            [
                'name' => 'Pregnancy Test Kit',
                'description' => 'Rapid pregnancy detection',
                'price' => 120,
            ],

            [
                'name' => 'Loperamide',
                'description' => 'Relief for diarrhea',
                'price' => 9,
            ],

            [
                'name' => 'Omeprazole 20mg',
                'description' => 'Acid reflux medicine',
                'price' => 20,
            ],

            [
                'name' => 'Losartan 50mg',
                'description' => 'Maintenance for hypertension',
                'price' => 22,
            ],

            [
                'name' => 'Amlodipine 5mg',
                'description' => 'Blood pressure medicine',
                'price' => 19,
            ],

            [
                'name' => 'Metformin 500mg',
                'description' => 'Diabetes maintenance medicine',
                'price' => 18,
            ],

            [
                'name' => 'Insulin Syringe',
                'description' => 'Disposable insulin syringe',
                'price' => 15,
            ],

            [
                'name' => 'Salbutamol Inhaler',
                'description' => 'Asthma inhaler',
                'price' => 350,
            ],

            [
                'name' => 'Lagundi Syrup',
                'description' => 'Herbal cough medicine',
                'price' => 110,
            ],

            [
                'name' => 'Ascof Forte',
                'description' => 'Cough medicine tablet',
                'price' => 10,
            ],

            [
                'name' => 'Fish Oil',
                'description' => 'Heart health supplement',
                'price' => 300,
            ],

            [
                'name' => 'Calcium Capsules',
                'description' => 'Bone strengthening supplement',
                'price' => 220,
            ],

            [
                'name' => 'Zinc Supplement',
                'description' => 'Immune support mineral',
                'price' => 180,
            ],

            [
                'name' => 'Band Aid',
                'description' => 'Adhesive wound bandage',
                'price' => 3,
            ],

            [
                'name' => 'Cotton Balls',
                'description' => 'Sterile cotton for cleaning',
                'price' => 25,
            ],

            [
                'name' => 'Medical Gloves',
                'description' => 'Disposable examination gloves',
                'price' => 150,
            ],

            [
                'name' => 'Nebulizer Kit',
                'description' => 'Breathing treatment device',
                'price' => 1200,
            ],

            [
                'name' => 'Eye Drops',
                'description' => 'Relief for dry eyes',
                'price' => 90,
            ],

            [
                'name' => 'Nasal Spray',
                'description' => 'Relief for clogged nose',
                'price' => 140,
            ],

            [
                'name' => 'Rexidol Forte',
                'description' => 'Headache and body pain relief',
                'price' => 9,
            ],

            [
                'name' => 'Tempra Syrup',
                'description' => 'Children fever medicine',
                'price' => 130,
            ],

            [
                'name' => 'Ceelin Syrup',
                'description' => 'Vitamin C for kids',
                'price' => 145,
            ],

            [
                'name' => 'Povidone Iodine',
                'description' => 'Antiseptic solution',
                'price' => 80,
            ],

            [
                'name' => 'Mouth Gargle',
                'description' => 'Oral antiseptic rinse',
                'price' => 105,
            ],

            [
                'name' => 'Hot Compress Bag',
                'description' => 'Pain relief compress',
                'price' => 180,
            ],

            [
                'name' => 'Cold Compress Gel',
                'description' => 'Cold therapy gel pack',
                'price' => 160,
            ],

            [
                'name' => 'Wheelchair',
                'description' => 'Portable mobility wheelchair',
                'price' => 4500,
            ],

            [
                'name' => 'Blood Pressure Monitor',
                'description' => 'Digital BP monitoring device',
                'price' => 1500,
            ],
        ];

        $images = array_fill(
            0,
            50,
            'https://via.placeholder.com/300x300.png?text=Pharmacy+Product'
        );

        foreach ($products as $index => $p) {

            Product::create([
                'name' => $p['name'],
                'description' => $p['description'],
                'price' => $p['price'],
                'stock' => rand(20, 100),
                'image' => $images[$index]
            ]);
        }
    }
}

