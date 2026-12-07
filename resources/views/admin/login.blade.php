@extends('layouts.app')

@section('title', 'Login Pengelola — Janti Park Directory')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-slate-100 p-4">
    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
        <div class="mb-6 text-center">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-sky-600 text-white shadow-sm">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <h1 class="text-xl font-bold text-slate-900">Login Pengelola</h1>
            <p class="mt-1 text-xs text-slate-500">Masuk untuk mengelola fasilitas &amp; titik koordinat denah</p>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="admin@jantipark.com"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20">
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-700">Password</label>
                <input type="password" name="password" required
                    placeholder="••••••••"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20">
            </div>

            <button type="submit"
                class="w-full rounded-xl bg-sky-600 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-700">
                Masuk ke Panel Admin
            </button>
        </form>

        <div class="mt-5 rounded-xl bg-slate-50 p-3 text-xs text-slate-500">
            <span class="font-semibold text-slate-700">Akun Demo Seeder:</span>
            <br>Email: <code>admin@jantipark.com</code> &middot; Pass: <code>jantipark123</code>
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('directory.index') }}" class="text-xs font-medium text-sky-600 hover:underline">
                &larr; Kembali ke Denah Publik
            </a>
        </div>
    </div>
</div>
@endsection
