<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * SPK pemilihan pemasok dengan metode SAW (Simple Additive Weighting).
 * Kriteria dan bobot awal mengikuti prototipe Excel (Tugas 5 Developer SPK).
 * Data pemasok diambil dari database lewat DataController::pemasok().
 */
class SpkController extends Controller
{
    private const KRITERIA = [
        'c1' => ['nama' => 'C1 Kualitas Daun', 'jenis' => 'benefit', 'key' => 'c1_kualitas'],
        'c2' => ['nama' => 'C2 Harga / kg', 'jenis' => 'cost', 'key' => 'c2_harga_per_kg'],
        'c3' => ['nama' => 'C3 Kapasitas (kg)', 'jenis' => 'benefit', 'key' => 'c3_kapasitas_kg'],
        'c4' => ['nama' => 'C4 Ketepatan (%)', 'jenis' => 'benefit', 'key' => 'c4_ketepatan_persen'],
    ];

    private const BOBOT_DEFAULT = ['c1' => 35, 'c2' => 30, 'c3' => 20, 'c4' => 15];

    public function index(Request $request)
    {
        $form = self::BOBOT_DEFAULT;
        $bobot = self::BOBOT_DEFAULT;
        $error = null;

        if ($request->hasAny(['c1', 'c2', 'c3', 'c4'])) {
            $input = $request->validate([
                'c1' => ['required', 'numeric', 'min:0', 'max:100'],
                'c2' => ['required', 'numeric', 'min:0', 'max:100'],
                'c3' => ['required', 'numeric', 'min:0', 'max:100'],
                'c4' => ['required', 'numeric', 'min:0', 'max:100'],
            ]);
            $form = array_map('floatval', $input);

            if (abs(array_sum($form) - 100) > 0.01) {
                $error = 'Total bobot harus 100%. Total saat ini: ' . rtrim(rtrim(number_format(array_sum($form), 2, ',', ''), '0'), ',') . '%. Perhitungan memakai bobot awal.';
            } else {
                $bobot = $form;
            }
        }

        $data = collect(json_decode(app(DataController::class)->pemasok()->getContent(), true)['data'] ?? []);

        if ($data->isEmpty()) {
            return view('spk.index', [
                'kriteria' => self::KRITERIA, 'form' => $form, 'bobot' => $bobot,
                'error' => $error, 'hasil' => collect(), 'maxMin' => [],
            ]);
        }

        // Nilai acuan: MAX untuk benefit, MIN (yang > 0) untuk cost
        $maxMin = [];
        foreach (self::KRITERIA as $k => $cfg) {
            $vals = $data->map(fn ($r) => (float) ($r[$cfg['key']] ?? 0));
            $maxMin[$k] = $cfg['jenis'] === 'benefit'
                ? $vals->max()
                : $vals->filter(fn ($v) => $v > 0)->min();
        }

        $hasil = $data->map(function ($r) use ($bobot, $maxMin) {
            $norm = [];
            $skor = 0;
            foreach (self::KRITERIA as $k => $cfg) {
                $x = (float) ($r[$cfg['key']] ?? 0);
                $ref = (float) ($maxMin[$k] ?? 0);

                if ($cfg['jenis'] === 'benefit') {
                    $n = $ref > 0 ? $x / $ref : 0;
                } else {
                    $n = ($x > 0 && $ref > 0) ? $ref / $x : 0;
                }

                $norm[$k] = $n;
                $skor += $n * ($bobot[$k] / 100);
            }
            return ['pemasok' => $r, 'norm' => $norm, 'skor' => $skor];
        })
        ->sortByDesc('skor')
        ->values()
        ->map(function ($row, $i) {
            $row['peringkat'] = $i + 1;
            $row['status'] = $i === 0 ? 'Pilihan Utama' : ($i < 3 ? 'Direkomendasikan' : 'Alternatif Cadangan');
            return $row;
        });

        return view('spk.index', [
            'kriteria' => self::KRITERIA, 'form' => $form, 'bobot' => $bobot,
            'error' => $error, 'hasil' => $hasil, 'maxMin' => $maxMin,
        ]);
    }
}
