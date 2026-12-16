@extends('layouts.app')

@section('title', ($equipment ? 'Ubah Peralatan' : 'Tambah Peralatan') . ' — Katalog Peralatan Kantor')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('equipment.index') }}"
                class="mb-3 inline-flex items-center gap-1.5 text-sm text-muted transition hover:text-white">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m12 19-7-7 7-7" />
                    <path d="M19 12H5" />
                </svg>
                Kembali ke daftar
            </a>
            <h1 class="text-2xl font-semibold tracking-tight text-white">
                {{ $equipment ? 'Ubah Peralatan' : 'Tambah Peralatan' }}
            </h1>
            <p class="mt-1 text-sm text-muted">
                {{ $equipment ? 'Perbarui detail peralatan di bawah ini.' : 'Lengkapi form berikut untuk menambahkan peralatan baru ke katalog.' }}
            </p>
        </div>

        <div class="card p-6">
            @if ($errors->any())
                <div class="alert alert-error mb-6" role="alert" tabindex="-1" id="error-summary">
                    <p class="mb-1.5 font-semibold">Formulir belum bisa disimpan</p>
                    <ul class="list-inside list-disc space-y-0.5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                action="{{ $equipment ? route('equipment.update', $equipment) : route('equipment.store') }}"
                class="space-y-5" novalidate>
                @csrf
                @if ($equipment)
                    @method('PUT')
                @endif

                {{-- Kode --}}
                <div>
                    <label for="code" class="field-label">
                        Kode Peralatan <span class="text-red-400" aria-hidden="true">*</span>
                    </label>
                    <input type="text" id="code" name="code" value="{{ old('code', $equipment?->code) }}"
                        class="input font-mono uppercase" placeholder="PKT-001" required maxlength="50"
                        aria-describedby="code-hint" aria-invalid="{{ $errors->has('code') ? 'true' : 'false' }}">
                    <p class="field-hint" id="code-hint">Harus unik — contoh: PKT-001.</p>
                    @error('code')
                        <p class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama --}}
                <div>
                    <label for="name" class="field-label">
                        Nama Peralatan <span class="text-red-400" aria-hidden="true">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $equipment?->name) }}"
                        class="input" placeholder="Kursi Kantor Ergonomis" required maxlength="255"
                        aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}">
                    @error('name')
                        <p class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div>
                    <label for="category_id" class="field-label">
                        Kategori <span class="text-red-400" aria-hidden="true">*</span>
                    </label>
                    <select id="category_id" name="category_id" class="input" required
                        aria-invalid="{{ $errors->has('category_id') ? 'true' : 'false' }}">
                        <option value="" disabled
                            @selected(!old('category_id', $equipment?->category_id))>Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $equipment?->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <fieldset>
                    <legend class="field-label">
                        Status <span class="text-red-400" aria-hidden="true">*</span>
                    </legend>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $value => $label)
                            <label
                                class="flex cursor-pointer items-center gap-2.5 rounded-xl border px-4 py-3 text-sm transition
                                    {{ old('status', $equipment?->status ?? 'aktif') === $value
                                        ? 'border-emerald-500/60 bg-emerald-500/10 text-white'
                                        : 'border-white/10 bg-slate-900/40 text-slate-300 hover:border-white/25' }}">
                                <input type="radio" name="status" value="{{ $value }}"
                                    @checked(old('status', $equipment?->status ?? 'aktif') === $value)
                                    class="size-4 cursor-pointer accent-green-500">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                    @error('status')
                        <p class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="flex flex-col-reverse gap-3 border-t border-white/10 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('equipment.index') }}" class="btn btn-ghost">Batal</a>
                    <button type="submit" class="btn btn-accent">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        {{ $equipment ? 'Simpan Perubahan' : 'Simpan Peralatan' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var summary = document.getElementById('error-summary');
            if (summary) {
                summary.focus();
            }
        });
    </script>
@endpush
