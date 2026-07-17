<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SimpsonRuleService;
use App\Services\SelisihMundurService;
use Exception;

class CalculatorController extends Controller
{
    public function simpsonIndex()
    {
        return view('simpson');
    }

    public function simpsonCalculate(Request $request, SimpsonRuleService $service)
    {
        $request->validate([
            'function' => 'required|string',
            'a' => 'required|numeric',
            'b' => 'required|numeric',
            'n' => 'required|integer|min:2',
        ]);

        try {
            $data = $service->calculate(
                $request->input('function'),
                (float) $request->input('a'),
                (float) $request->input('b'),
                (int) $request->input('n')
            );
            return back()->withInput()->with('result', $data);
        } catch (Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function selisihMundurIndex()
    {
        return view('selisih-mundur');
    }

    public function selisihMundurCalculate(Request $request, SelisihMundurService $service)
    {
        $request->validate([
            'x' => 'required|array|min:2',
            'x.*' => 'required|numeric',
            'y' => 'required|array|min:2',
            'y.*' => 'required|numeric',
        ]);

        if (count($request->x) !== count($request->y)) {
            return back()->withInput()->withErrors(['error' => 'Jumlah data X dan Y harus sama.']);
        }

        try {
            $data = $service->calculate(
                array_map('floatval', $request->x),
                array_map('floatval', $request->y)
            );
            return back()->withInput()->with('result', $data);
        } catch (Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }
}