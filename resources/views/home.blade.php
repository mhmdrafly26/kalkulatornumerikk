@extends('layouts.app')
@section('content')
<div class="text-center py-20 px-4">
    <div class="inline-block mb-6 px-4 py-1.5 rounded-full border border-primary/30 bg-primary/10 text-primary text-sm font-semibold tracking-wide backdrop-blur-md">
        Kalkulator Numerik 
    </div>
    <h1 class="text-5xl font-extrabold tracking-tight text-white sm:text-7xl mb-6">
        Hitung Metode <br/>
        <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary via-blue-400 to-secondary">Numerik</span>
    </h1>
    <p class="mt-4 max-w-2xl text-lg text-slate-400 mx-auto leading-relaxed">
        Nggak perlu pusing ngitung manual lagi. Beresin tugas atau hitungan rumitmu di sini. Tinggal masukin angkanya, hasil dan cara hitungnya langsung muncul guys anjayy mantap pisan
    </p>

    <div class="mt-20 grid gap-8 md:grid-cols-2 max-w-4xl mx-auto">
        <!-- Simpson Card -->
        <a href="{{ route('simpson.index') }}" class="group glass-panel rounded-3xl p-8 hover:bg-white/10 transition-all duration-300 transform hover:-translate-y-2 text-left relative overflow-hidden border border-white/10 hover:border-primary/50 shadow-2xl">
            <div class="absolute -top-16 -right-16 w-32 h-32 bg-primary/20 rounded-full blur-3xl group-hover:bg-primary/40 transition-all"></div>
            <div class="relative z-10">
                <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-primary to-blue-600 flex items-center justify-center mb-6 shadow-lg shadow-primary/30 group-hover:scale-110 transition-transform">
                    <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-white mb-3">Aturan Simpson 1/3</h3>
                <p class="text-slate-400 mb-6 text-sm leading-relaxed">Aproksimasi integral tentu dari suatu fungsi matematika dengan kepresisian tinggi menggunakan polinomial kuadratik.</p>
                <div class="flex items-center text-primary font-semibold text-sm gap-2 group-hover:gap-3 transition-all">
                    Buka Kalkulator <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </div>
            </div>
        </a>

        <!-- Selisih Mundur Card -->
        <a href="{{ route('selisih-mundur.index') }}" class="group glass-panel rounded-3xl p-8 hover:bg-white/10 transition-all duration-300 transform hover:-translate-y-2 text-left relative overflow-hidden border border-white/10 hover:border-secondary/50 shadow-2xl">
            <div class="absolute -top-16 -right-16 w-32 h-32 bg-secondary/20 rounded-full blur-3xl group-hover:bg-secondary/40 transition-all"></div>
            <div class="relative z-10">
                <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-secondary to-purple-600 flex items-center justify-center mb-6 shadow-lg shadow-secondary/30 group-hover:scale-110 transition-transform">
                    <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-white mb-3">Metode Selisih Mundur</h3>
                <p class="text-slate-400 mb-6 text-sm leading-relaxed">Hitung turunan numerik dari kumpulan data diskrit menggunakan tabel beda hingga mundur (Backward Difference).</p>
                <div class="flex items-center text-secondary font-semibold text-sm gap-2 group-hover:gap-3 transition-all">
                    Buka Kalkulator <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection