@extends('layouts.panel')

@section('title', 'Penugasan Piket Toilet')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <p class="text-sm font-semibold text-slate-500">{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</p>
            </div>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Penugasan Piket Toilet Siswa</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.toilet-assignments.template') }}"
               class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition shadow-sm flex items-center gap-1.5">
                <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Unduh Template Excel (.xlsx)</span>
            </a>
            <button type="button" onclick="openImportModal()"
                    class="rounded-xl bg-primary px-4 py-2.5 text-sm font-bold text-white hover:bg-forest transition shadow-sm flex items-center gap-1.5">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                <span>Import dari Excel / CSV</span>
            </button>
            <button type="button" onclick="openManualModal()"
                    class="rounded-xl bg-forest px-4 py-2.5 text-sm font-bold text-white hover:bg-primary transition shadow-sm flex items-center gap-1.5">
                <span>+ Tambah Manual</span>
            </button>
        </div>
    </div>

    {{-- Filter & Statistik --}}
    <div class="mt-6 grid gap-4 lg:grid-cols-[1fr_auto] items-end">
        <form action="{{ route('admin.toilet-assignments.index') }}" method="GET" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="date" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-500">Pilih Tanggal</label>
                <input id="date" name="date" type="date" value="{{ $date }}"
                       onchange="this.form.submit()"
                       class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-bold text-slate-800 shadow-sm focus:border-primary focus:ring-1 focus:ring-primary cursor-pointer">
            </div>

            <div>
                <label for="classroom_id" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-500">Filter Rombel</label>
                <select id="classroom_id" name="classroom_id" onchange="this.form.submit()"
                        class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-800 shadow-sm focus:border-primary focus:ring-1 focus:ring-primary cursor-pointer">
                    <option value="">Semua Rombel</option>
                    @foreach($classrooms as $c)
                        <option value="{{ $c->id }}" @selected(request('classroom_id') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex-1 min-w-[200px]">
                <label for="search" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-500">Cari Siswa / Lokasi</label>
                <input id="search" name="search" type="text" value="{{ request('search') }}" placeholder="Cari nama, NIS, lokasi toilet..."
                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm shadow-sm focus:border-primary focus:ring-1 focus:ring-primary">
            </div>

            <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900 transition">
                Cari
            </button>

            @if(request()->hasAny(['search', 'classroom_id']))
                <a href="{{ route('admin.toilet-assignments.index', ['date' => $date]) }}" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-500 hover:bg-slate-100">
                    Reset
                </a>
            @endif
        </form>

        {{-- Statistik Mini --}}
        <div class="flex items-center gap-3">
            <div class="rounded-xl border border-slate-200 bg-white px-4 py-2 shadow-sm text-center">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Ditugaskan</span>
                <span class="text-lg font-black text-slate-800">{{ $assignments->count() }}</span>
            </div>
            <div class="rounded-xl border border-fern/30 bg-gradient-to-br from-white to-olive/20 px-4 py-2 shadow-sm text-center">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-fern">Sudah Selesai</span>
                <span class="text-lg font-black text-fern">{{ $completedCount }}</span>
            </div>
            <div class="rounded-xl border border-sage/40 bg-gradient-to-br from-white to-sage/15 px-4 py-2 shadow-sm text-center">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-delft">Belum Melaksanakan</span>
                <span class="text-lg font-black text-delft">{{ $pendingCount }}</span>
            </div>
        </div>
    </div>

    {{-- Tabel Daftar Penugasan Piket Toilet --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-slate-700">
                <tr>
                    <th class="px-4 py-3.5 w-12 text-center">No</th>
                    <th class="px-4 py-3.5">Nama Siswa</th>
                    <th class="px-4 py-3.5">NIS</th>
                    <th class="px-4 py-3.5">Rombel</th>
                    <th class="px-4 py-3.5">Rayon</th>
                    <th class="px-4 py-3.5">Lokasi Toilet (Toilet Mana)</th>
                    <th class="px-4 py-3.5">Tugas</th>
                    <th class="px-4 py-3.5">Status Jam 12</th>
                    <th class="px-4 py-3.5 text-center w-28">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($assignments as $index => $item)
                    @php($isDone = $item->attendance && $item->attendance->status === 'present')
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-4 py-3.5 text-center text-slate-400 font-medium">{{ $index + 1 }}</td>
                        <td class="px-4 py-3.5 font-bold text-slate-900">{{ $item->user?->name ?? 'Siswa' }}</td>
                        <td class="px-4 py-3.5 font-semibold text-slate-700">{{ $item->user?->nis ?? '-' }}</td>
                        <td class="px-4 py-3.5">
                            @if($item->user?->classroom)
                                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                    {{ $item->user->classroom->name }}
                                </span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-slate-600">{{ $item->user?->rayon ?? '-' }}</td>
                        <td class="px-4 py-3.5 font-semibold text-primary">
                            {{ $item->toilet_location ?: ($item->floor?->name ?? 'Toilet Sekolah') }}
                        </td>
                        <td class="px-4 py-3.5 text-slate-700">
                            {{ $item->task_detail ?: 'Piket Toilet' }}
                        </td>
                        <td class="px-4 py-3.5">
                            @if($isDone)
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-800">
                                    <span>✓</span> Sudah Membersihkan
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800">
                                    <span>•</span> Belum Melaksanakan
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <form action="{{ route('admin.toilet-assignments.destroy', $item) }}" method="POST"
                                  onsubmit="return confirm('Hapus penugasan piket toilet untuk {{ $item->user?->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg text-xs font-semibold text-red-600 hover:text-red-800 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-12 text-center text-slate-400">
                            Belum ada penugasan piket toilet untuk tanggal {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}.<br>
                            <span class="text-xs text-slate-400">Gunakan tombol "Import dari Excel / CSV" atau "+ Tambah Manual" di atas untuk menugaskan siswa.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    {{-- MODAL IMPORT EXCEL / CSV --}}
    <div id="import-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm p-4 flex items-center justify-center">
        <div class="relative w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl transition">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-900">Import Penugasan Piket Toilet</h3>
                <button type="button" onclick="closeImportModal()" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>

            <form action="{{ route('admin.toilet-assignments.import') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                <input type="hidden" name="assignment_date" value="{{ $date }}">

                <div>
                    <label for="import_file" class="block text-sm font-semibold text-slate-700 mb-1">Berkas Excel / CSV (.xlsx, .csv, .txt) *</label>
                    <input id="import_file" name="file" type="file" accept=".xlsx,.csv,.txt" required
                           class="w-full rounded-xl border border-dashed border-slate-300 bg-slate-50 p-3 text-sm text-slate-600 focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeImportModal()" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-primary px-5 py-2.5 text-sm font-bold text-white shadow hover:bg-forest transition">
                        Unggah dan Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL TAMBAH MANUAL --}}
    <div id="manual-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm p-4 flex items-center justify-center">
        <div class="relative w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl transition">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-900">Tambah Penugasan Piket Toilet Manual</h3>
                <button type="button" onclick="closeManualModal()" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>

            <form action="{{ route('admin.toilet-assignments.manual') }}" method="POST" class="mt-4 space-y-4">
                @csrf

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="manual_date" class="block text-sm font-semibold text-slate-700 mb-1">Tanggal *</label>
                        <input id="manual_date" name="assignment_date" type="date" value="{{ $date }}" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>
                    <div>
                        <label for="manual_nis" class="block text-sm font-semibold text-slate-700 mb-1">NIS Siswa *</label>
                        <input id="manual_nis" name="nis" type="text" maxlength="20" required placeholder="Contoh: 12511074"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="manual_nama" class="block text-sm font-semibold text-slate-700 mb-1">Nama Siswa</label>
                        <input id="manual_nama" name="nama" type="text" placeholder="Contoh: abdul"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>
                    <div>
                        <label for="manual_classroom" class="block text-sm font-semibold text-slate-700 mb-1">Rombel</label>
                        <select id="manual_classroom" name="classroom_id"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                            <option value="">Pilih Rombel (opsional)</option>
                            @foreach($classrooms as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="manual_rayon" class="block text-sm font-semibold text-slate-700 mb-1">Rayon</label>
                        <input id="manual_rayon" name="rayon" type="text" placeholder="Contoh: Ciawi-5"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>
                    <div>
                        <label for="manual_location" class="block text-sm font-semibold text-slate-700 mb-1">Toilet Mana *</label>
                        <input id="manual_location" name="toilet_location" type="text" required placeholder="Contoh: toilet mewah no 3"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>
                </div>

                <div>
                    <label for="manual_task" class="block text-sm font-semibold text-slate-700 mb-1">Tugas *</label>
                    <input id="manual_task" name="task_detail" type="text" placeholder="Contoh: tugas a"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeManualModal()" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-primary px-5 py-2.5 text-sm font-bold text-white shadow hover:bg-forest transition">
                        Simpan Penugasan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openImportModal() {
            document.getElementById('import-modal').classList.remove('hidden');
        }
        function closeImportModal() {
            document.getElementById('import-modal').classList.add('hidden');
        }
        function openManualModal() {
            document.getElementById('manual-modal').classList.remove('hidden');
        }
        function closeManualModal() {
            document.getElementById('manual-modal').classList.add('hidden');
        }
    </script>
@endsection
