@extends('layouts.app')

@section('title', 'Daftar Peralatan — Katalog Peralatan Kantor')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-white">Daftar Peralatan</h1>
            <p class="mt-1 text-sm text-muted">
                Data dimuat melalui request HTTP ke
                <code class="rounded bg-slate-800/80 px-1.5 py-0.5 font-mono text-[0.78rem] text-emerald-300">GET
                    /api/equipment</code>
                <span aria-live="polite" id="item-count" class="text-muted"></span>
            </p>
        </div>

        @can('create', App\Models\Equipment::class)
            <a href="{{ route('equipment.create') }}" class="btn btn-accent self-start sm:self-auto">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Tambah Peralatan
            </a>
        @endcan
    </div>

    <div id="list-region" aria-live="polite" aria-busy="true">
        {{-- Loading skeleton --}}
        <div id="state-loading" class="card overflow-hidden p-1">
            <div class="hidden gap-4 px-5 py-4 md:flex" aria-hidden="true">
                <div class="skeleton h-4 w-24"></div>
                <div class="skeleton h-4 flex-1"></div>
                <div class="skeleton h-4 w-32"></div>
                <div class="skeleton h-4 w-20"></div>
                <div class="skeleton h-4 w-24"></div>
            </div>
            @foreach ([1, 2, 3] as $i)
                <div class="flex flex-col gap-2 border-t border-white/5 px-5 py-4 md:flex-row md:items-center md:gap-4"
                    aria-hidden="true">
                    <div class="skeleton h-4 w-24"></div>
                    <div class="skeleton h-4 flex-1"></div>
                    <div class="skeleton h-4 w-32"></div>
                    <div class="skeleton h-5 w-20 rounded-full"></div>
                    <div class="skeleton hidden h-4 w-24 md:block"></div>
                </div>
            @endforeach
            <p class="px-5 py-4 text-sm text-muted">Memuat data peralatan…</p>
        </div>

        {{-- Error load --}}
        <div id="state-error" class="card hidden p-8 text-center" role="alert">
            <span class="mx-auto mb-4 flex size-12 items-center justify-center rounded-full bg-red-500/15 text-red-300"
                aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 9v4M12 17h.01" />
                    <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                </svg>
            </span>
            <h2 class="text-lg font-semibold text-white">Data gagal dimuat</h2>
            <p class="mx-auto mt-1.5 max-w-md text-sm text-muted" id="error-detail">
                Terjadi kesalahan saat menghubungi server. Periksa koneksi atau coba lagi.
            </p>
            <button type="button" class="btn btn-ghost mx-auto mt-5" id="btn-retry">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12a9 9 0 1 1-2.64-6.36" />
                    <polyline points="21 3 21 9 15 9" />
                </svg>
                Coba lagi
            </button>
        </div>

        {{-- Empty state --}}
        <div id="state-empty" class="card hidden p-10 text-center">
            <span class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bg-slate-800/80 text-slate-400"
                aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7h18v13H3z" />
                    <path d="M3 7l2-4h14l2 4" />
                    <path d="M9 12h6" />
                </svg>
            </span>
            <h2 class="text-lg font-semibold text-white">Belum ada data peralatan</h2>
            <p class="mx-auto mt-1.5 max-w-md text-sm text-muted">
                Katalog masih kosong.
                @can('create', App\Models\Equipment::class)
                    Tambahkan peralatan pertama untuk mulai mengisi daftar.
                @else
                    Hubungi admin untuk menambahkan peralatan.
                @endcan
            </p>
            @can('create', App\Models\Equipment::class)
                <a href="{{ route('equipment.create') }}" class="btn btn-accent mx-auto mt-5">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    Tambah Peralatan
                </a>
            @endcan
        </div>

        {{-- Data: tabel (desktop) --}}
        <div id="state-data" class="card hidden overflow-hidden">
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/10 bg-slate-900/50 text-xs uppercase tracking-wider text-muted">
                            <th scope="col" class="px-5 py-3.5 font-semibold">Kode</th>
                            <th scope="col" class="px-5 py-3.5 font-semibold">Nama Peralatan</th>
                            <th scope="col" class="px-5 py-3.5 font-semibold">Kategori</th>
                            <th scope="col" class="px-5 py-3.5 font-semibold">Status</th>
                            <th scope="col" class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="table-body" class="divide-y divide-white/5"></tbody>
                </table>
            </div>

            {{-- Data: kartu (mobile) --}}
            <div id="card-list" class="divide-y divide-white/5 md:hidden"></div>
        </div>
    </div>

    {{-- Modal konfirmasi hapus --}}
    <div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog"
        aria-modal="true" aria-labelledby="delete-title">
        <div class="modal-backdrop absolute inset-0" data-modal-close></div>
        <div class="card relative w-full max-w-sm p-6 fade-in">
            <h2 id="delete-title" class="text-lg font-semibold text-white">Hapus peralatan?</h2>
            <p class="mt-2 text-sm text-muted">
                Data <span id="delete-target" class="font-medium text-slate-200"></span> akan dihapus permanen dari
                katalog. Tindakan ini tidak bisa dibatalkan.
            </p>
            <form method="POST" id="delete-form" action="">
                @csrf
                @method('DELETE')
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" class="btn btn-ghost" data-modal-close>Batal</button>
                    <button type="submit" class="btn btn-danger-solid">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="3 6 5 6 21 6" />
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                        </svg>
                        Ya, hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const API_URL = @json(route('api.equipment.index'));
            const EDIT_BASE = @json(url('/equipment'));
            const CAN_MANAGE = @js(! $isViewer);

            const region = document.getElementById('list-region');
            const stateLoading = document.getElementById('state-loading');
            const stateError = document.getElementById('state-error');
            const stateEmpty = document.getElementById('state-empty');
            const stateData = document.getElementById('state-data');
            const tableBody = document.getElementById('table-body');
            const cardList = document.getElementById('card-list');
            const itemCount = document.getElementById('item-count');
            const errorDetail = document.getElementById('error-detail');

            const modal = document.getElementById('delete-modal');
            const deleteForm = document.getElementById('delete-form');
            const deleteTarget = document.getElementById('delete-target');

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function show(state) {
                stateLoading.classList.toggle('hidden', state !== 'loading');
                stateError.classList.toggle('hidden', state !== 'error');
                stateEmpty.classList.toggle('hidden', state !== 'empty');
                stateData.classList.toggle('hidden', state !== 'data');
                region.setAttribute('aria-busy', state === 'loading' ? 'true' : 'false');
            }

            function badge(status) {
                const aktif = status === 'aktif';
                return '<span class="badge ' + (aktif ? 'badge-aktif' : 'badge-nonaktif') + '">' +
                    (aktif ? 'Aktif' : 'Nonaktif') + '</span>';
            }

            function actions(item) {
                if (!CAN_MANAGE) {
                    return '<span class="text-xs text-muted/70">—</span>';
                }
                const editHref = EDIT_BASE + '/' + item.id + '/edit';
                return '' +
                    '<a href="' + editHref + '" class="btn btn-ghost btn-sm" aria-label="Ubah ' +
                    escapeHtml(item.name) + '">' +
                    '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" ' +
                    'stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
                    '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>' +
                    '</svg>Ubah</a>' +
                    '<button type="button" class="btn btn-danger btn-sm ml-2" data-delete-id="' + item.id + '" ' +
                    'data-delete-name="' + escapeHtml(item.code + ' — ' + item.name) + '" ' +
                    'aria-label="Hapus ' + escapeHtml(item.name) + '">' +
                    '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" ' +
                    'stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
                    '<polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/>' +
                    '</svg>Hapus</button>';
            }

            function render(items) {
                if (!items.length) {
                    show('empty');
                    itemCount.textContent = '';
                    return;
                }

                itemCount.textContent = ' — ' + items.length + ' data ditampilkan';

                tableBody.innerHTML = items.map(function(item) {
                    return '<tr class="data-row">' +
                        '<td class="px-5 py-4 font-mono text-[0.85rem] font-semibold text-emerald-300">' +
                        escapeHtml(item.code) + '</td>' +
                        '<td class="px-5 py-4 font-medium text-white">' + escapeHtml(item.name) + '</td>' +
                        '<td class="px-5 py-4 text-slate-400">' + escapeHtml(item.category ?? '—') + '</td>' +
                        '<td class="px-5 py-4">' + badge(item.status) + '</td>' +
                        '<td class="whitespace-nowrap px-5 py-4 text-right">' + actions(item) + '</td>' +
                        '</tr>';
                }).join('');

                cardList.innerHTML = items.map(function(item) {
                    return '<div class="p-4">' +
                        '<div class="flex items-start justify-between gap-3">' +
                        '<div class="min-w-0">' +
                        '<p class="font-mono text-[0.82rem] font-semibold text-emerald-300">' +
                        escapeHtml(item.code) + '</p>' +
                        '<p class="mt-0.5 truncate font-medium text-white">' + escapeHtml(item.name) + '</p>' +
                        '<p class="mt-0.5 text-sm text-slate-400">' + escapeHtml(item.category ?? '—') + '</p>' +
                        '</div>' +
                        badge(item.status) +
                        '</div>' +
                        (CAN_MANAGE ?
                            '<div class="mt-3 flex gap-2">' +
                            '<a href="' + EDIT_BASE + '/' + item.id + '/edit" class="btn btn-ghost btn-sm flex-1">Ubah</a>' +
                            '<button type="button" class="btn btn-danger btn-sm flex-1" data-delete-id="' + item.id +
                            '" data-delete-name="' + escapeHtml(item.code + ' — ' + item.name) + '">Hapus</button>' +
                            '</div>' : '') +
                        '</div>';
                }).join('');

                show('data');
            }

            async function load() {
                show('loading');
                try {
                    const response = await fetch(API_URL, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    });

                    if (response.status === 401) {
                        window.location.href = @json(route('login'));
                        return;
                    }

                    if (!response.ok) {
                        throw new Error('Server merespons dengan status ' + response.status + '.');
                    }

                    const payload = await response.json();
                    render(Array.isArray(payload) ? payload : (payload.data ?? []));
                } catch (error) {
                    errorDetail.textContent = error && error.message ?
                        error.message + ' Pastikan server berjalan, lalu muat ulang halaman.' :
                        'Terjadi kesalahan saat menghubungi server.';
                    show('error');
                }
            }

            function openModal(id, name) {
                deleteForm.action = EDIT_BASE + '/' + id;
                deleteTarget.textContent = name;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
                modal.querySelector('[type="submit"]').focus();
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = '';
                deleteForm.action = '';
            }

            document.addEventListener('click', function(event) {
                const trigger = event.target.closest('[data-delete-id]');
                if (trigger) {
                    openModal(trigger.getAttribute('data-delete-id'), trigger.getAttribute('data-delete-name'));
                    return;
                }
                if (event.target.closest('[data-modal-close]')) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });

            document.getElementById('btn-retry').addEventListener('click', load);

            load();
        })();
    </script>
@endpush
