@extends('layouts.relai')

@php($isEn = (auth()->user()->preferred_lang ?? 'id') === 'en')

@section('title', ($isEn ? 'Home' : 'Beranda') . ' — Relai')

@section('content')
    {{-- Header Mobile --}}
    <header class="lg:hidden bg-[#3E0F8D] text-white sticky top-0 z-20">
        <div class="px-4 pt-4 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="w-3 h-3 rounded-full bg-[#E4DA72]"></span>
                <span class="text-2xl font-extrabold">Relai</span>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="document.getElementById('modal-add-class')?.classList.remove('hidden')" class="px-3 py-1.5 rounded-lg bg-[#E4DA72] text-[#3E0F8D] text-xs font-extrabold">+ {{ $isEn ? 'Class' : 'Kelas' }}</button>
                <button type="button" onclick="document.getElementById('modal-profile-settings')?.classList.remove('hidden')" class="p-2 text-xl">&#8942;</button>
            </div>
        </div>
        <div class="grid grid-cols-2 text-center text-sm font-bold">
            <a href="{{ route('relai.home', ['mode' => 'diikuti']) }}" class="py-3 border-b-3 {{ $mode === 'diikuti' ? 'border-[#E4DA72] text-white' : 'border-transparent text-[#CDBBF0]' }}">{{ $isEn ? 'Joined' : 'Diikuti' }}</a>
            <a href="{{ route('relai.home', ['mode' => 'dikelola']) }}" class="py-3 border-b-3 {{ $mode === 'dikelola' ? 'border-[#E4DA72] text-white' : 'border-transparent text-[#CDBBF0]' }}">{{ $isEn ? 'Managed' : 'Dikelola' }}</a>
        </div>
    </header>

    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="hidden lg:flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-extrabold">{{ $mode === 'dikelola' ? ($isEn ? 'Managed Classes' : 'Kelas yang Dikelola') : ($isEn ? 'Joined Classes' : 'Kelas yang Diikuti') }}</h1>
                <p class="text-sm text-[#5B5670] dark:text-[#A89FC4] mt-1">{{ $isEn ? 'Select a class to view tasks, groups, announcements, schedules, and members.' : 'Pilih kelas untuk melihat tugas, kelompok, informasi, jadwal, dan anggota.' }}</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-add-class').classList.remove('hidden')"
                    class="px-4 py-2.5 rounded-xl bg-[#3E0F8D] text-white text-sm font-bold cursor-pointer">
                + {{ $isEn ? 'Add Class' : 'Tambah Kelas' }}
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($classes as $cls)
                <a href="{{ route('relai.class', ['classroom' => $cls->id, 'tab' => 'tugas']) }}"
                   class="rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-4 flex items-center gap-3.5 hover:border-[#9564DD] transition">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center font-extrabold text-sm shrink-0"
                         style="background-color: {{ $cls->color }}; color: {{ strtoupper($cls->color) === '#E4DA72' ? '#3E0F8D' : '#FFFFFF' }}">
                        {{ $cls->ab }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <h2 class="font-extrabold text-base truncate">{{ $cls->name }}</h2>
                        <p class="text-xs text-[#5B5670] dark:text-[#A89FC4] truncate mt-0.5">
                            {{ $cls->members_count }} {{ $isEn ? 'members' : 'anggota' }} · {{ $isEn ? 'Code:' : 'Kode:' }} <span class="font-mono font-bold">{{ $cls->code }}</span>
                        </p>
                    </div>
                </a>
            @empty
                <p class="text-sm text-[#5B5670] dark:text-[#A89FC4]">{{ $isEn ? 'No classes in this list yet.' : 'Belum ada kelas pada daftar ini.' }}</p>
            @endforelse
        </div>
    </section>
@endsection
