@extends('layouts.app')

@section('title', 'Register - CargoTrace')

@section('content')
<div class="max-w-md mx-auto my-10 bg-white rounded-2xl shadow-sm border border-slate-200/80 p-8">
    <div class="text-center mb-6">
        <h1 class="text-2xl font-black text-slate-800 tracking-tight">Create an Account</h1>
        <p class="text-xs text-slate-500 mt-1">Join CargoTrace Global Logistics Tracking Network</p>
    </div>

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Full Name</label>
            <input type="text" name="name" required value="{{ old('name') }}"
                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Company / Organization</label>
            <input type="text" name="company_name" value="{{ old('company_name') }}"
                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Email Address</label>
            <input type="email" name="email" required value="{{ old('email') }}"
                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Account Role</label>
            <select name="role" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Customer (View own shipments)</option>
                <option value="operator" {{ old('role') == 'operator' ? 'selected' : '' }}>Logistics Operator (Manage shipments &amp; tracking)</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator (System oversight &amp; audit)</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Password</label>
            <input type="password" name="password" required
                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Confirm Password</label>
            <input type="password" name="password_confirmation" required
                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
        </div>

        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold text-sm shadow transition mt-2">
            Register Account
        </button>

        <div class="text-center text-xs text-slate-500 pt-2">
            Already have an account? <a href="{{ route('login') }}" class="text-sky-600 font-bold hover:underline">Sign In</a>
        </div>
    </form>
</div>
@endsection
