@extends('layouts.panel')

@section('title', 'Penugasan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-slate-900">Penugasan Siswa</h1>
    </div>

    <div class="mt-6 flex flex-wrap items-end justify-between gap-4">
        <form action="{{ route('admin.assignments.index') }}" method="GET">
            <label for="semester_id" class="mb-1 block text-sm font-semibold text-slate-700">Semester</label>
            <select id="semester_id" name="semester_id" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm shadow-sm cursor-pointer focus:border-primary focus:ring-1 focus:ring-primary" onchange="this.form.submit()">
                @foreach($semesters as $semester)
                    <option value="{{ $semester->id }}" @selected($currentSemester?->id === $semester->id)>
                        {{ $semester->label }}
                    </option>
                @endforeach
            </select>
        </form>

    </div>

    <section class="mt-6">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Rombel yang bertugas</h2>
                @if($currentSemester)
                    <p class="text-sm text-slate-600">Semester {{ $currentSemester->label }}</p>
                @endif
            </div>

            @if($currentSemester)
                <button type="button" onclick="openClassroomScheduleModal()"
                        class="rounded-xl bg-primary px-4 py-2.5 text-sm font-bold text-white shadow hover:bg-forest transition flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tugaskan Rombel Baru</span>
                </button>
            @endif
        </div>
        <div class="grid gap-4 xl:grid-cols-2">
            @forelse($classroomCards as $classroom)
                @php
                    $cleaningCount = $classroom->users->filter(fn ($student) => $student->semesterAssignments->first()?->assignment_type === 'cleaning')->count();
                    $canteenCount = $classroom->users->filter(fn ($student) => $student->semesterAssignments->first()?->assignment_type === 'canteen')->count();
                @endphp
                <article class="rounded-xl border border-slate-200 bg-white p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">{{ $classroom->name }}</h3>
                            <p class="mt-1 text-sm text-slate-600">
                                {{ $classroom->users->count() }} siswa · {{ $cleaningCount }} kebersihan · {{ $canteenCount }} kantin
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button"
                                    onclick="openStudentModal({{ $classroom->id }}, '{{ $classroom->name }}')"
                                    class="rounded-lg bg-forest px-3 py-2 text-sm font-semibold text-white hover:bg-primary transition shadow-sm flex items-center gap-1"
                                    title="Tambah data siswa manual tanpa import excel">
                                <span>+ Siswa</span>
                            </button>
                            @if($currentSemester)
                                <a href="{{ route('admin.assignments.export-students', [
                                    'classroom_id' => $classroom->id,
                                    'semester_id' => $currentSemester->id,
                                ]) }}" class="rounded-lg border border-primary px-3 py-2 text-sm font-semibold text-primary">
                                    Ekspor Excel
                                </a>
                                <a href="{{ route('admin.assignments.import.create', [
                                    'classroom_id' => $classroom->id,
                                    'semester_id' => $currentSemester->id,
                                    'assignment_type' => 'cleaning',
                                ]) }}" class="rounded-lg bg-primary px-3 py-2 text-sm font-semibold text-white">
                                    Unggah Kebersihan
                                </a>
                                <a href="{{ route('admin.assignments.import.create', [
                                    'classroom_id' => $classroom->id,
                                    'semester_id' => $currentSemester->id,
                                    'assignment_type' => 'canteen',
                                ]) }}" class="rounded-lg border border-primary px-3 py-2 text-sm font-semibold text-primary">
                                    Unggah Petugas Kantin
                                </a>
                            @endif
                            <form action="{{ route('admin.classrooms.destroy', $classroom) }}" method="POST"
                                  onsubmit="return confirm('Hapus rombel \'{{ $classroom->name }}\'? Siswa di dalamnya akan dilepas dari rombel.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-600 hover:text-white transition" title="Hapus rombel ini">
                                    Hapus Rombel
                                </button>
                            </form>
                        </div>
                    </div>

                    <details class="mt-4">
                        <summary class="cursor-pointer text-sm font-semibold text-primary">
                            Detail siswa ({{ $classroom->users->count() }})
                        </summary>
                        <div class="mt-3 overflow-x-auto rounded-lg border border-slate-200">
                            <table class="min-w-full text-left text-sm">
                                <thead class="border-b border-slate-200 bg-slate-50">
                                    <tr>
                                        <th class="px-3 py-2">Nama siswa</th>
                                        <th class="px-3 py-2">NIS</th>
                                        <th class="px-3 py-2">Penugasan</th>
                                        <th class="px-3 py-2">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($classroom->users as $student)
                                        @php($assignment = $student->semesterAssignments->first())
                                        <tr class="border-b border-slate-100 last:border-0">
                                            <td class="px-3 py-2">{{ $student->name }}</td>
                                            <td class="px-3 py-2">{{ $student->nis ?? '-' }}</td>
                                            <td class="px-3 py-2">{{ $assignment?->type_label ?? 'Belum ditentukan' }}</td>
                                            <td class="px-3 py-2">
                                                <div class="flex items-center gap-3">
                                                    <button type="button"
                                                            onclick="openStudentEditModal(this)"
                                                            data-update-url="{{ route('admin.students.update', $student) }}"
                                                            data-name="{{ $student->name }}"
                                                            data-nis="{{ $student->nis }}"
                                                            data-rayon="{{ $student->rayon }}"
                                                            data-email="{{ $student->email }}"
                                                            data-assignment-type="{{ $assignment?->assignment_type }}"
                                                            class="text-xs font-semibold text-primary hover:underline">
                                                        Edit Siswa
                                                    </button>
                                                    <form action="{{ route('admin.students.destroy', $student) }}" method="POST"
                                                          onsubmit="return confirm('Hapus data siswa \'{{ $student->name }}\' secara permanen dari sistem?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus Siswa</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="px-3 py-6 text-center text-slate-500">Belum ada data siswa di rombel ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </details>
                </article>
            @empty
                <p class="rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-600 xl:col-span-2">
                    Belum ada rombel yang terjadwal pada semester ini. Buat jadwal rombel terlebih dahulu.
                </p>
            @endforelse
        </div>
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="font-bold text-slate-900">Buat Jadwal Rombel</h2>
        <form action="{{ route('admin.assignments.schedule') }}" method="POST" class="mt-4 grid gap-3 md:grid-cols-[1fr_1fr_1fr_auto]">
            @csrf
            <div>
                <label for="schedule_classroom_id" class="mb-1 block text-sm font-semibold">Rombel kelas 10</label>
                <select id="schedule_classroom_id" name="classroom_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    @foreach($gradeTenClassrooms as $classroom)
                        <option value="{{ $classroom->id }}">{{ $classroom->name }} ({{ $classroom->users_count }} siswa)</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="schedule_semester_id" class="mb-1 block text-sm font-semibold">Semester</label>
                <select id="schedule_semester_id" name="semester_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    @foreach($semesters as $semester)
                        <option value="{{ $semester->id }}" @selected($semester->id === $currentSemester?->id)>{{ $semester->label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="schedule_first_date" class="mb-1 block text-sm font-semibold">Tanggal pertama</label>
                <input id="schedule_first_date" name="first_date" type="date" value="{{ today()->toDateString() }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <button type="submit" class="self-end rounded-lg bg-primary px-4 py-2 font-semibold text-white">Buat Jadwal</button>
        </form>
    </section>

    {{-- Kelola Seluruh Data Rombel Kelas 10 --}}
    <section class="mt-6 rounded-xl border border-slate-200 bg-white p-5">
        <details class="group">
            <summary class="flex cursor-pointer items-center justify-between font-bold text-slate-900">
                <span class="flex items-center gap-2">
                    <span>Kelola Semua Rombel Kelas 10</span>
                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">
                        {{ $gradeTenClassrooms->count() }} Rombel
                    </span>
                </span>
                <span class="text-xs text-primary group-open:rotate-180 transition-transform">&darr;</span>
            </summary>

            <div class="mt-4">
                {{-- Form Tambah Rombel Baru --}}
                <div class="mb-4 rounded-lg border border-sage/40 bg-gradient-to-r from-sage/15 via-white to-olive/15 p-3.5">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">+ Tambah Rombel Kelas 10 Baru</h3>
                    <form action="{{ route('admin.classrooms.store') }}" method="POST" class="mt-2 flex flex-wrap gap-2">
                        @csrf
                        <input type="hidden" name="grade_level" value="10">
                        <input name="name" type="text" required placeholder="Nama rombel (contoh: PPLG X-5)"
                               class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                        <button type="submit" class="rounded-lg bg-primary px-4 py-1.5 text-sm font-semibold text-white hover:bg-forest transition">
                            Tambah
                        </button>
                    </form>
                </div>

                {{-- Grid Rombel & Tombol Hapus --}}
                <div class="grid gap-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                    @forelse($gradeTenClassrooms as $classroom)
                        <div class="flex items-center justify-between rounded-lg border border-slate-200 bg-slate-50/80 px-3 py-2 text-sm">
                            <div>
                                <p class="font-bold text-slate-800">{{ $classroom->name }}</p>
                                <p class="text-xs text-slate-500">{{ $classroom->users_count }} siswa</p>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <form action="{{ route('admin.classrooms.destroy', $classroom) }}" method="POST"
                                      onsubmit="return confirm('Hapus rombel \'{{ $classroom->name }}\'? Siswa di dalamnya akan dilepas dari rombel ini.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded px-2 py-1 text-xs font-semibold text-red-600 hover:bg-red-50 hover:underline" title="Hapus rombel">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 sm:col-span-2">Belum ada rombel kelas 10.</p>
                    @endforelse
                </div>
            </div>
        </details>
    </section>

    {{-- Form Ngambang / Floating Modal Tambah Siswa Manual --}}
    <div id="student-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all" aria-modal="true" role="dialog">
        <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-slate-100 animate-in fade-in zoom-in-95 duration-150">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Tambah Data Siswa</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Rombel: <span id="modal-classroom-name" class="font-bold text-primary"></span></p>
                </div>
                <button type="button" onclick="closeStudentModal()" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition" aria-label="Tutup modal">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('admin.students.store') }}" method="POST" class="mt-4 space-y-3.5">
                @csrf
                <input type="hidden" id="modal-classroom-id" name="classroom_id" value="">
                <input type="hidden" name="semester_id" value="{{ $currentSemester?->id }}">

                <div>
                    <label for="student_name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Nama Lengkap Siswa *</label>
                    <input id="student_name" name="name" type="text" required placeholder="Contoh: Muhammad Fajar"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="student_nis" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">NIS Siswa *</label>
                        <input id="student_nis" name="nis" type="text" maxlength="20" required placeholder="Contoh: 12610025"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>
                    <div>
                        <label for="student_rayon" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Rayon (Opsional)</label>
                        <input id="student_rayon" name="rayon" type="text" placeholder="Contoh: Ciawi 1"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>
                </div>

                <div>
                    <label for="student_email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Email (Opsional)</label>
                    <input id="student_email" name="email" type="email" placeholder="Otomatis: [nis]@smkwikrama.sch.id jika dikosongkan"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                <div>
                    <label for="student_assignment" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Tugas Semester Ini (Opsional)</label>
                    <select id="student_assignment" name="assignment_type" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                        <option value="">Belum ditentukan</option>
                        <option value="cleaning">Kebersihan</option>
                        <option value="canteen">Kantin</option>
                    </select>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeStudentModal()" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-primary px-5 py-2 text-sm font-semibold text-white shadow hover:bg-forest transition">
                        Simpan Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="student-edit-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm transition-all" aria-modal="true" role="dialog">
        <div class="relative w-full max-w-md rounded-2xl border border-slate-100 bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Edit Data Siswa</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Rombel: <span id="edit-modal-classroom-name" class="font-bold text-primary"></span></p>
                </div>
                <button type="button" onclick="closeStudentEditModal()" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup modal">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="student-edit-form" method="POST" class="mt-4 space-y-3.5">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit_student_name" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-600">Nama Lengkap Siswa *</label>
                    <input id="edit_student_name" name="name" type="text" required maxlength="255"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="edit_student_nis" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-600">NIS Siswa *</label>
                        <input id="edit_student_nis" name="nis" type="text" maxlength="20" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>
                    <div>
                        <label for="edit_student_rayon" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-600">Rayon</label>
                        <input id="edit_student_rayon" name="rayon" type="text" maxlength="50"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>
                </div>

                <div>
                    <label for="edit_student_email" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-600">Email</label>
                    <input id="edit_student_email" name="email" type="email" maxlength="255"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                @if($currentSemester)
                    <input type="hidden" name="semester_id" value="{{ $currentSemester->id }}">
                    <div>
                        <label for="edit_student_assignment" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-600">Penugasan Semester Ini</label>
                        <select id="edit_student_assignment" name="assignment_type" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                            <option value="">Belum ditentukan</option>
                            <option value="cleaning">Kebersihan</option>
                            <option value="canteen">Kantin</option>
                        </select>
                    </div>
                @endif

                <div class="mt-6 flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
                    <button type="button" onclick="closeStudentEditModal()" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-primary px-5 py-2 text-sm font-semibold text-white shadow transition hover:bg-forest">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL TUGASKAN ROMBEL BARU --}}
    <div id="classroom-schedule-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm p-4 flex items-center justify-center">
        <div class="relative w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl transition">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Tugaskan Rombel Baru</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Jadwalkan rombel kelas 10 untuk bertugas kokurikuler (bisa bertugas bersamaan).</p>
                </div>
                <button type="button" onclick="closeClassroomScheduleModal()" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>

            <form action="{{ route('admin.assignments.schedule') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <input type="hidden" name="semester_id" value="{{ $currentSemester?->id }}">

                <div>
                    <label for="modal_classroom_id" class="block text-sm font-semibold text-slate-700 mb-1">Pilih Rombel Kelas 10 *</label>
                    <select id="modal_classroom_id" name="classroom_id" required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-primary focus:ring-1 focus:ring-primary">
                        <option value="">-- Pilih Rombel --</option>
                        @foreach($gradeTenClassrooms as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->users_count }} siswa)</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="modal_first_date" class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Mulai Bertugas *</label>
                    <input id="modal_first_date" name="first_date" type="date" value="{{ today()->toDateString() }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Model Penjadwalan</label>
                    <div class="space-y-2 text-xs">
                        <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer hover:bg-slate-100">
                            <input type="radio" name="schedule_mode" value="recurring" checked class="text-primary focus:ring-primary">
                            <div>
                                <span class="font-bold text-slate-800 block">Jadwalkan Rutin Sepanjang Semester (Per 2 Minggu)</span>
                                <span class="text-slate-500">Rombel ini akan bertugas bergantian setiap 2 minggu sepanjang semester.</span>
                            </div>
                        </label>
                        <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer hover:bg-slate-100">
                            <input type="radio" name="schedule_mode" value="single" class="text-primary focus:ring-primary">
                            <div>
                                <span class="font-bold text-slate-800 block">Jadwalkan Hari Ini Saja</span>
                                <span class="text-slate-500">Untuk rombel yang langsung bertugas bareng hari ini.</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeClassroomScheduleModal()" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-primary px-5 py-2.5 text-sm font-bold text-white shadow hover:bg-forest transition">
                        Tugaskan Rombel Ini
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openClassroomScheduleModal() {
            const modal = document.getElementById('classroom-schedule-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeClassroomScheduleModal() {
            const modal = document.getElementById('classroom-schedule-modal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }

        function openStudentModal(classroomId, classroomName) {
            document.getElementById('modal-classroom-id').value = classroomId;
            document.getElementById('modal-classroom-name').textContent = classroomName;
            document.getElementById('student_name').value = '';
            document.getElementById('student_nis').value = '';
            document.getElementById('student_rayon').value = '';
            document.getElementById('student_email').value = '';
            document.getElementById('student_assignment').value = '';

            const modal = document.getElementById('student-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.getElementById('student_name').focus();
        }

        function closeStudentModal() {
            const modal = document.getElementById('student-modal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }

        function openStudentEditModal(button) {
            const form = document.getElementById('student-edit-form');
            form.action = button.dataset.updateUrl;
            document.getElementById('edit-modal-classroom-name').textContent = button.closest('article').querySelector('h3').textContent;
            document.getElementById('edit_student_name').value = button.dataset.name;
            document.getElementById('edit_student_nis').value = button.dataset.nis;
            document.getElementById('edit_student_rayon').value = button.dataset.rayon;
            document.getElementById('edit_student_email').value = button.dataset.email;
            const assignmentSelect = document.getElementById('edit_student_assignment');
            if (assignmentSelect) {
                assignmentSelect.value = button.dataset.assignmentType || '';
            }

            const modal = document.getElementById('student-edit-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.getElementById('edit_student_name').focus();
        }

        function closeStudentEditModal() {
            const modal = document.getElementById('student-edit-modal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }

        // Tutup jika klik backdrop di luar modal
        document.getElementById('student-modal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeStudentModal();
            }
        });

        document.getElementById('student-edit-modal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeStudentEditModal();
            }
        });

        // Tutup jika tombol ESC ditekan
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeStudentModal();
                closeStudentEditModal();
            }
        });
    </script>

@endsection
