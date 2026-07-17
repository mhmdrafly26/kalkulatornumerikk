<?php

namespace App\Services;

use Exception;

class SelisihMundurService
{
    public function calculate(array $x, array $y): array
    {
        $n = count($x) - 1;
        if ($n < 1) {
            throw new Exception("Minimal harus ada 2 titik data.");
        }

        $h = round($x[1] - $x[0], 6);
        for ($i = 1; $i < count($x) - 1; $i++) {
            $currentH = round($x[$i + 1] - $x[$i], 6);
            if (abs($currentH - $h) > 0.000001) {
                throw new Exception("Nilai X harus memiliki jarak (h) yang sama/konstan.");
            }
        }

        if ($h == 0) {
            throw new Exception("Jarak (h) tidak boleh nol.");
        }

        // Tabel Selisih Mundur (Nabla)
        $diffTable = [];
        $diffTable[0] = $y;

        for ($k = 1; $k <= $n; $k++) {
            $diffTable[$k] = [];
            for ($i = $k; $i <= $n; $i++) {
                $diffTable[$k][$i] = $diffTable[$k - 1][$i] - $diffTable[$k - 1][$i - 1];
            }
        }

        // Menghitung Turunan Pertama di titik terakhir (x_n)
        $derivativeSum = 0;
        $calculationSteps = [];
        
        for ($k = 1; $k <= $n; $k++) {
            $nabla = $diffTable[$k][$n];
            $term = $nabla / $k;
            $derivativeSum += $term;
            $calculationSteps[] = sprintf("(%f / %d)", $nabla, $k);
        }

        $derivative = (1 / $h) * $derivativeSum;
        $formulaString = "(1 / {$h}) * [ " . implode(" + ", $calculationSteps) . " ]";

        return [
            'h' => $h,
            'target_x' => $x[$n],
            'diffTable' => $diffTable,
            'formulaString' => $formulaString,
            'result' => round($derivative, 6)
        ];
    }
}