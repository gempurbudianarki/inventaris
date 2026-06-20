<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;
use App\Models\PerishableItem;
use App\Models\DurableItem;
use App\Models\StockTransaction;
use App\Models\User;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::create([
            'name' => 'Admin Gudang',
            'email' => 'admin@inventory.local',
            'password' => bcrypt('password'),
        ]);

        $suppliers = [
            [
                'name' => 'PT Sumber Pangan Nusantara',
                'contact_person' => 'Budi Santoso',
                'email' => 'budi@sumberpangan.co.id',
                'phone' => '021-5551234',
                'address' => 'Jl. Industri Raya No. 45, Kawasan Industri Pulogadung, Jakarta Timur',
            ],
            [
                'name' => 'CV Toserba Elektronik',
                'contact_person' => 'Ani Wijaya',
                'email' => 'ani@toserba-elektronik.com',
                'phone' => '022-7778889',
                'address' => 'Jl. Merdeka No. 120, Bandung, Jawa Barat',
            ],
            [
                'name' => 'UD Bahan Bangunan Jaya',
                'contact_person' => 'Hendra Gunawan',
                'email' => 'hendra@bahanbangunanjaya.com',
                'phone' => '031-4445566',
                'address' => 'Jl. Raya Kenjeran No. 88, Surabaya, Jawa Timur',
            ],
            [
                'name' => 'PT Healthy Farm Indonesia',
                'contact_person' => 'Dewi Lestari',
                'email' => 'dewi@healthyfarm.id',
                'phone' => '021-3334455',
                'address' => 'Jl. Kebun Raya No. 12, Bogor, Jawa Barat',
            ],
            [
                'name' => 'CV Alat Kantor Mandiri',
                'contact_person' => 'Rudi Hartono',
                'email' => 'rudi@alatkantor.co.id',
                'phone' => '021-6667788',
                'address' => 'Jl. Mangga Dua Raya No. 50, Jakarta Pusat',
            ],
        ];

        foreach ($suppliers as $data) {
            Supplier::create($data);
        }

        $s1 = Supplier::where('email', 'budi@sumberpangan.co.id')->first();
        $s2 = Supplier::where('email', 'ani@toserba-elektronik.com')->first();
        $s3 = Supplier::where('email', 'hendra@bahanbangunanjaya.com')->first();
        $s4 = Supplier::where('email', 'dewi@healthyfarm.id')->first();
        $s5 = Supplier::where('email', 'rudi@alatkantor.co.id')->first();

        $perishableItems = [
            [
                'sku' => 'PRS000001', 'name' => 'Susu UHT Full Cream 1L', 'type' => 'perishable',
                'quantity' => 5, 'min_stock_threshold' => 20, 'unit' => 'karton',
                'unit_price' => 185000, 'supplier_id' => $s1->id,
                'expiry_date' => now()->addDays(3), 'description' => 'Susu UHT kemasan 1 liter, isi 12 pcs/karton',
            ],
            [
                'sku' => 'PRS000002', 'name' => 'Daging Sapi Segar', 'type' => 'perishable',
                'quantity' => 30, 'min_stock_threshold' => 15, 'unit' => 'kg',
                'unit_price' => 120000, 'supplier_id' => $s4->id,
                'expiry_date' => now()->addDays(2), 'description' => 'Daging sapi segar potong, kemasan vakum',
            ],
            [
                'sku' => 'PRS000003', 'name' => 'Sayur Bayam Organik', 'type' => 'perishable',
                'quantity' => 8, 'min_stock_threshold' => 10, 'unit' => 'ikat',
                'unit_price' => 5000, 'supplier_id' => $s4->id,
                'expiry_date' => now()->addDays(1), 'description' => 'Bayam organik segar dari petani lokal',
            ],
            [
                'sku' => 'PRS000004', 'name' => 'Keju Cheddar Premium', 'type' => 'perishable',
                'quantity' => 0, 'min_stock_threshold' => 8, 'unit' => 'kg',
                'unit_price' => 95000, 'supplier_id' => $s1->id,
                'expiry_date' => now()->subDays(5), 'description' => 'Keju cheddar impor, expired',
            ],
            [
                'sku' => 'PRS000005', 'name' => 'Yogurt Strawberry 200ml', 'type' => 'perishable',
                'quantity' => 45, 'min_stock_threshold' => 25, 'unit' => 'cup',
                'unit_price' => 8500, 'supplier_id' => $s1->id,
                'expiry_date' => now()->addDays(14), 'description' => 'Yogurt rasa strawberry kemasan 200ml',
            ],
            [
                'sku' => 'PRS000006', 'name' => 'Roti Tawar Gandum', 'type' => 'perishable',
                'quantity' => 2, 'min_stock_threshold' => 20, 'unit' => 'loaf',
                'unit_price' => 15000, 'supplier_id' => $s1->id,
                'expiry_date' => now()->addDays(6), 'description' => 'Roti tawar gandum utuh, kemasan plastik',
            ],
        ];

        $durableItems = [
            [
                'sku' => 'DRB000001', 'name' => 'Laptop ASUS Vivobook 15', 'type' => 'durable',
                'quantity' => 12, 'min_stock_threshold' => 5, 'unit' => 'unit',
                'unit_price' => 7500000, 'supplier_id' => $s2->id,
                'expiry_date' => null, 'description' => 'Intel i5 Gen 12, RAM 8GB, SSD 512GB',
            ],
            [
                'sku' => 'DRB000002', 'name' => 'Semen Tiga Roda 50kg', 'type' => 'durable',
                'quantity' => 200, 'min_stock_threshold' => 50, 'unit' => 'sak',
                'unit_price' => 72000, 'supplier_id' => $s3->id,
                'expiry_date' => null, 'description' => 'Semen Portland tipe 1, kemasan 50kg',
            ],
            [
                'sku' => 'DRB000003', 'name' => 'Kertas HVS A4 70gsm', 'type' => 'durable',
                'quantity' => 150, 'min_stock_threshold' => 30, 'unit' => 'rim',
                'unit_price' => 45000, 'supplier_id' => $s5->id,
                'expiry_date' => null, 'description' => 'Kertas HVS A4 70gsm, isi 500 lembar',
            ],
            [
                'sku' => 'DRB000004', 'name' => 'Monitor LG 24" IPS', 'type' => 'durable',
                'quantity' => 4, 'min_stock_threshold' => 10, 'unit' => 'unit',
                'unit_price' => 2200000, 'supplier_id' => $s2->id,
                'expiry_date' => null, 'description' => 'Monitor IPS 24 inch Full HD, HDMI + VGA',
            ],
            [
                'sku' => 'DRB000005', 'name' => 'Besi Beton 12mm', 'type' => 'durable',
                'quantity' => 500, 'min_stock_threshold' => 100, 'unit' => 'batang',
                'unit_price' => 65000, 'supplier_id' => $s3->id,
                'expiry_date' => null, 'description' => 'Besi beton polos diameter 12mm, panjang 12m',
            ],
            [
                'sku' => 'DRB000006', 'name' => 'Printer Canon Pixma', 'type' => 'durable',
                'quantity' => 7, 'min_stock_threshold' => 5, 'unit' => 'unit',
                'unit_price' => 850000, 'supplier_id' => $s5->id,
                'expiry_date' => null, 'description' => 'Printer inkjet all-in-one, print/scan/copy',
            ],
            [
                'sku' => 'DRB000007', 'name' => 'Baut Baja M10x50', 'type' => 'durable',
                'quantity' => 5000, 'min_stock_threshold' => 500, 'unit' => 'pcs',
                'unit_price' => 500, 'supplier_id' => $s3->id,
                'expiry_date' => null, 'description' => 'Baut baja grade 8.8, M10 x 50mm, dengan mur',
            ],
            [
                'sku' => 'DRB000008', 'name' => 'Mouse Wireless Logitech', 'type' => 'durable',
                'quantity' => 18, 'min_stock_threshold' => 10, 'unit' => 'unit',
                'unit_price' => 150000, 'supplier_id' => $s2->id,
                'expiry_date' => null, 'description' => 'Mouse wireless 2.4GHz, baterai tahan 1 tahun',
            ],
        ];

        foreach ($perishableItems as $data) {
            $item = PerishableItem::create($data);

            if ($data['quantity'] > 0) {
                StockTransaction::create([
                    'item_id' => $item->id,
                    'type' => 'in',
                    'quantity' => $data['quantity'],
                    'reference_number' => StockTransaction::generateReferenceNumber('in'),
                    'notes' => 'Stok awal — seeding data',
                    'user_id' => $user->id,
                ]);
            }
        }

        foreach ($durableItems as $data) {
            $item = DurableItem::create($data);

            if ($data['quantity'] > 0) {
                StockTransaction::create([
                    'item_id' => $item->id,
                    'type' => 'in',
                    'quantity' => $data['quantity'],
                    'reference_number' => StockTransaction::generateReferenceNumber('in'),
                    'notes' => 'Stok awal — seeding data',
                    'user_id' => $user->id,
                ]);
            }
        }

        $laptop = DurableItem::where('sku', 'DRB000001')->first();
        if ($laptop) {
            StockTransaction::create([
                'item_id' => $laptop->id,
                'type' => 'out',
                'quantity' => 3,
                'reference_number' => StockTransaction::generateReferenceNumber('out'),
                'notes' => 'Pengiriman ke cabang Bandung',
                'user_id' => $user->id,
            ]);
            $laptop->quantity -= 3;
            $laptop->save();
        }

        $semen = DurableItem::where('sku', 'DRB000002')->first();
        if ($semen) {
            StockTransaction::create([
                'item_id' => $semen->id,
                'type' => 'out',
                'quantity' => 100,
                'reference_number' => StockTransaction::generateReferenceNumber('out'),
                'notes' => 'Proyek pembangunan gedung A',
                'user_id' => $user->id,
            ]);
            $semen->quantity -= 100;
            $semen->save();
        }

        $kertas = DurableItem::where('sku', 'DRB000003')->first();
        if ($kertas) {
            StockTransaction::create([
                'item_id' => $kertas->id,
                'type' => 'in',
                'quantity' => 50,
                'reference_number' => StockTransaction::generateReferenceNumber('in'),
                'notes' => 'Restock dari supplier',
                'user_id' => $user->id,
            ]);
            $kertas->quantity += 50;
            $kertas->save();
        }
    }
}
