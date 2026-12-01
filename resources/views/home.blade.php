@extends('layouts.app')

@section('title', 'Beranda - BERSERI (Bersih, Sehat, Asri)')

@section('content')
    @auth
        @include('partials.reminder', ['reminderAssignments' => $reminderAssignments])
    @endauth

    <section class="home-hero px-6 py-8 text-white sm:px-10 sm:py-10">
        <div class="relative z-10 grid items-end gap-8 md:grid-cols-[1fr_auto]">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-white/90">
                    <span class="h-2 w-2 rounded-full bg-olive"></span>
                    {{ today()->translatedFormat('l, d F Y') }}
                </p>
                @if($semesterLabel)
                    <p class="mt-4 text-sm font-medium text-white/75">{{ $semesterLabel }}</p>
                @endif
                <h1 class="mt-2 text-3xl font-bold text-white sm:text-5xl">Bergerak bersama,<br class="hidden sm:block"> memberi dampak nyata.</h1>
                <p class="mt-4 max-w-2xl leading-7 text-white/80">Pantau petugas dan kontribusi kegiatan kokurikuler kelas 10 dalam satu ruang.</p>
                @guest
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('login') }}" class="rounded-xl bg-white px-5 py-3 text-sm font-bold text-forest shadow-lg hover:-translate-y-0.5">Masuk ke akun</a>
                        <a href="{{ route('register') }}" class="rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-bold text-white hover:bg-white/15">Daftar sebagai siswa</a>
                    </div>
                @endguest
            </div>
            <div class="w-full max-w-sm rounded-2xl border border-white/25 bg-white/10 p-5 backdrop-blur-md shadow-lg md:w-60">
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-emerald-200">Rombel bertugas hari ini</p>
                @if($dutyClassrooms->isEmpty())
                    <p class="mt-3 text-sm text-white/80">Belum ada rombel bertugas.</p>
                @else
                    <ul class="mt-3 space-y-2">
                        @foreach($dutyClassrooms as $classroom)
                            <li class="rounded-xl border border-white/20 bg-white/15 px-4 py-2.5 text-center text-sm font-bold text-white shadow-sm backdrop-blur-sm transition hover:bg-white/20">
                                {{ $classroom->name }}
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>

    <section class="mt-8">
        <h2 class="text-xl font-bold text-slate-900">Tugas Saya</h2>
        @if($todayAssignment)
            <article class="mt-4 overflow-hidden rounded-2xl bg-gradient-to-br from-forest via-[#2A4D3E] to-primary p-6 text-white shadow-lg border border-white/10">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-emerald-200 backdrop-blur-sm">
                            <span class="h-2 w-2 rounded-full bg-olive animate-pulse"></span>
                            Tugas Hari Ini
                        </div>
                        <h3 class="mt-2.5 text-2xl font-extrabold !text-white tracking-tight">
                            {{ $todayAssignment->task_label }}
                        </h3>
                        @if($todayAssignment->location_name)
                            <p class="mt-1.5 flex items-center gap-2 text-sm !text-emerald-100 font-medium">
                                <svg class="h-4 w-4 text-olive shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>{{ $todayAssignment->location_name }}</span>
                            </p>
                        @endif
                    </div>
                </div>
            </article>
        @endif

        @if(! $todayAssignment && $myTasks->isEmpty())
            <p class="mt-4 rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-600 shadow-sm">
                @guest
                    Masuk untuk melihat tugas yang dijadwalkan.
                @else
                    Belum ada tugas yang dijadwalkan.
                @endguest
            </p>
        @elseif($myTasks->isNotEmpty())
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                @foreach($myTasks as $task)
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-sm font-semibold text-primary">{{ $task->assignment_date->translatedFormat('l, d F Y') }}</p>
                        <h3 class="mt-2 text-lg font-bold text-slate-800">{{ $task->task_label }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ $task->location_name }}</p>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="mt-8">
        <h2 class="text-xl font-bold text-slate-900">Dampak Kegiatan</h2>
        <div class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-3">
            <article class="stat-card p-5">
                <p class="text-sm text-slate-500">Minyak jelantah</p>
                <p class="mt-2 text-2xl font-bold text-primary">{{ number_format($cookingOilTotal, 2, ',', '.') }} L</p>
            </article>
            <article class="stat-card p-5">
                <p class="text-sm text-slate-500">Sampah terpilah</p>
                <p class="mt-2 text-2xl font-bold text-primary">{{ number_format($sortedWasteTotal, 2, ',', '.') }} kg</p>
            </article>
            <article class="stat-card p-5">
                <p class="text-sm text-slate-500">Catatan kegiatan</p>
                <p class="mt-2 text-2xl font-bold text-primary">{{ $activityLogTotal }}</p>
            </article>
        </div>
    </section>
@endsection