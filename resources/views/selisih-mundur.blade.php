@extends('layouts.app')
@section('content')
<div class="max-w-5xl mx-auto space-y-8 animate-fade-in-up">
    
    <!-- Tombol Kembali -->
    <div class="mb-2">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-400 hover:text-secondary transition-colors group">
            <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Beranda
        </a>
    </div>

    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-white">Metode Selisih Mundur</h2>
        <p class="mt-3 text-slate-400 text-lg">Hitung turunan pertama dengan tabel beda hingga (Backward Difference).</p>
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
        <form action="{{ route('selisih-mundur.calculate') }}" method="POST">
            @csrf
            
            <div class="mb-6 flex justify-between items-end border-b border-white/10 pb-4">
                <h3 class="text-xl font-medium text-white">Titik Data (Dataset)</h3>
                <button type="button" id="addRowBtn" class="px-4 py-2 rounded-lg bg-secondary/20 text-secondary border border-secondary/50 hover:bg-secondary/40 font-medium text-sm transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Tambah Baris
                </button>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-white/10 mb-8">
                <table class="min-w-full divide-y divide-white/10" id="dataTable">
                    <thead class="bg-white/5">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-300 uppercase tracking-wider">Nilai X (Spasi Konstan)</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-300 uppercase tracking-wider">Nilai Y / f(x)</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-slate-300 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 bg-transparent" id="tableBody">
                        @php
                            $oldX = old('x', [0, 1, 2, 3]);
                            $oldY = old('y', [1, 2.718, 7.389, 20.085]);
                        @endphp
                        @foreach($oldX as $index => $xVal)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-6 py-4">
                                <input type="number" step="any" name="x[]" value="{{ $xVal }}" class="input-glass w-full rounded-lg py-2 px-3" required>
                            </td>
                            <td class="px-6 py-4">
                                <input type="number" step="any" name="y[]" value="{{ $oldY[$index] ?? '' }}" class="input-glass w-full rounded-lg py-2 px-3" required>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button type="button" class="text-red-400 hover:text-red-300 p-2 removeRowBtn transition-colors">
                                    <svg class="w-5 h-5 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end gap-4">
                <a href="{{ route('selisih-mundur.index') }}" class="px-6 py-3 rounded-xl border border-white/20 text-slate-300 hover:bg-white/5 transition-colors font-medium">Reset</a>
                <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-secondary to-purple-600 text-white font-semibold shadow-lg shadow-secondary/30 hover:shadow-secondary/50 transition-all transform hover:-translate-y-0.5">Kalkulasi Turunan</button>
            </div>
        </form>
    </div>

    @if(session('result'))
        @php $res = session('result'); @endphp
        <div class="glass-panel rounded-3xl overflow-hidden mt-10 shadow-2xl shadow-secondary/10">
            <div class="bg-secondary/20 px-8 py-6 border-b border-white/10 flex justify-between items-center">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <svg class="w-6 h-6 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Turunan di x = {{ $res['target_x'] }}
                </h3>
            </div>
            
            <div class="p-8 lg:p-10 space-y-10">
                <div class="flex flex-col md:flex-row items-center justify-between bg-white/5 p-8 rounded-2xl border border-white/10">
                    <div class="mb-4 md:mb-0">
                        <p class="text-sm font-medium text-slate-400 uppercase tracking-widest mb-1">Jarak (h)</p>
                        <p class="text-3xl font-bold text-white">{{ $res['h'] }}</p>
                    </div>
                    <div class="md:text-right border-t md:border-t-0 md:border-l border-white/10 pt-4 md:pt-0 md:pl-8">
                        <p class="text-sm font-medium text-secondary uppercase tracking-widest mb-1">Turunan Pertama y'(x_n)</p>
                        <p class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-secondary to-purple-400">{{ $res['result'] }}</p>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-white mb-4 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-secondary"></span> Tabel Selisih Mundur (\(\nabla y\))
                    </h4>
                    <div class="overflow-x-auto rounded-2xl border border-white/10">
                        <table class="min-w-full divide-y divide-white/10">
                            <thead class="bg-white/5">
                                <tr>
                                    @for($i = 0; $i < count($res['diffTable']); $i++)
                                        <th class="px-6 py-4 text-center text-sm font-semibold text-white">
                                            @if($i == 0) y @else \(\nabla^{{ $i }} y\) @endif
                                        </th>
                                    @endfor
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5 bg-transparent">
                                @for($row = 0; $row < count($res['diffTable'][0]); $row++)
                                <tr class="hover:bg-white/5 transition-colors">
                                    @for($col = 0; $col < count($res['diffTable']); $col++)
                                        <td class="px-6 py-4 text-sm text-slate-300 text-center font-mono">
                                            {{ isset($res['diffTable'][$col][$row]) ? round($res['diffTable'][$col][$row], 6) : '-' }}
                                        </td>
                                    @endfor
                                </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-white mb-4 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-secondary"></span> Formula Turunan Mundur
                    </h4>
                    <div class="bg-darkbg/80 p-6 rounded-2xl border border-white/5 overflow-x-auto text-center font-mono">
                        $$ y'(x_n) = \frac{1}{h} \left[ \nabla y_n + \frac{\nabla^2 y_n}{2} + \frac{\nabla^3 y_n}{3} + \dots + \frac{\nabla^k y_n}{k} \right] $$
                        <div class="mt-6 text-sm bg-white/5 p-5 rounded-xl border border-white/10 inline-block text-left w-full text-slate-300">
                            <span class="text-slate-400 block mb-2">// Substitusi Nilai:</span>
                            y'(x_n) = {{ $res['formulaString'] }} <br>
                            <span class="text-secondary font-bold mt-2 block">y'(x_n) = {{ $res['result'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tableBody = document.getElementById('tableBody');
        const addRowBtn = document.getElementById('addRowBtn');

        addRowBtn.addEventListener('click', function() {
            const newRow = document.createElement('tr');
            newRow.className = 'hover:bg-white/5 transition-colors';
            newRow.innerHTML = `
                <td class="px-6 py-4">
                    <input type="number" step="any" name="x[]" class="input-glass w-full rounded-lg py-2 px-3" required>
                </td>
                <td class="px-6 py-4">
                    <input type="number" step="any" name="y[]" class="input-glass w-full rounded-lg py-2 px-3" required>
                </td>
                <td class="px-6 py-4 text-right">
                    <button type="button" class="text-red-400 hover:text-red-300 p-2 removeRowBtn transition-colors">
                        <svg class="w-5 h-5 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </td>
            `;
            tableBody.appendChild(newRow);
        });

        tableBody.addEventListener('click', function(e) {
            if (e.target.classList.contains('removeRowBtn')) {
                const rows = tableBody.querySelectorAll('tr');
                if (rows.length > 2) {
                    e.target.closest('tr').remove();
                } else {
                    alert('Dataset minimal harus memiliki 2 baris titik data.');
                }
            }
        });
    });
</script>
@endsection