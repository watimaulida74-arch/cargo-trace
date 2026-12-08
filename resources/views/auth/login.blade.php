@extends('layouts.app')

@section('title', 'Sign In - CargoTrace')

@section('content')
<div class="max-w-5xl mx-auto my-8 bg-white rounded-3xl shadow-xl border border-slate-200/80 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
    <!-- Left Maritime Ship Visual Showcase -->
    <div class="lg:col-span-6 relative min-h-[300px] bg-slate-900 text-white flex flex-col justify-between p-8 overflow-hidden">
        <img src="{{ asset('images/cargo-ship-hero.jpg') }}" alt="CargoTrace Container Ship"
             class="absolute inset-0 w-full h-full object-cover object-center opacity-85">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/75 to-slate-950/60"></div>

        <div class="relative z-10 flex items-center gap-3">
            <div class="w-11 h-11 bg-sky-600/90 text-white rounded-2xl flex items-center justify-center shadow-lg border border-sky-400/30">
                <i class="fa-solid fa-ship text-xl"></i>
            </div>
            <div>
                <div class="text-xl font-black tracking-tight">CargoTrace</div>
                <div class="text-[10px] font-mono text-sky-300 uppercase tracking-wider">Global Shipment Visibility</div>
            </div>
        </div>

        <div class="relative z-10 space-y-3 mt-8">
            <h2 class="text-2xl font-black leading-snug">
                Pantau Pengiriman Kapal &amp; Kontainer Lintas Samudra
            </h2>
            <p class="text-xs text-slate-200 leading-relaxed">
                Platform pelacakan pengiriman internasional untuk memantau rute kapal pada peta GIS, menghitung estimasi waktu kedatangan (ETA), dan mengelola kendala pengiriman.
            </p>
        </div>
    </div>

    <!-- Right Sign In Form -->
    <div class="lg:col-span-6 p-8 flex flex-col justify-center">
        <div class="mb-6">
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Sign In to CargoTrace</h1>
            <p class="text-xs text-slate-500 mt-1">Access global shipment visibility and operational tracking</p>
        </div>

    <!-- Quick Role Fill Demo Buttons -->
    <div class="mb-6 p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
        <div class="font-bold text-slate-700 mb-2 flex items-center gap-1.5">
            <i class="fa-solid fa-bolt text-amber-500"></i> Quick Fill Demo Accounts:
        </div>
        <div class="grid grid-cols-3 gap-2">
            <button type="button" onclick="fillLogin('admin@cargotrace.com')" class="px-2 py-1.5 rounded bg-rose-100 hover:bg-rose-200 text-rose-800 font-bold transition text-center">
                Admin
            </button>
            <button type="button" onclick="fillLogin('operator@cargotrace.com')" class="px-2 py-1.5 rounded bg-amber-100 hover:bg-amber-200 text-amber-800 font-bold transition text-center">
                Operator
            </button>
            <button type="button" onclick="fillLogin('customer1@cargotrace.com')" class="px-2 py-1.5 rounded bg-emerald-100 hover:bg-emerald-200 text-emerald-800 font-bold transition text-center">
                Customer
            </button>
        </div>
    </div>

    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Email Address</label>
            <input type="email" name="email" id="email" required value="{{ old('email', 'admin@cargotrace.com') }}"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none transition">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Password</label>
            <input type="password" name="password" id="password" required value="password123"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none transition">
        </div>

        <div class="flex items-center justify-between text-xs">
            <label class="flex items-center gap-2 text-slate-600 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded text-sky-600 focus:ring-sky-500">
                Remember me
            </label>
            <a href="{{ route('register') }}" class="text-sky-600 hover:underline font-semibold">Need an account?</a>
        </div>

        <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-sky-600 to-blue-700 hover:from-sky-500 hover:to-blue-600 text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-right-to-bracket"></i> Sign In
        </button>
    </form>
    </div>
</div>

<script>
    function fillLogin(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password123';
    }
</script>
@endsection
