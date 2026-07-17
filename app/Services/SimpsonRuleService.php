<?php

namespace App\Services;

use Symfony\Component\ExpressionLanguage\ExpressionLanguage;
use Exception;

class SimpsonRuleService
{
    private ExpressionLanguage $math;

    public function __construct()
    {
        $this->math = new ExpressionLanguage();
    }

    public function calculate(string $function, float $a, float $b, int $n): array
    {
        if ($n % 2 !== 0) {
            throw new Exception("Jumlah interval (n) harus bilangan genap.");
        }

        $h = ($b - $a) / $n;
        $table = [];
        $sumOdd = 0;
        $sumEven = 0;

        $function = strtolower($function);

        try {
            for ($i = 0; $i <= $n; $i++) {
                $xi = $a + ($i * $h);
                $fx = $this->math->evaluate($function, ['x' => $xi]);
                
                $table[] = [
                    'i' => $i,
                    'x' => round($xi, 6),
                    'fx' => round($fx, 6)
                ];

                if ($i === 0 || $i === $n) {
                    // Skip
                } elseif ($i % 2 !== 0) {
                    $sumOdd += $fx;
                } else {
                    $sumEven += $fx;
                }
            }

            $f0 = $table[0]['fx'];
            $fn = $table[$n]['fx'];
            $integral = ($h / 3) * ($f0 + 4 * $sumOdd + 2 * $sumEven + $fn);

            return [
                'h' => $h,
                'table' => $table,
                'sumOdd' => round($sumOdd, 6),
                'sumEven' => round($sumEven, 6),
                'f0' => $f0,
                'fn' => $fn,
                'result' => round($integral, 6)
            ];
        } catch (Exception $e) {
            throw new Exception("Fungsi matematika tidak valid. Pastikan penulisan benar (misal: x**2 untuk x^2).");
        }
    }
}