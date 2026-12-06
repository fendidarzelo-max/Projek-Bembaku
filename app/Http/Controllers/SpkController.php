<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SpkController extends Controller
{
    /**
     * Tampilkan halaman SPK (SAW), matriks normalisasi, dan peringkat alternatif.
     */
    public function index(Request $request)
    {
        $rawWeights = [
            'kualitas' => max(0.0, (float) $request->input('w_kualitas', 0.35)), // Benefit
            'harga'    => max(0.0, (float) $request->input('w_harga', 0.30)),    // Cost
            'stok'     => max(0.0, (float) $request->input('w_stok', 0.20)),     // Benefit
            'margin'   => max(0.0, (float) $request->input('w_margin', 0.15)),   // Benefit
        ];

        $totalRawWeight = array_sum($rawWeights);
        $weights = [];

        if ($totalRawWeight > 0) {
            foreach ($rawWeights as $key => $val) {
                $weights[$key] = $val / $totalRawWeight;
            }
        } else {
            $weights = [
                'kualitas' => 0.35,
                'harga'    => 0.30,
                'stok'     => 0.20,
                'margin'   => 0.15,
            ];
            $totalRawWeight = 1.0;
        }

        $alternatives = $this->loadAlternatives();
        $ranked = [];

        if (count($alternatives) > 0) {
            $maxKualitas = max(array_column($alternatives, 'kualitas'));
            $minHarga    = min(array_column($alternatives, 'harga'));
            $maxStok     = max(array_column($alternatives, 'stok'));
            $maxMargin   = max(array_column($alternatives, 'margin'));

            foreach ($alternatives as $alt) {
                // Benefit: r_ij = x_ij / max(x_j)
                $nKualitas = $maxKualitas > 0 ? ($alt['kualitas'] / $maxKualitas) : 1.0;
                $nStok     = $maxStok > 0 ? ($alt['stok'] / $maxStok) : 1.0;
                $nMargin   = $maxMargin > 0 ? ($alt['margin'] / $maxMargin) : 1.0;

                // Cost: r_ij = min(x_j) / x_ij
                $nHarga = ($alt['harga'] > 0 && $minHarga > 0) ? ($minHarga / $alt['harga']) : 0.0;

                // Jika semua alternatif memiliki nilai sama pada kriteria benefit, skor normalisasi = 1
                if ($maxKualitas == 0 && $alt['kualitas'] == 0) {
                    $nKualitas = 1.0;
                }
                if ($maxStok == 0 && $alt['stok'] == 0) {
                    $nStok = 1.0;
                }
                if ($maxMargin == 0 && $alt['margin'] == 0) {
                    $nMargin = 1.0;
                }

                $skor = ($nKualitas * $weights['kualitas'])
                      + ($nHarga * $weights['harga'])
                      + ($nStok * $weights['stok'])
                      + ($nMargin * $weights['margin']);

                $ranked[] = array_merge($alt, [
                    'norm' => [
                        'kualitas' => round($nKualitas, 4),
                        'harga'    => round($nHarga, 4),
                        'stok'     => round($nStok, 4),
                        'margin'   => round($nMargin, 4),
                    ],
                    'skor' => round($skor, 4),
                ]);
            }

            // Urutkan skor tertinggi ke terendah; tie-breaker pakai kualitas lalu kode
            usort($ranked, function ($a, $b) {
                if ($b['skor'] <=> $a['skor']) {
                    return $b['skor'] <=> $a['skor'];
                }
                if ($b['kualitas'] <=> $a['kualitas']) {
                    return $b['kualitas'] <=> $a['kualitas'];
                }
                return strcmp($a['kode'], $b['kode']);
            });
        }

        return view('spk.index', [
            'ranked'         => $ranked,
            'weights'        => $weights,
            'rawWeights'     => $rawWeights,
            'totalRawWeight' => round($totalRawWeight, 4),
        ]);
    }

    /**
     * Ambil data alternatif dari tabel products jika ada,
     * dengan pembeda label/kode agar entri serupa tetap jelas.
     */
    private function loadAlternatives(): array
    {
        if (Schema::hasTable('products')) {
            $rows = DB::table('products')->limit(30)->get();

            if ($rows->isNotEmpty()) {
                $mapped = [];
                foreach ($rows as $index => $row) {
                    $arr = (array) $row;

                    $nama = $arr['nama_produk']
                        ?? $arr['name']
                        ?? $arr['nama']
                        ?? $arr['title']
                        ?? ('Alternatif #' . ($index + 1));

                    $kodeAsli = $arr['kode']
                        ?? $arr['sku']
                        ?? $arr['code']
                        ?? (isset($arr['id']) ? 'PRD-' . $arr['id'] : null);

                    $grade = $arr['grade'] ?? $arr['varietas'] ?? $arr['kualitas_label'] ?? null;

                    $harga = $arr['harga'] ?? $arr['price'] ?? 35000;
                    $stok  = $arr['stok'] ?? $arr['stock'] ?? 50;

                    $kualitas = $arr['kualitas'] ?? $arr['quality'] ?? (80 + (($index * 4) % 18));
                    $margin   = $arr['margin'] ?? (15 + (($index * 3) % 15));

                    $labelTambahan = [];
                    if (!empty($grade)) {
                        $labelTambahan[] = (string) $grade;
                    }
                    if (!empty($kodeAsli)) {
                        $labelTambahan[] = (string) $kodeAsli;
                    }

                    $namaTampil = (string) $nama;
                    if (!empty($labelTambahan)) {
                        $namaTampil .= ' (' . implode(' • ', $labelTambahan) . ')';
                    }

                    $mapped[] = [
                        'kode'     => 'A' . ($index + 1),
                        'nama'     => $namaTampil,
                        'kualitas' => max(0.0, (float) $kualitas),
                        'harga'    => max(1.0, (float) $harga),
                        'stok'     => max(0.0, (float) $stok),
                        'margin'   => max(0.0, (float) $margin),
                    ];
                }

                return $mapped;
            }
        }

        return [
            [
                'kode'     => 'A1',
                'nama'     => 'Tembakau Sawah Grade A (Pamekasan)',
                'kualitas' => 92,
                'harga'    => 48000,
                'stok'     => 120,
                'margin'   => 24,
            ],
            [
                'kode'     => 'A2',
                'nama'     => 'Tembakau Tegalan Grade A',
                'kualitas' => 88,
                'harga'    => 42000,
                'stok'     => 160,
                'margin'   => 22,
            ],
            [
                'kode'     => 'A3',
                'nama'     => 'Tembakau Gunung Grade B',
                'kualitas' => 80,
                'harga'    => 34000,
                'stok'     => 210,
                'margin'   => 26,
            ],
            [
                'kode'     => 'A4',
                'nama'     => 'Tembakau Rajangan Halus Super',
                'kualitas' => 95,
                'harga'    => 55000,
                'stok'     => 75,
                'margin'   => 20,
            ],
        ];
    }
}