@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto space-y-8 animate-fade-in-up">
    
    <!-- Tombol Kembali -->
    <div class="mb-2">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-400 hover:text-primary transition-colors group">
            <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Beranda
        </a>
    </div>

    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-white">Aturan Simpson 1/3</h2>
        <p class="mt-3 text-slate-400 text-lg">Kalkulasi integral tentu dengan pendekatan numerik.</p>
    </div>

    @if($errors->any())
    <div class="bg-red-500/10 border border-red-500/50 p-4 rounded-xl backdrop-blur-sm">
        <div class="flex items-center gap-3">
            <svg class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <div class="text-sm text-red-200">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <div class="glass-panel rounded-3xl p-8 lg:p-10">
        <form action="{{ route('simpson.calculate') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 gap-y-8 gap-x-6 sm:grid-cols-2">
                <div class="sm:col-span-2 group">
                    <label class="block text-sm font-medium text-slate-300 mb-2">Fungsi Matematika, f(x)</label>
                    <input type="text" name="function" value="{{ old('function', 'x**2 + 2*x') }}" class="input-glass w-full rounded-xl py-3 px-4" required>
                    <p class="mt-2 text-xs text-slate-500">Gunakan notasi standar: +, -, *, /, ** (untuk pangkat), dan sin(x).</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Batas Bawah (a)</label>
                    <input type="number" step="any" name="a" value="{{ old('a', 0) }}" class="input-glass w-full rounded-xl py-3 px-4" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Batas Atas (b)</label>
                    <input type="number" step="any" name="b" value="{{ old('b', 10) }}" class="input-glass w-full rounded-xl py-3 px-4" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-300 mb-2">Jumlah Interval (n)</label>
                    <input type="number" name="n" value="{{ old('n', 10) }}" min="2" step="2" class="input-glass w-full rounded-xl py-3 px-4" required>
                    <p class="mt-2 text-xs text-slate-500">Nilai n harus berupa bilangan genap.</p>
                </div>
            </div>
            <div class="mt-10 flex justify-end gap-4">
                <a href="{{ route('simpson.index') }}" class="px-6 py-3 rounded-xl border border-white/20 text-slate-300 hover:bg-white/5 transition-colors font-medium">Reset</a>
                <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-primary to-blue-600 text-white font-semibold shadow-lg shadow-primary/30 hover:shadow-primary/50 transition-all transform hover:-translate-y-0.5">Hitung Sekarang</button>
            </div>
        </form>
    </div>

    @if(session('result'))
        @php $res = session('result'); @endphp
        <div class="glass-panel rounded-3xl overflow-hidden mt-10 shadow-2xl shadow-primary/10">
            <div class="bg-primary/20 px-8 py-6 border-b border-white/10">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <svg class="w-6 h-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Hasil Perhitungan
                </h3>
            </div>
            <div class="p-8 lg:p-10 space-y-10">
                
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white/5 p-5 rounded-2xl border border-white/10 text-center">
                        <span class="block text-xs text-slate-400 font-medium uppercase tracking-wider">Nilai h</span>
                        <span class="block text-2xl font-bold text-white mt-2">{{ $res['h'] }}</span>
                    </div>
                    <div class="bg-white/5 p-5 rounded-2xl border border-white/10 text-center">
                        <span class="block text-xs text-slate-400 font-medium uppercase tracking-wider">Sigma Ganjil</span>
                        <span class="block text-2xl font-bold text-white mt-2">{{ $res['sumOdd'] }}</span>
                    </div>
                    <div class="bg-white/5 p-5 rounded-2xl border border-white/10 text-center">
                        <span class="block text-xs text-slate-400 font-medium uppercase tracking-wider">Sigma Genap</span>
                        <span class="block text-2xl font-bold text-white mt-2">{{ $res['sumEven'] }}</span>
                    </div>
                    <div class="bg-gradient-to-br from-primary/20 to-blue-600/20 p-5 rounded-2xl border border-primary/30 text-center shadow-inner">
                        <span class="block text-xs text-primary font-bold uppercase tracking-wider">Hasil Akhir</span>
                        <span class="block text-3xl font-extrabold text-white mt-2">{{ $res['result'] }}</span>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-white mb-4 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-primary"></span> Rumus & Substitusi
                    </h4>
                    <div class="bg-darkbg/80 p-6 rounded-2xl border border-white/5 overflow-x-auto text-center font-mono">
                        $$ \int_{a}^{b} f(x) dx \approx \frac{h}{3} \left[ f(x_0) + 4\sum f(x_{ganjil}) + 2\sum f(x_{genap}) + f(x_n) \right] $$
                        <div class="mt-4 text-slate-300">
                            $$ I \approx \frac{ {{ $res['h'] }} }{3} \left[ {{ $res['f0'] }} + 4({{ $res['sumOdd'] }}) + 2({{ $res['sumEven'] }}) + {{ $res['fn'] }} \right] = {{ $res['result'] }} $$
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-white mb-4 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-primary"></span> Tabel Titik
                    </h4>
                    <div class="overflow-x-auto rounded-2xl border border-white/10">
                        <table class="min-w-full divide-y divide-white/10">
                            <thead class="bg-white/5">
                                <tr>
                                    <th class="py-4 px-6 text-left text-sm font-semibold text-white">i</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-white">x_i</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-white">f(x_i)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5 bg-transparent">
                                @foreach($res['table'] as $row)
                                <tr class="hover:bg-white/5 transition-colors">
                                    <td class="py-4 px-6 text-sm font-medium text-white">{{ $row['i'] }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-300">{{ $row['x'] }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-300">{{ $row['fx'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection