<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Shipment;
use App\Models\Stock;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TembakuMarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna Multi-Peran (Idempoten berdasarkan email, password demo: "password")
        $usersData = [
            'admin' => [
                'name' => 'Admin TEMBAKU',
                'email' => 'admin@tembaku.test',
                'role' => 'admin',
                'phone' => '081200000001',
                'address' => 'Surabaya, Jawa Timur',
            ],
            'slamet' => [
                'name' => 'Pak Slamet',
                'email' => 'slamet@tembaku.test',
                'role' => 'petani',
                'phone' => '081234560001',
                'address' => 'Pamekasan, Madura, Jawa Timur',
            ],
            'hasan' => [
                'name' => 'Pak Hasan Madura',
                'email' => 'hasan@tembaku.test',
                'role' => 'petani',
                'phone' => '081234560002',
                'address' => 'Sumenep, Madura, Jawa Timur',
            ],
            'sutrisno' => [
                'name' => 'Pak Sutrisno',
                'email' => 'sutrisno@tembaku.test',
                'role' => 'petani',
                'phone' => '081234560003',
                'address' => 'Paiton, Probolinggo, Jawa Timur',
            ],
            'karto' => [
                'name' => 'Pak Karto',
                'email' => 'karto@tembaku.test',
                'role' => 'petani',
                'phone' => '081234560004',
                'address' => 'Bojonegoro, Jawa Timur',
            ],
            'jemberjaya' => [
                'name' => 'CV Tembakau Jember Jaya',
                'email' => 'jemberjaya@tembaku.test',
                'role' => 'pengepul',
                'phone' => '081234560005',
                'address' => 'Jember, Jawa Timur',
            ],
            'tanimakmur' => [
                'name' => 'UD Tani Makmur',
                'email' => 'tanimakmur@tembaku.test',
                'role' => 'pengepul',
                'phone' => '081234560006',
                'address' => 'Pamekasan, Madura, Jawa Timur',
            ],
            'gudangkretek' => [
                'name' => 'PT Gudang Kretek',
                'email' => 'gudangkretek@tembaku.test',
                'role' => 'pabrik',
                'phone' => '081234560007',
                'address' => 'Malang, Jawa Timur',
            ],
            'nusantara' => [
                'name' => 'PT Nusantara Rokok',
                'email' => 'nusantara@tembaku.test',
                'role' => 'pabrik',
                'phone' => '081234560008',
                'address' => 'Surabaya, Jawa Timur',
            ],
        ];

        $users = [];
        $hashedPassword = Hash::make('password');

        foreach ($usersData as $key => $u) {
            $users[$key] = User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => $hashedPassword,
                    'role' => $u['role'],
                    'phone' => $u['phone'],
                    'address' => $u['address'],
                ]
            );
        }

        // 2. Katalog 10 Komoditas Tembakau Jawa Timur + Batch Stok FIFO
        $productsData = [
            'white_burley_a' => [
                'seller' => 'jemberjaya',
                'name' => 'Tembakau White Burley Jember',
                'grade' => 'A',
                'price_per_kg' => 57500,
                'description' => 'Daun pucuk & tengah pilihan khas Jember, warna cokelat terang merata, kadar air terukur 11,5%, siap pasok industri kretek & ekspor.',
                'batches' => [
                    ['quantity_kg' => 1800, 'harvest_date' => '2026-01-08', 'location' => 'Gudang Jember Sentral - Blok A'],
                    ['quantity_kg' => 1400, 'harvest_date' => '2026-03-14', 'location' => 'Gudang Jember Sentral - Blok B'],
                ],
            ],
            'kasturi_a' => [
                'seller' => 'jemberjaya',
                'name' => 'Tembakau Kasturi Jember Super',
                'grade' => 'A',
                'price_per_kg' => 38500,
                'description' => 'Varietas Kasturi unggulan Jember dengan aroma harum khas, daun elastis, pengeringan alami optimal, kadar air 12,0%.',
                'batches' => [
                    ['quantity_kg' => 1100, 'harvest_date' => '2026-01-20', 'location' => 'Gudang Jember Sentral - Blok C'],
                    ['quantity_kg' => 950, 'harvest_date' => '2026-04-05', 'location' => 'Gudang Jember Sentral - Blok C'],
                ],
            ],
            'madura_sumenep_a' => [
                'seller' => 'hasan',
                'name' => 'Tembakau Rajangan Madura Sumenep',
                'grade' => 'A',
                'price_per_kg' => 32500,
                'description' => 'Rajangan halus kuning keemasan khas perbukitan Sumenep, aroma tajam autentik, kadar air 11,8%, terkurasi mutu utama.',
                'batches' => [
                    ['quantity_kg' => 1600, 'harvest_date' => '2026-01-04', 'location' => 'Gudang Sumenep Utama'],
                    ['quantity_kg' => 1250, 'harvest_date' => '2026-03-22', 'location' => 'Gudang Sumenep Utama'],
                ],
            ],
            'paiton_a' => [
                'seller' => 'sutrisno',
                'name' => 'Tembakau Paiton Probolinggo',
                'grade' => 'A',
                'price_per_kg' => 35000,
                'description' => 'Tembakau Paiton VO khas Probolinggo dengan karakter pembakaran merata, aroma mantap, kadar air 12,2%.',
                'batches' => [
                    ['quantity_kg' => 1500, 'harvest_date' => '2026-01-14', 'location' => 'Gudang Probolinggo Paiton'],
                    ['quantity_kg' => 1100, 'harvest_date' => '2026-04-02', 'location' => 'Gudang Probolinggo Paiton'],
                ],
            ],
            'virginia_a' => [
                'seller' => 'karto',
                'name' => 'Tembakau Virginia Bojonegoro',
                'grade' => 'A',
                'price_per_kg' => 42000,
                'description' => 'Tembakau Virginia FC oven Bojonegoro berwarna kuning cerah, rasa lembut, kadar gula daun seimbang, kadar air 12,1%.',
                'batches' => [
                    ['quantity_kg' => 1200, 'harvest_date' => '2026-02-01', 'location' => 'Gudang Bojonegoro Barat'],
                    ['quantity_kg' => 900, 'harvest_date' => '2026-04-12', 'location' => 'Gudang Bojonegoro Barat'],
                ],
            ],
            'madura_pamekasan_a' => [
                'seller' => 'slamet',
                'name' => 'Tembakau Rajangan Madura Pamekasan',
                'grade' => 'A',
                'price_per_kg' => 31800,
                'description' => 'Rajangan Madura pilihan petani Pamekasan, penjemuran sinar matahari penuh, aroma kuat, kadar air 12,4%.',
                'batches' => [
                    ['quantity_kg' => 1050, 'harvest_date' => '2026-01-02', 'location' => 'Gudang Pamekasan A'],
                    ['quantity_kg' => 850, 'harvest_date' => '2026-03-18', 'location' => 'Gudang Pamekasan A'],
                ],
            ],
            'madura_pamekasan_b' => [
                'seller' => 'tanimakmur',
                'name' => 'Tembakau Rajangan Madura Pamekasan',
                'grade' => 'B',
                'price_per_kg' => 28650,
                'description' => 'Rajangan Madura mutu standar industri (Grade B), warna cokelat keemasan merata, kadar air 12,9%, ideal untuk pasokan reguler.',
                'batches' => [
                    ['quantity_kg' => 1300, 'harvest_date' => '2026-02-05', 'location' => 'Gudang Pamekasan B'],
                    ['quantity_kg' => 950, 'harvest_date' => '2026-04-15', 'location' => 'Gudang Pamekasan B'],
                ],
            ],
            'kasturi_b' => [
                'seller' => 'tanimakmur',
                'name' => 'Tembakau Kasturi Besuki',
                'grade' => 'B',
                'price_per_kg' => 33900,
                'description' => 'Kasturi Grade B terkurasi pengepul, aroma lembut stabil, kadar air 12,7%, cocok untuk campuran pabrikan.',
                'batches' => [
                    ['quantity_kg' => 1150, 'harvest_date' => '2026-02-18', 'location' => 'Gudang Pamekasan B'],
                ],
            ],
            'jawa_b' => [
                'seller' => 'karto',
                'name' => 'Tembakau Jawa Bojonegoro',
                'grade' => 'B',
                'price_per_kg' => 27650,
                'description' => 'Tembakau Jawa Grade B hasil panen Bojonegoro, tekstur daun baik, kadar air 13,0%, harga kompetitif sesuai standar Jawa Timur.',
                'batches' => [
                    ['quantity_kg' => 1450, 'harvest_date' => '2026-02-10', 'location' => 'Gudang Bojonegoro Timur'],
                ],
            ],
            'jawa_c' => [
                'seller' => 'slamet',
                'name' => 'Tembakau Jawa Selatan',
                'grade' => 'C',
                'price_per_kg' => 25000,
                'description' => 'Daun bagian bawah Grade C (mutu ekonomi), karakter aroma ringan, kadar air 13,6%, ideal untuk bahan campuran industri.',
                'batches' => [
                    ['quantity_kg' => 900, 'harvest_date' => '2026-03-05', 'location' => 'Gudang Pamekasan A'],
                ],
            ],
        ];

        $products = [];
        foreach ($productsData as $key => $p) {
            $product = Product::updateOrCreate(
                [
                    'seller_id' => $users[$p['seller']]->id,
                    'name' => $p['name'],
                    'grade' => $p['grade'],
                ],
                [
                    'price_per_kg' => $p['price_per_kg'],
                    'description' => $p['description'],
                ]
            );

            foreach ($p['batches'] as $batch) {
                Stock::firstOrCreate(
                    [
                        'product_id' => $product->id,
                        'harvest_date' => $batch['harvest_date'],
                        'location' => $batch['location'],
                    ],
                    [
                        'quantity_kg' => $batch['quantity_kg'],
                    ]
                );
            }

            $products[$key] = $product;
        }

        // 3. 14 Riwayat Pesanan Lengkap (semua 5 status: selesai, dikirim, dibayar, menunggu, dibatalkan)
        $ordersData = [
            [
                'code' => 'ORD-2026-001',
                'buyer' => 'gudangkretek',
                'product' => 'white_burley_a',
                'qty' => 500,
                'status' => 'selesai',
                'ordered_at' => '2026-01-12 09:15:00',
                'method' => 'Transfer Bank',
                'courier' => 'JNE Trucking (JTR)',
                'tracking' => 'JTR-JTM-26011201',
                'review' => ['rating' => 5, 'comment' => 'Kualitas White Burley sangat konsisten, kadar air sesuai spesifikasi 11,5% dan pengiriman tepat waktu.'],
            ],
            [
                'code' => 'ORD-2026-002',
                'buyer' => 'nusantara',
                'product' => 'madura_sumenep_a',
                'qty' => 600,
                'status' => 'selesai',
                'ordered_at' => '2026-01-18 10:30:00',
                'method' => 'Transfer Bank',
                'courier' => 'Sicepat Cargo',
                'tracking' => 'SPC-MDR-26011802',
                'review' => ['rating' => 5, 'comment' => 'Aroma rajangan Sumenep sangat tajam dan bersih, warna kuning keemasan merata. Pemasok sangat amanah.'],
            ],
            [
                'code' => 'ORD-2026-003',
                'buyer' => 'gudangkretek',
                'product' => 'paiton_a',
                'qty' => 480,
                'status' => 'selesai',
                'ordered_at' => '2026-02-04 08:45:00',
                'method' => 'Transfer Bank',
                'courier' => 'Dakota Cargo',
                'tracking' => 'DKT-PBL-26020403',
                'review' => ['rating' => 5, 'comment' => 'Tembakau Paiton Grade A sangat baik, pengemasan karung rapi dan tidak lembap saat tiba di gudang Malang.'],
            ],
            [
                'code' => 'ORD-2026-004',
                'buyer' => 'nusantara',
                'product' => 'kasturi_a',
                'qty' => 420,
                'status' => 'selesai',
                'ordered_at' => '2026-02-15 14:20:00',
                'method' => 'Transfer Bank',
                'courier' => 'JNE Trucking (JTR)',
                'tracking' => 'JTR-JBR-26021504',
                'review' => ['rating' => 4, 'comment' => 'Kasturi super harum dan sesuai sampel. Pengiriman cepat, siap repeat order bulan depan.'],
            ],
            [
                'code' => 'ORD-2026-005',
                'buyer' => 'tanimakmur',
                'product' => 'madura_pamekasan_a',
                'qty' => 350,
                'status' => 'selesai',
                'ordered_at' => '2026-03-03 11:10:00',
                'method' => 'Transfer Bank',
                'courier' => 'Armada Lokal Madura',
                'tracking' => 'ALM-PMK-26030305',
                'review' => ['rating' => 5, 'comment' => 'Hasil panen Pak Slamet selalu terjaga mutunya, timbangan akurat dan rajangan halus.'],
            ],
            [
                'code' => 'ORD-2026-006',
                'buyer' => 'gudangkretek',
                'product' => 'virginia_a',
                'qty' => 450,
                'status' => 'selesai',
                'ordered_at' => '2026-03-19 09:50:00',
                'method' => 'Transfer Bank',
                'courier' => 'Indah Logistik Cargo',
                'tracking' => 'ILC-BJN-26031906',
                'review' => ['rating' => 4, 'comment' => 'Virginia Bojonegoro warna cerah dan kadar air stabil. Pelayanan komunikasi pemasok sangat responsif.'],
            ],
            [
                'code' => 'ORD-2026-007',
                'buyer' => 'nusantara',
                'product' => 'madura_pamekasan_b',
                'qty' => 400,
                'status' => 'selesai',
                'ordered_at' => '2026-04-06 13:05:00',
                'method' => 'Transfer Bank',
                'courier' => 'Sicepat Cargo',
                'tracking' => 'SPC-PMK-26040607',
                'review' => ['rating' => 4, 'comment' => 'Grade B yang sangat layak untuk lini produksi standar. Harga bersaing sesuai pasar Jatim.'],
            ],
            [
                'code' => 'ORD-2026-008',
                'buyer' => 'gudangkretek',
                'product' => 'white_burley_a',
                'qty' => 620,
                'status' => 'dikirim',
                'ordered_at' => '2026-05-10 09:00:00',
                'method' => 'Transfer Bank',
                'courier' => 'JNE Trucking (JTR)',
                'tracking' => 'JTR-JTM-26051008',
                'review' => null,
            ],
            [
                'code' => 'ORD-2026-009',
                'buyer' => 'nusantara',
                'product' => 'paiton_a',
                'qty' => 520,
                'status' => 'dikirim',
                'ordered_at' => '2026-05-18 15:40:00',
                'method' => 'Transfer Bank',
                'courier' => 'Dakota Cargo',
                'tracking' => 'DKT-PBL-26051809',
                'review' => null,
            ],
            [
                'code' => 'ORD-2026-010',
                'buyer' => 'tanimakmur',
                'product' => 'jawa_b',
                'qty' => 380,
                'status' => 'dikirim',
                'ordered_at' => '2026-05-24 10:15:00',
                'method' => 'Transfer Bank',
                'courier' => 'Indah Logistik Cargo',
                'tracking' => 'ILC-BJN-26052410',
                'review' => null,
            ],
            [
                'code' => 'ORD-2026-011',
                'buyer' => 'gudangkretek',
                'product' => 'madura_sumenep_a',
                'qty' => 550,
                'status' => 'dibayar',
                'ordered_at' => '2026-06-02 08:30:00',
                'method' => 'Transfer Bank',
                'courier' => 'Sicepat Cargo',
                'tracking' => 'SPC-MDR-26060211',
                'review' => null,
            ],
            [
                'code' => 'ORD-2026-012',
                'buyer' => 'nusantara',
                'product' => 'kasturi_b',
                'qty' => 300,
                'status' => 'dibayar',
                'ordered_at' => '2026-06-05 11:25:00',
                'method' => 'Transfer Bank',
                'courier' => 'JNE Trucking (JTR)',
                'tracking' => 'JTR-PMK-26060512',
                'review' => null,
            ],
            [
                'code' => 'ORD-2026-013',
                'buyer' => 'tanimakmur',
                'product' => 'jawa_c',
                'qty' => 260,
                'status' => 'menunggu',
                'ordered_at' => '2026-06-08 16:00:00',
                'method' => 'Transfer Bank',
                'courier' => null,
                'tracking' => null,
                'review' => null,
            ],
            [
                'code' => 'ORD-2026-014',
                'buyer' => 'nusantara',
                'product' => 'virginia_a',
                'qty' => 310,
                'status' => 'dibatalkan',
                'ordered_at' => '2026-06-09 14:10:00',
                'method' => 'Transfer Bank',
                'courier' => null,
                'tracking' => null,
                'review' => null,
            ],
        ];

        foreach ($ordersData as $o) {
            $buyer = $users[$o['buyer']];
            $product = $products[$o['product']];
            $subtotal = $o['qty'] * (float) $product->price_per_kg;
            $orderedAt = Carbon::parse($o['ordered_at']);

            $order = Order::firstOrCreate(
                ['order_code' => $o['code']],
                [
                    'buyer_id' => $buyer->id,
                    'total_price' => $subtotal,
                    'status' => $o['status'],
                    'ordered_at' => $orderedAt,
                ]
            );

            OrderItem::firstOrCreate(
                [
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                ],
                [
                    'quantity_kg' => $o['qty'],
                    'price_per_kg' => $product->price_per_kg,
                    'subtotal' => $subtotal,
                ]
            );

            $paymentStatus = match ($o['status']) {
                'dibayar', 'dikirim', 'selesai' => 'berhasil',
                'dibatalkan' => 'gagal',
                default => 'pending',
            };

            Payment::firstOrCreate(
                ['order_id' => $order->id],
                [
                    'method' => $o['method'],
                    'amount' => $subtotal,
                    'status' => $paymentStatus,
                    'paid_at' => $paymentStatus === 'berhasil' ? $orderedAt->copy()->addHours(2) : null,
                ]
            );

            if (in_array($o['status'], ['dibayar', 'dikirim', 'selesai'], true) && $o['courier'] !== null) {
                $shipStatus = match ($o['status']) {
                    'selesai' => 'diterima',
                    'dikirim' => 'dikirim',
                    default => 'diproses',
                };

                Shipment::firstOrCreate(
                    ['order_id' => $order->id],
                    [
                        'courier' => $o['courier'],
                        'tracking_no' => $o['tracking'],
                        'status' => $shipStatus,
                        'delivered_at' => $shipStatus === 'diterima' ? $orderedAt->copy()->addDays(3) : null,
                    ]
                );
            }

            if ($o['review'] !== null) {
                ProductReview::firstOrCreate(
                    [
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                    ],
                    [
                        'buyer_id' => $buyer->id,
                        'rating' => $o['review']['rating'],
                        'comment' => $o['review']['comment'],
                    ]
                );
            }
        }
    }
}
