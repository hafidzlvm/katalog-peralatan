@extends('layouts.app')

@section('title', 'Masuk — Katalog Peralatan Kantor')

@section('content')
    <div class="mx-auto flex max-w-md flex-col gap-6 pt-6">
        <div class="text-center">
            <span class="brand-mark mx-auto mb-4 !h-14 !w-14 !rounded-2xl" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7h18v13H3z" />
                    <path d="M3 7l2-4h14l2 4" />
                    <path d="M9 12h6" />
                </svg>
            </span>
            <h1 class="text-2xl font-semibold tracking-tight text-white">Masuk ke akun Anda</h1>
            <p class="mt-1.5 text-sm text-muted">Gunakan akun uji yang terdaftar untuk membuka katalog.</p>
        </div>

        <div class="card p-6">
            @if ($errors->any())
                <div class="alert alert-error mb-5" role="alert" tabindex="-1" id="error-summary">
                    <p class="mb-1.5 font-semibold">Gagal masuk</p>
                    <ul class="list-inside list-disc space-y-0.5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="field-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="input" placeholder="admin@tes.test" autocomplete="username" required
                        autofocus aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                    @error('email')
                        <p class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="field-label">Password</label>
                    <input type="password" id="password" name="password" class="input"
                        placeholder="••••••••" autocomplete="current-password" required
                        aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
                    @error('password')
                        <p class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex cursor-pointer items-center gap-2 text-sm text-muted">
                    <input type="checkbox" name="remember" value="1"
                        class="size-4 cursor-pointer rounded border-slate-500 bg-slate-900 accent-green-500">
                    Biarkan saya tetap masuk
                </label>

                <button type="submit" class="btn btn-accent w-full">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                        <polyline points="10 17 15 12 10 7" />
                        <line x1="15" y1="12" x2="3" y2="12" />
                    </svg>
                    Masuk
                </button>
            </form>
        </div>

        <div class="alert alert-info text-sm">
            <p class="mb-1.5 font-semibold">Akun uji (dari seeder)</p>
            <ul class="space-y-1 font-mono text-[0.8rem]">
                <li class="flex items-center justify-between gap-2">
                    <span>admin@tes.test</span>
                    <span class="badge badge-role-admin">Admin</span>
                </li>
                <li class="flex items-center justify-between gap-2">
                    <span>viewer@tes.test</span>
                    <span class="badge badge-role">Viewer</span>
                </li>
            </ul>
            <p class="mt-1.5 text-xs text-muted">Password kedua akun: <span class="font-mono">password</span></p>
        </div>
    </div>
@endsection
