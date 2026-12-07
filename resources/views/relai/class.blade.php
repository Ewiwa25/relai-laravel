@extends('layouts.relai')

@section('title', $classroom->name . ' — Relai')

@section('content')
    @php($isLeader = $classroom->leader_id === auth()->id())
    @php($isEn = (auth()->user()->preferred_lang ?? 'id') === 'en')
    @php($navTabs = $isEn ? ['tugas' => 'Tasks', 'kelompok' => 'Groups', 'info' => 'Info', 'jadwal' => 'Schedule', 'orang' => 'People'] : ['tugas' => 'Tugas', 'kelompok' => 'Kelompok', 'info' => 'Informasi', 'jadwal' => 'Jadwal', 'orang' => 'Orang'])
    <header class="bg-[#3E0F8D] text-white sticky top-0 z-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('relai.home') }}" class="lg:hidden p-2 -ml-2 rounded-lg hover:bg-white/10">&larr;</a>
                <div class="w-10 h-10 rounded-full bg-[#E4DA72] text-[#3E0F8D] font-extrabold text-sm flex items-center justify-center shrink-0">
                    {{ $classroom->ab }}
                </div>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-extrabold truncate">{{ $classroom->name }}</h1>
                    <p class="text-xs text-[#DCCFF6] truncate">
                        {{ $classroom->members->count() }} {{ $isEn ? 'members' : 'anggota' }} · {{ $isLeader ? ($isEn ? 'You manage' : 'Kamu pengelola') : ($isEn ? 'You joined' : 'Kamu anggota') }} · {{ $isEn ? 'Code:' : 'Kode:' }} <span class="font-mono font-bold text-[#E4DA72]">{{ $classroom->code }}</span>
                    </p>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('modal-profile-settings')?.classList.remove('hidden')" class="lg:hidden p-2 text-xl">&#8942;</button>
        </div>

        <div class="hidden lg:block bg-white dark:bg-[#181326] border-b border-[#DDD6EC] dark:border-[#2E2647] text-[#5B5670] dark:text-[#A89FC4]">
            <div class="max-w-6xl mx-auto px-8 flex items-center gap-6">
                @foreach($navTabs as $key => $label)
                    <a href="{{ route('relai.class', ['classroom' => $classroom->id, 'tab' => $key]) }}"
                       class="py-3.5 text-sm font-bold border-b-2 transition {{ $tab === $key ? 'border-[#3E0F8D] dark:border-[#E4DA72] text-[#3E0F8D] dark:text-[#E4DA72]' : 'border-transparent hover:text-[#1C1530] dark:hover:text-[#F2EFF9]' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5">
        @if(session('status'))
            <div class="p-3.5 rounded-xl bg-[#E8F5E9] dark:bg-[#193322] border border-[#A5D6A7] dark:border-[#2D6A40] text-sm font-bold text-[#1B5E20] dark:text-[#A5F0BA]">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-3.5 rounded-xl bg-[#FDECEC] dark:bg-[#3A1B24] border border-[#F5B7B1] dark:border-[#6F2A3A] text-sm font-bold text-[#B3261E] dark:text-[#F6B2AC]">
                {{ $errors->first() }}
            </div>
        @endif

        @if($tab === 'tugas')
            @php($luringTasks = $classroom->tasks->where('jenis', 'luring'))
            @php($daringTasks = $classroom->tasks->where('jenis', 'daring'))

            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm font-bold text-[#3E0F8D] dark:text-[#C5A7F5] tabular-nums">
                    {{ $classroom->tasks->count() }} {{ $isEn ? 'tasks' : 'tugas' }} ({{ $luringTasks->count() }} {{ $isEn ? 'Offline' : 'Luring' }} · {{ $daringTasks->count() }} {{ $isEn ? 'Online' : 'Daring' }})
                </p>
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-4 text-xs font-bold text-[#5B5670] dark:text-[#A89FC4]">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-3.5 h-3.5 rounded bg-[#E4DA72] border border-[#C6BA47] inline-block"></span>
                            <span>{{ $isEn ? 'Yellow = Offline' : 'Kuning = Luring' }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-3.5 h-3.5 rounded bg-[#A9CDF5] border border-[#6DA6E6] inline-block"></span>
                            <span>{{ $isEn ? 'Blue = Online' : 'Biru = Daring' }}</span>
                        </span>
                    </div>
                    @if($isLeader)
                        <button type="button" onclick="openRelaiModal('modal-create-tugas')"
                                class="px-4 py-2.5 rounded-xl bg-[#3E0F8D] hover:bg-[#310A73] text-white text-xs sm:text-sm font-bold shadow-sm transition cursor-pointer">
                            + {{ $isEn ? 'Add Task' : 'Tambah Tugas' }}
                        </button>
                    @endif
                </div>
            </div>

            @if($classroom->tasks->isEmpty())
                <p class="text-sm text-[#5B5670] dark:text-[#A89FC4]">{{ $isEn ? 'No tasks in this class yet.' : 'Belum ada tugas pada kelas ini.' }}</p>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                    {{-- Kolom Kuning: Tugas Luring --}}
                    <div class="space-y-3">
                        <div class="flex items-center justify-between pb-2 border-b-2 border-[#E4DA72]">
                            <div class="flex items-center gap-2">
                                <span class="w-3.5 h-3.5 rounded bg-[#E4DA72] inline-block"></span>
                                <h2 class="text-sm font-extrabold text-[#1C1530] dark:text-[#F2EFF9]">{{ $isEn ? 'Offline Tasks' : 'Tugas Luring' }}</h2>
                            </div>
                            <span class="text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] tabular-nums">{{ $luringTasks->count() }} {{ $isEn ? 'tasks' : 'tugas' }}</span>
                        </div>
                        @forelse($luringTasks as $task)
                            @php($isDone = $completedTaskIds->has($task->id))
                            <article class="rounded-2xl p-4 flex items-center justify-between gap-4 bg-[#E4DA72]">
                                <div class="min-w-0 flex-1">
                                    <span class="inline-block px-2 py-0.5 rounded-md bg-white/85 text-[#3E0F8D] text-[11px] font-extrabold uppercase tracking-wide mb-1.5">{{ $isEn ? 'Offline' : 'Luring' }}</span>
                                    <h3 class="text-sm sm:text-base font-bold text-[#1C1530] {{ $isDone ? 'line-through opacity-70' : '' }}">{{ $task->ket }}</h3>
                                    <p class="text-xs sm:text-sm text-[#2B2342] mt-1">{{ $task->mapel }}{{ $task->guru ? ' · ' . $task->guru : '' }}</p>
                                    @if($task->deadline_date)
                                        <p class="text-xs font-bold text-[#3E0F8D] mt-1 tabular-nums">
                                            {{ $isEn ? 'Due:' : 'Tenggat:' }} {{ $task->deadline_date }} {{ $task->deadline_time ? '· ' . substr($task->deadline_time, 0, 5) : '' }}
                                        </p>
                                    @endif
                                    @foreach($task->attachments as $att)
                                        <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank"
                                           class="inline-block mt-2 mr-1 px-2.5 py-1 rounded-lg bg-white/80 text-xs font-semibold text-[#1C1530]">
                                            {{ $att->name }}
                                        </a>
                                    @endforeach
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <form method="POST" action="{{ route('relai.tasks.toggle', [$classroom->id, $task->id]) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" title="{{ $isEn ? 'Mark personal completion' : 'Centang selesai pribadi' }}" class="w-11 h-11 rounded-full flex items-center justify-center cursor-pointer {{ $isDone ? 'bg-[#1B7F3B] text-white' : 'bg-white border-2 border-[#C62828] text-[#C62828]' }}">
                                            &#10003;
                                        </button>
                                    </form>
                                    @if($isLeader)
                                        <button type="button"
                                                data-payload="{{ json_encode(['id' => $task->id, 'ket' => $task->ket, 'mapel' => $task->mapel, 'guru' => $task->guru ?? '', 'jenis' => $task->jenis, 'deadline_date' => $task->deadline_date ?? '', 'deadline_time' => $task->deadline_time ? substr($task->deadline_time, 0, 5) : '']) }}"
                                                onclick="openEditTaskModal(this, 'tugas')"
                                                title="{{ $isEn ? 'Edit task' : 'Edit tugas' }}"
                                                class="px-2.5 py-2 rounded-lg bg-white/85 hover:bg-white text-[#3E0F8D] text-xs font-bold cursor-pointer">
                                            {{ $isEn ? 'Edit' : 'Edit' }}
                                        </button>
                                        <form method="POST" action="{{ route('relai.tasks.destroy', [$classroom->id, $task->id]) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" title="{{ $isEn ? 'Delete task' : 'Hapus tugas' }}" class="px-2.5 py-2 rounded-lg bg-white/75 text-[#B3261E] text-xs font-bold cursor-pointer">{{ $isEn ? 'Delete' : 'Hapus' }}</button>
                                        </form>
                                    @endif
                                </div>
                            </article>
                        @empty
                            <p class="text-xs text-[#5B5670] dark:text-[#A89FC4] p-4 rounded-xl bg-white/60 dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647]">{{ $isEn ? 'No offline tasks yet.' : 'Belum ada tugas luring.' }}</p>
                        @endforelse
                    </div>

                    {{-- Kolom Biru: Tugas Daring --}}
                    <div class="space-y-3">
                        <div class="flex items-center justify-between pb-2 border-b-2 border-[#A9CDF5]">
                            <div class="flex items-center gap-2">
                                <span class="w-3.5 h-3.5 rounded bg-[#A9CDF5] inline-block"></span>
                                <h2 class="text-sm font-extrabold text-[#1C1530] dark:text-[#F2EFF9]">{{ $isEn ? 'Online Tasks' : 'Tugas Daring' }}</h2>
                            </div>
                            <span class="text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] tabular-nums">{{ $daringTasks->count() }} {{ $isEn ? 'tasks' : 'tugas' }}</span>
                        </div>
                        @forelse($daringTasks as $task)
                            @php($isDone = $completedTaskIds->has($task->id))
                            <article class="rounded-2xl p-4 flex items-center justify-between gap-4 bg-[#A9CDF5]">
                                <div class="min-w-0 flex-1">
                                    <span class="inline-block px-2 py-0.5 rounded-md bg-white/85 text-[#0B4A8B] text-[11px] font-extrabold uppercase tracking-wide mb-1.5">{{ $isEn ? 'Online' : 'Daring' }}</span>
                                    <h3 class="text-sm sm:text-base font-bold text-[#1C1530] {{ $isDone ? 'line-through opacity-70' : '' }}">{{ $task->ket }}</h3>
                                    <p class="text-xs sm:text-sm text-[#2B2342] mt-1">{{ $task->mapel }}{{ $task->guru ? ' · ' . $task->guru : '' }}</p>
                                    @if($task->deadline_date)
                                        <p class="text-xs font-bold text-[#3E0F8D] mt-1 tabular-nums">
                                            {{ $isEn ? 'Due:' : 'Tenggat:' }} {{ $task->deadline_date }} {{ $task->deadline_time ? '· ' . substr($task->deadline_time, 0, 5) : '' }}
                                        </p>
                                    @endif
                                    @foreach($task->attachments as $att)
                                        <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank"
                                           class="inline-block mt-2 mr-1 px-2.5 py-1 rounded-lg bg-white/80 text-xs font-semibold text-[#1C1530]">
                                            {{ $att->name }}
                                        </a>
                                    @endforeach
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <form method="POST" action="{{ route('relai.tasks.toggle', [$classroom->id, $task->id]) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" title="{{ $isEn ? 'Mark personal completion' : 'Centang selesai pribadi' }}" class="w-11 h-11 rounded-full flex items-center justify-center cursor-pointer {{ $isDone ? 'bg-[#1B7F3B] text-white' : 'bg-white border-2 border-[#C62828] text-[#C62828]' }}">
                                            &#10003;
                                        </button>
                                    </form>
                                    @if($isLeader)
                                        <button type="button"
                                                data-payload="{{ json_encode(['id' => $task->id, 'ket' => $task->ket, 'mapel' => $task->mapel, 'guru' => $task->guru ?? '', 'jenis' => $task->jenis, 'deadline_date' => $task->deadline_date ?? '', 'deadline_time' => $task->deadline_time ? substr($task->deadline_time, 0, 5) : '']) }}"
                                                onclick="openEditTaskModal(this, 'tugas')"
                                                title="{{ $isEn ? 'Edit task' : 'Edit tugas' }}"
                                                class="px-2.5 py-2 rounded-lg bg-white/85 hover:bg-white text-[#3E0F8D] text-xs font-bold cursor-pointer">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('relai.tasks.destroy', [$classroom->id, $task->id]) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" title="{{ $isEn ? 'Delete task' : 'Hapus tugas' }}" class="px-2.5 py-2 rounded-lg bg-white/75 text-[#B3261E] text-xs font-bold cursor-pointer">{{ $isEn ? 'Delete' : 'Hapus' }}</button>
                                        </form>
                                    @endif
                                </div>
                            </article>
                        @empty
                            <p class="text-xs text-[#5B5670] dark:text-[#A89FC4] p-4 rounded-xl bg-white/60 dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647]">{{ $isEn ? 'No online tasks yet.' : 'Belum ada tugas daring.' }}</p>
                        @endforelse
                    </div>
                </div>
            @endif

        @elseif($tab === 'kelompok')
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm font-bold text-[#3E0F8D] dark:text-[#C5A7F5] tabular-nums">
                    {{ $groupTasksBySubject->flatten()->count() }} {{ $isEn ? 'group tasks' : 'tugas kelompok' }}
                </p>
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-4 text-xs font-bold text-[#5B5670] dark:text-[#A89FC4]">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-3.5 h-3.5 rounded bg-[#E4DA72] border border-[#C6BA47] inline-block"></span>
                            <span>{{ $isEn ? 'Yellow = Offline' : 'Kuning = Luring' }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-3.5 h-3.5 rounded bg-[#A9CDF5] border border-[#6DA6E6] inline-block"></span>
                            <span>{{ $isEn ? 'Blue = Online' : 'Biru = Daring' }}</span>
                        </span>
                    </div>
                    @if($isLeader)
                        <button type="button" onclick="openRelaiModal('modal-create-kelompok')"
                                class="px-4 py-2.5 rounded-xl bg-[#3E0F8D] hover:bg-[#310A73] text-white text-xs sm:text-sm font-bold shadow-sm transition cursor-pointer">
                            + {{ $isEn ? 'Add Group Task' : 'Tambah Kelompok' }}
                        </button>
                    @endif
                </div>
            </div>

            @forelse($groupTasksBySubject as $mapel => $tasks)
                @php($luringGroup = $tasks->where('jenis', 'luring'))
                @php($daringGroup = $tasks->where('jenis', 'daring'))
                <div class="mb-6 space-y-4">
                    <h2 class="text-base font-extrabold text-[#3E0F8D] dark:text-[#E4DA72] border-b border-[#DDD6EC] dark:border-[#2E2647] pb-2">{{ $mapel }}</h2>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">
                        @if($luringGroup->isNotEmpty())
                            <div class="space-y-3">
                                <p class="text-xs font-extrabold uppercase tracking-wide text-[#5B5670] dark:text-[#A89FC4] flex items-center gap-2">
                                    <span class="w-3 h-3 rounded bg-[#E4DA72] inline-block"></span>
                                    <span>{{ $isEn ? 'Offline' : 'Luring' }} ({{ $luringGroup->count() }})</span>
                                </p>
                                @foreach($luringGroup as $task)
                                    @php($isDone = $completedTaskIds->has($task->id))
                                    <article class="rounded-2xl p-4 flex items-start justify-between gap-4 bg-[#E4DA72]">
                                        <div class="min-w-0 flex-1">
                                            <span class="inline-block px-2 py-0.5 rounded-md bg-white/85 text-[#3E0F8D] text-[11px] font-extrabold uppercase tracking-wide mb-1.5">{{ $isEn ? 'Offline' : 'Luring' }}</span>
                                            <h3 class="text-sm sm:text-base font-bold text-[#1C1530] {{ $isDone ? 'line-through opacity-70' : '' }}">{{ $task->ket }}</h3>
                                            <p class="text-xs text-[#2B2342] mt-1">
                                                {{ $task->mapel }}{{ $task->guru ? ' - ' . $task->guru : '' }}{{ $task->group_name ? ' · ' . $task->group_name : '' }}
                                            </p>
                                            @if($task->deadline_date)
                                                <p class="text-xs font-bold text-[#3E0F8D] mt-1 tabular-nums">
                                                    {{ $isEn ? 'Due:' : 'Tenggat:' }} {{ $task->deadline_date }} {{ $task->deadline_time ? '· ' . substr($task->deadline_time, 0, 5) : '' }}
                                                </p>
                                            @endif
                                            @if($task->groupMembers->isNotEmpty())
                                                <div class="flex flex-wrap gap-1.5 mt-2">
                                                    @foreach($task->groupMembers as $gm)
                                                        <span class="px-2 py-0.5 rounded-md bg-white/80 text-xs font-semibold text-[#1C1530]">{{ $gm->member_name }}</span>
                                                    @endforeach
                                                </div>
                                            @endif
                                            @foreach($task->attachments as $att)
                                                <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank"
                                                   class="inline-block mt-2 mr-1 px-2.5 py-1 rounded-lg bg-white/80 text-xs font-semibold text-[#1C1530]">
                                                    {{ $att->name }}
                                                </a>
                                            @endforeach
                                        </div>
                                        <div class="flex flex-col items-end gap-2 shrink-0">
                                            <form method="POST" action="{{ route('relai.tasks.toggle', [$classroom->id, $task->id]) }}">
                                                @csrf @method('PATCH')
                                                <button type="submit" title="{{ $isEn ? 'Mark personal completion' : 'Centang selesai pribadi' }}" class="w-10 h-10 rounded-full flex items-center justify-center cursor-pointer {{ $isDone ? 'bg-[#1B7F3B] text-white' : 'bg-white border-2 border-[#C62828] text-[#C62828]' }}">
                                                    &#10003;
                                                </button>
                                            </form>
                                            @if($isLeader)
                                                <div class="flex items-center gap-1.5">
                                                    <button type="button"
                                                            data-payload="{{ json_encode(['id' => $task->id, 'ket' => $task->ket, 'mapel' => $task->mapel, 'guru' => $task->guru ?? '', 'jenis' => $task->jenis, 'deadline_date' => $task->deadline_date ?? '', 'deadline_time' => $task->deadline_time ? substr($task->deadline_time, 0, 5) : '', 'group_name' => $task->group_name ?? '', 'group_members' => $task->groupMembers->pluck('member_name')->implode("\n")]) }}"
                                                            onclick="openEditTaskModal(this, 'kelompok')"
                                                            class="px-2 py-1 rounded-lg bg-white/85 hover:bg-white text-[#3E0F8D] text-xs font-bold cursor-pointer">
                                                        Edit
                                                    </button>
                                                    <form method="POST" action="{{ route('relai.tasks.destroy', [$classroom->id, $task->id]) }}">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="px-2 py-1 rounded-lg bg-white/75 text-[#B3261E] text-xs font-bold cursor-pointer">{{ $isEn ? 'Delete' : 'Hapus' }}</button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif

                        @if($daringGroup->isNotEmpty())
                            <div class="space-y-3">
                                <p class="text-xs font-extrabold uppercase tracking-wide text-[#5B5670] dark:text-[#A89FC4] flex items-center gap-2">
                                    <span class="w-3 h-3 rounded bg-[#A9CDF5] inline-block"></span>
                                    <span>{{ $isEn ? 'Online' : 'Daring' }} ({{ $daringGroup->count() }})</span>
                                </p>
                                @foreach($daringGroup as $task)
                                    @php($isDone = $completedTaskIds->has($task->id))
                                    <article class="rounded-2xl p-4 flex items-start justify-between gap-4 bg-[#A9CDF5]">
                                        <div class="min-w-0 flex-1">
                                            <span class="inline-block px-2 py-0.5 rounded-md bg-white/85 text-[#0B4A8B] text-[11px] font-extrabold uppercase tracking-wide mb-1.5">{{ $isEn ? 'Online' : 'Daring' }}</span>
                                            <h3 class="text-sm sm:text-base font-bold text-[#1C1530] {{ $isDone ? 'line-through opacity-70' : '' }}">{{ $task->ket }}</h3>
                                            <p class="text-xs text-[#2B2342] mt-1">
                                                {{ $task->mapel }}{{ $task->guru ? ' - ' . $task->guru : '' }}{{ $task->group_name ? ' · ' . $task->group_name : '' }}
                                            </p>
                                            @if($task->deadline_date)
                                                <p class="text-xs font-bold text-[#3E0F8D] mt-1 tabular-nums">
                                                    {{ $isEn ? 'Due:' : 'Tenggat:' }} {{ $task->deadline_date }} {{ $task->deadline_time ? '· ' . substr($task->deadline_time, 0, 5) : '' }}
                                                </p>
                                            @endif
                                            @if($task->groupMembers->isNotEmpty())
                                                <div class="flex flex-wrap gap-1.5 mt-2">
                                                    @foreach($task->groupMembers as $gm)
                                                        <span class="px-2 py-0.5 rounded-md bg-white/80 text-xs font-semibold text-[#1C1530]">{{ $gm->member_name }}</span>
                                                    @endforeach
                                                </div>
                                            @endif
                                            @foreach($task->attachments as $att)
                                                <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank"
                                                   class="inline-block mt-2 mr-1 px-2.5 py-1 rounded-lg bg-white/80 text-xs font-semibold text-[#1C1530]">
                                                    {{ $att->name }}
                                                </a>
                                            @endforeach
                                        </div>
                                        <div class="flex flex-col items-end gap-2 shrink-0">
                                            <form method="POST" action="{{ route('relai.tasks.toggle', [$classroom->id, $task->id]) }}">
                                                @csrf @method('PATCH')
                                                <button type="submit" title="{{ $isEn ? 'Mark personal completion' : 'Centang selesai pribadi' }}" class="w-10 h-10 rounded-full flex items-center justify-center cursor-pointer {{ $isDone ? 'bg-[#1B7F3B] text-white' : 'bg-white border-2 border-[#C62828] text-[#C62828]' }}">
                                                    &#10003;
                                                </button>
                                            </form>
                                            @if($isLeader)
                                                <div class="flex items-center gap-1.5">
                                                    <button type="button"
                                                            data-payload="{{ json_encode(['id' => $task->id, 'ket' => $task->ket, 'mapel' => $task->mapel, 'guru' => $task->guru ?? '', 'jenis' => $task->jenis, 'deadline_date' => $task->deadline_date ?? '', 'deadline_time' => $task->deadline_time ? substr($task->deadline_time, 0, 5) : '', 'group_name' => $task->group_name ?? '', 'group_members' => $task->groupMembers->pluck('member_name')->implode("\n")]) }}"
                                                            onclick="openEditTaskModal(this, 'kelompok')"
                                                            class="px-2 py-1 rounded-lg bg-white/85 hover:bg-white text-[#3E0F8D] text-xs font-bold cursor-pointer">
                                                        Edit
                                                    </button>
                                                    <form method="POST" action="{{ route('relai.tasks.destroy', [$classroom->id, $task->id]) }}">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="px-2 py-1 rounded-lg bg-white/75 text-[#B3261E] text-xs font-bold cursor-pointer">{{ $isEn ? 'Delete' : 'Hapus' }}</button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-sm text-[#5B5670] dark:text-[#A89FC4]">{{ $isEn ? 'No group tasks in this class yet.' : 'Belum ada tugas kelompok pada kelas ini.' }}</p>
            @endforelse

        @elseif($tab === 'info')
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm font-bold text-[#3E0F8D] dark:text-[#C5A7F5] tabular-nums">
                    {{ $classroom->posts->count() }} {{ $isEn ? 'posts & announcements' : 'informasi & pengumuman' }}
                </p>
                @if($isLeader)
                    <button type="button" onclick="openRelaiModal('modal-create-info')"
                            class="px-4 py-2.5 rounded-xl bg-[#3E0F8D] hover:bg-[#310A73] text-white text-xs sm:text-sm font-bold shadow-sm transition cursor-pointer">
                        + {{ $isEn ? 'Post Info' : 'Posting Informasi' }}
                    </button>
                @endif
            </div>

            <div class="space-y-4">
                @forelse($classroom->posts as $post)
                    <div class="rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-4 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-extrabold">{{ $post->author->name ?? ($isEn ? 'Class Leader' : 'Ketua Kelas') }}</p>
                                <p class="text-xs text-[#5B5670] dark:text-[#A89FC4]">{{ $post->created_at?->diffForHumans() }}</p>
                            </div>
                            @if($isLeader)
                                @php($monthMapPhp = ['JAN' => 1, 'FEB' => 2, 'MAR' => 3, 'APR' => 4, 'MEI' => 5, 'MAY' => 5, 'JUN' => 6, 'JUL' => 7, 'AGU' => 8, 'AUG' => 8, 'SEP' => 9, 'OKT' => 10, 'OCT' => 10, 'NOV' => 11, 'DES' => 12, 'DEC' => 12])
                                @php($mKey = strtoupper((string) ($post->event_month ?? '')))
                                @php($dInt = (int) ($post->event_day ?? 0))
                                @php($yMatch = preg_match('/\b(20\d{2})\b/', (string) ($post->event_when ?? ''), $ym) ? (int) $ym[1] : (int) now()->format('Y'))
                                @php($editEventDate = ($post->type === 'event' && isset($monthMapPhp[$mKey]) && $dInt >= 1 && $dInt <= 31) ? sprintf('%04d-%02d-%02d', $yMatch, $monthMapPhp[$mKey], $dInt) : '')
                                @php($editEventWhen = trim((string) preg_replace('/^(?:Minggu|Senin|Selasa|Rabu|Kamis|Jumat|Sabtu|Sunday|Monday|Tuesday|Wednesday|Thursday|Friday|Saturday),\s+\d{1,2}\s+[A-Za-z]+\s+\d{4}(?:\s*·\s*)?/u', '', (string) ($post->event_when ?? ''))))
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button"
                                            data-payload="{{ json_encode(['id' => $post->id, 'type' => $post->type, 'body' => $post->body, 'event_title' => $post->event_title ?? '', 'event_date' => $editEventDate, 'event_when' => $editEventWhen, 'event_place' => $post->event_place ?? '', 'poll_options' => $post->pollOptions->pluck('label')->implode("\n"), 'check_items' => $post->checkItems->pluck('label')->implode("\n")]) }}"
                                            onclick="openEditPostModal(this)"
                                            class="px-2.5 py-1 rounded-lg bg-[#E9E1F9] dark:bg-[#2B1F4E] text-[#3E0F8D] dark:text-[#E4DA72] text-xs font-bold cursor-pointer">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('relai.posts.destroy', [$classroom->id, $post->id]) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#FDECEC] dark:bg-[#3A1B24] text-[#B3261E] dark:text-[#F6B2AC] text-xs font-bold cursor-pointer">{{ $isEn ? 'Delete' : 'Hapus' }}</button>
                                    </form>
                                </div>
                            @endif
                        </div>

                        <p class="text-sm leading-relaxed">{{ $post->body }}</p>

                        @if($post->type === 'event' && ($post->event_title || $post->event_day))
                            <div class="p-3.5 rounded-xl bg-[#F4F3F8] dark:bg-[#211B33] border border-[#DDD6EC] dark:border-[#2E2647] flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-[#3E0F8D] text-white flex flex-col items-center justify-center shrink-0">
                                    <span class="text-[10px] font-bold uppercase">{{ $post->event_month ?? 'INFO' }}</span>
                                    <span class="text-base font-extrabold leading-none">{{ $post->event_day ?? '-' }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-extrabold">{{ $post->event_title ?: ($isEn ? 'Class Event' : 'Kegiatan Kelas') }}</p>
                                    <p class="text-xs text-[#5B5670] dark:text-[#A89FC4]">{{ $post->event_when }}{{ $post->event_place ? ' · ' . $post->event_place : '' }}</p>
                                </div>
                            </div>
                        @endif

                        @if($post->type === 'poll' && $post->pollOptions->isNotEmpty())
                            @php($totalVotes = max(1, $post->pollOptions->sum('votes_count')))
                            @php($myVote = $userVotes->get($post->id))
                            <div class="space-y-2">
                                @foreach($post->pollOptions as $opt)
                                    @php($pct = round(($opt->votes_count / $totalVotes) * 100))
                                    <form method="POST" action="{{ route('relai.posts.vote', [$classroom->id, $post->id]) }}">
                                        @csrf
                                        <input type="hidden" name="poll_option_id" value="{{ $opt->id }}">
                                        <button type="submit"
                                                class="w-full text-left px-3.5 py-2.5 rounded-xl border flex items-center justify-between text-xs font-bold cursor-pointer {{ $myVote === $opt->id ? 'border-[#3E0F8D] dark:border-[#E4DA72] bg-[#E9E1F9] dark:bg-[#2B1F4E]' : 'border-[#DDD6EC] dark:border-[#2E2647] bg-[#F4F3F8] dark:bg-[#211B33]' }}">
                                            <span>{{ $opt->label }}</span>
                                            <span class="tabular-nums">{{ $opt->votes_count }} {{ $isEn ? 'votes' : 'suara' }} ({{ $pct }}%)</span>
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        @endif

                        @if($post->type === 'check' && $post->checkItems->isNotEmpty())
                            <div class="space-y-1.5">
                                @foreach($post->checkItems as $item)
                                    <form method="POST" action="{{ route('relai.posts.check', [$classroom->id, $item->id]) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl bg-[#F4F3F8] dark:bg-[#211B33] text-xs font-semibold cursor-pointer text-left">
                                            <span class="w-5 h-5 rounded-md flex items-center justify-center {{ $item->is_checked ? 'bg-[#1B7F3B] text-white' : 'border border-[#9564DD]' }}">
                                                {!! $item->is_checked ? '&#10003;' : '' !!}
                                            </span>
                                            <span class="{{ $item->is_checked ? 'line-through opacity-70' : '' }}">{{ $item->label }}</span>
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        @endif

                        @if($post->attachments->isNotEmpty())
                            <div class="flex flex-wrap gap-2 pt-1">
                                @foreach($post->attachments as $att)
                                    <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank"
                                       class="px-3 py-1.5 rounded-lg bg-[#E9E1F9] dark:bg-[#2B1F4E] text-xs font-bold text-[#3E0F8D] dark:text-[#E4DA72]">
                                        {{ $att->name }} ({{ $att->size_label }})
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-[#5B5670] dark:text-[#A89FC4]">{{ $isEn ? 'No announcements or info posted yet.' : 'Belum ada informasi atau pengumuman.' }}</p>
                @endforelse
            </div>

        @elseif($tab === 'jadwal')
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm font-bold text-[#3E0F8D] dark:text-[#C5A7F5] tabular-nums">
                    {{ $classroom->schedules->count() }} {{ $isEn ? 'lessons scheduled' : 'jadwal pelajaran' }}
                </p>
                @if($isLeader)
                    <button type="button" onclick="openRelaiModal('modal-create-jadwal')"
                            class="px-4 py-2.5 rounded-xl bg-[#3E0F8D] hover:bg-[#310A73] text-white text-xs sm:text-sm font-bold shadow-sm transition cursor-pointer">
                        + {{ $isEn ? 'Add Schedule' : 'Tambah Jadwal' }}
                    </button>
                @endif
            </div>

            @php($days = $isEn ? ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] : ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'])
            @php($parseScheduleMinutes = function ($timeStr) {
                if (preg_match('/(\d{1,2})\D+(\d{1,2})/', (string) $timeStr, $m)) {
                    return ((int) $m[1]) * 60 + (int) $m[2];
                }
                if (preg_match('/(\d{1,2})/', (string) $timeStr, $m)) {
                    return ((int) $m[1]) * 60;
                }
                return 9999;
            })
            @php($schedulesByDay = $classroom->schedules->sortBy(function ($s) use ($parseScheduleMinutes) {
                return sprintf('%02d-%04d-%04d', (int) $s->hari, $parseScheduleMinutes($s->mulai), $parseScheduleMinutes($s->selesai));
            })->groupBy('hari'))
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @forelse($schedulesByDay as $dayIdx => $items)
                    <div class="rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-4 space-y-2.5">
                        <h2 class="font-extrabold text-[#3E0F8D] dark:text-[#E4DA72]">{{ $days[$dayIdx] ?? ($isEn ? 'Day' : 'Hari') }}</h2>
                        @foreach($items as $sch)
                            <div class="p-3 rounded-xl bg-[#F4F3F8] dark:bg-[#211B33] flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-xs font-mono font-bold text-[#3E0F8D] dark:text-[#C5A7F5]">{{ $sch->mulai }} - {{ $sch->selesai }}</p>
                                    <p class="text-sm font-bold">{{ $sch->mapel }}</p>
                                    <p class="text-xs text-[#5B5670] dark:text-[#A89FC4]">{{ $sch->guru }}{{ $sch->ruang ? ' · ' . $sch->ruang : '' }}</p>
                                </div>
                                @if($isLeader)
                                    <div class="flex items-center gap-2 shrink-0">
                                        <button type="button"
                                                data-payload="{{ json_encode(['id' => $sch->id, 'hari' => (int) $sch->hari, 'mapel' => $sch->mapel, 'guru' => $sch->guru, 'mulai' => $sch->mulai, 'selesai' => $sch->selesai, 'ruang' => $sch->ruang ?? '']) }}"
                                                onclick="openEditScheduleModal(this)"
                                                class="px-2 py-0.5 rounded-md bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] text-[11px] font-bold text-[#3E0F8D] dark:text-[#E4DA72] cursor-pointer">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('relai.schedules.destroy', [$classroom->id, $sch->id]) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" title="{{ $isEn ? 'Delete schedule' : 'Hapus jadwal' }}" class="text-xs font-bold text-[#B3261E] dark:text-[#F6B2AC] cursor-pointer">&times;</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @empty
                    <p class="text-sm text-[#5B5670] dark:text-[#A89FC4]">{{ $isEn ? 'No schedule added yet.' : 'Belum ada jadwal pelajaran.' }}</p>
                @endforelse
            </div>

        @elseif($tab === 'orang')
            <div class="rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold text-[#3E0F8D] dark:text-[#E4DA72]">{{ $isEn ? 'Class Join Code' : 'Kode Gabung Kelas' }}</p>
                    <p id="class-code-text" class="font-mono text-2xl font-extrabold text-[#3E0F8D] dark:text-[#E4DA72] mt-0.5 select-all">{{ $classroom->code }}</p>
                    <p class="text-xs text-[#5B5670] dark:text-[#A89FC4] mt-1">
                        @if($isEn)
                            Anyone can copy and share this code so friends can join via <span class="font-bold text-[#1C1530] dark:text-[#F2EFF9]">+ Class &rarr; Join with class code</span>.
                        @else
                            Siapa saja dapat menyalin dan membagikan kode ini agar teman bisa bergabung lewat menu <span class="font-bold text-[#1C1530] dark:text-[#F2EFF9]">+ Kelas &rarr; Gabung pakai kode kelas</span>.
                        @endif
                    </p>
                </div>
                <div class="flex flex-wrap gap-2 shrink-0">
                    <button type="button" onclick="copyClassCode('{{ $classroom->code }}', this)"
                            data-copied-label="{{ $isEn ? 'Code Copied!' : 'Kode Disalin!' }}"
                            class="px-4 py-2.5 rounded-xl bg-[#3E0F8D] hover:bg-[#310A73] text-white text-xs sm:text-sm font-bold shadow-sm transition cursor-pointer">
                        {{ $isEn ? 'Copy Code' : 'Salin Kode' }}
                    </button>
                </div>
            </div>

            <div class="rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-5 space-y-3">
                <h2 class="font-extrabold">{{ $isEn ? 'Class Members' : 'Anggota Kelas' }} ({{ $classroom->members->count() }})</h2>
                <ul class="divide-y divide-[#ECE8F4] dark:divide-[#2E2647]">
                    @foreach($classroom->members as $member)
                        <li class="py-3 flex flex-wrap items-center justify-between gap-3 text-sm">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-full bg-[#E9E1F9] dark:bg-[#2B1F4E] text-[#3E0F8D] dark:text-[#E4DA72] font-extrabold text-xs flex items-center justify-center">
                                    {{ $member->initials }}
                                </span>
                                <div>
                                    <p class="font-bold">{{ $member->name }}</p>
                                    <p class="text-xs text-[#5B5670] dark:text-[#A89FC4]">{{ $member->email }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $member->id === $classroom->leader_id ? 'bg-[#E4DA72] text-[#3E0F8D]' : 'bg-[#F4F3F8] dark:bg-[#211B33]' }}">
                                    {{ $member->id === $classroom->leader_id ? ($isEn ? 'Leader' : 'Ketua') : ($isEn ? 'Member' : 'Anggota') }}
                                </span>
                                @if($isLeader && $member->id !== $classroom->leader_id)
                                    <form method="POST" action="{{ route('relai.transferLeader', $classroom->id) }}">
                                        @csrf
                                        <input type="hidden" name="next_leader_id" value="{{ $member->id }}">
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#E9E1F9] dark:bg-[#2B1F4E] text-xs font-bold cursor-pointer">{{ $isEn ? 'Make Leader' : 'Jadikan Ketua' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('relai.kickMember', [$classroom->id, $member->id]) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#FDECEC] dark:bg-[#3A1B24] text-[#B3261E] dark:text-[#F6B2AC] text-xs font-bold cursor-pointer">{{ $isEn ? 'Remove' : 'Keluarkan' }}</button>
                                    </form>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>

                <div class="pt-3 border-t border-[#ECE8F4] dark:border-[#2E2647] flex justify-end">
                    @if($isLeader)
                        <form method="POST" action="{{ route('relai.destroy', $classroom->id) }}" onsubmit="return confirm('{{ $isEn ? 'Delete this class along with all its tasks and schedule?' : 'Hapus kelas ini beserta seluruh tugas dan jadwalnya?' }}')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-4 py-2 rounded-xl bg-[#FDECEC] dark:bg-[#3A1B24] text-[#B3261E] dark:text-[#F6B2AC] text-xs font-bold cursor-pointer">{{ $isEn ? 'Delete Class' : 'Hapus Kelas' }}</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('relai.leave', $classroom->id) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl bg-[#FDECEC] dark:bg-[#3A1B24] text-[#B3261E] dark:text-[#F6B2AC] text-xs font-bold cursor-pointer">{{ $isEn ? 'Leave Class' : 'Keluar dari Kelas' }}</button>
                        </form>
                    @endif
                </div>
            </div>
        @endif
    </section>

    {{-- Modal Pop-up Aksi Tambah (Khusus Pengelola Kelas) --}}
    @if($isLeader)
        {{-- Modal 1: Tambah Tugas --}}
        <div id="modal-create-tugas" onclick="if (event.target === this) closeRelaiModal(this.id)"
             class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-[2px]">
            <div class="w-full max-w-xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-5 space-y-4 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-[#ECE8F4] dark:border-[#2E2647]">
                    <h2 class="font-extrabold text-lg text-[#1C1530] dark:text-[#F2EFF9]">{{ $isEn ? 'Add New Task' : 'Tambah Tugas Baru' }}</h2>
                    <button type="button" onclick="closeRelaiModal('modal-create-tugas')" aria-label="{{ $isEn ? 'Close' : 'Tutup' }}" class="w-8 h-8 rounded-lg hover:bg-[#F4F3F8] dark:hover:bg-[#211B33] text-lg font-bold cursor-pointer">&times;</button>
                </div>
                <form method="POST" action="{{ route('relai.tasks.store', $classroom->id) }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <input type="hidden" name="category" value="tugas">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <input name="ket" required placeholder="{{ $isEn ? 'Task description...' : 'Keterangan tugas...' }}" class="sm:col-span-2 h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        <select name="jenis" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm font-bold">
                            <option value="luring">{{ $isEn ? 'Offline (Yellow)' : 'Luring (Kuning)' }}</option>
                            <option value="daring">{{ $isEn ? 'Online (Blue)' : 'Daring (Biru)' }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Subject & Teacher' : 'Mata Pelajaran & Pengajar' }}</label>
                        <select name="subject_choice" required onchange="syncSubjectFields(this, 'tugas')"
                                class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                            @if($scheduleSubjects->isNotEmpty())
                                <option value="" disabled selected>{{ $isEn ? 'Select Subject & Teacher (from Schedule)' : 'Pilih Mata Pelajaran & Pengajar (dari Jadwal)' }}</option>
                                @foreach($scheduleSubjects as $subj)
                                    <option value="{{ $subj->mapel }}|||{{ $subj->guru }}">
                                        {{ $subj->mapel }}{{ $subj->guru ? ' — ' . $subj->guru : '' }}
                                    </option>
                                @endforeach
                                <option value="__manual__">{{ $isEn ? '+ Other (enter manually)' : '+ Lainnya (isi manual)' }}</option>
                            @else
                                <option value="__manual__" selected>{{ $isEn ? 'No schedule yet — enter manually (or add in Schedule tab)' : 'Belum ada jadwal — isi manual (atau tambah di tab Jadwal)' }}</option>
                            @endif
                        </select>
                    </div>

                    <div id="manual-subject-tugas" class="{{ $scheduleSubjects->isNotEmpty() ? 'hidden ' : '' }}grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input id="manual-mapel-tugas" name="mapel" {{ $scheduleSubjects->isEmpty() ? 'required' : '' }} placeholder="{{ $isEn ? 'Subject (manual)' : 'Mata pelajaran (manual)' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        <input id="manual-guru-tugas" name="guru" placeholder="{{ $isEn ? 'Teacher name (manual)' : 'Nama pengajar (manual)' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Due Date & Time (Optional)' : 'Tenggat Waktu (Opsional)' }}</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="date" name="deadline_date" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-xs">
                            <input type="time" name="deadline_time" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-xs">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'File Attachments (Optional)' : 'Lampiran Berkas (Opsional)' }}</label>
                        <input type="file" name="attachments[]" multiple class="w-full text-xs file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-[#E9E1F9] file:text-[#3E0F8D] file:font-bold">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#ECE8F4] dark:border-[#2E2647]">
                        <button type="button" onclick="closeRelaiModal('modal-create-tugas')" class="px-4 h-11 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] text-sm font-bold cursor-pointer">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                        <button type="submit" class="px-5 h-11 rounded-xl bg-[#3E0F8D] text-white text-sm font-bold cursor-pointer">{{ $isEn ? 'Save Task' : 'Simpan Tugas' }}</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal 2: Tambah Tugas Kelompok --}}
        <div id="modal-create-kelompok" onclick="if (event.target === this) closeRelaiModal(this.id)"
             class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-[2px]">
            <div class="w-full max-w-xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-5 space-y-4 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-[#ECE8F4] dark:border-[#2E2647]">
                    <h2 class="font-extrabold text-lg text-[#1C1530] dark:text-[#F2EFF9]">{{ $isEn ? 'Add Group Task' : 'Tambah Tugas Kelompok' }}</h2>
                    <button type="button" onclick="closeRelaiModal('modal-create-kelompok')" aria-label="{{ $isEn ? 'Close' : 'Tutup' }}" class="w-8 h-8 rounded-lg hover:bg-[#F4F3F8] dark:hover:bg-[#211B33] text-lg font-bold cursor-pointer">&times;</button>
                </div>
                <form method="POST" action="{{ route('relai.tasks.store', $classroom->id) }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <input type="hidden" name="category" value="kelompok">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <input name="ket" required placeholder="{{ $isEn ? 'Group task title / description...' : 'Judul / keterangan tugas kelompok...' }}" class="sm:col-span-2 h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        <select name="jenis" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm font-bold">
                            <option value="luring">{{ $isEn ? 'Offline (Yellow)' : 'Luring (Kuning)' }}</option>
                            <option value="daring">{{ $isEn ? 'Online (Blue)' : 'Daring (Biru)' }}</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <select name="subject_choice" required onchange="syncSubjectFields(this, 'kelompok')"
                                class="sm:col-span-2 h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                            @if($scheduleSubjects->isNotEmpty())
                                <option value="" disabled selected>{{ $isEn ? 'Select Subject & Teacher (from Schedule)' : 'Pilih Mata Pelajaran & Pengajar (dari Jadwal)' }}</option>
                                @foreach($scheduleSubjects as $subj)
                                    <option value="{{ $subj->mapel }}|||{{ $subj->guru }}">
                                        {{ $subj->mapel }}{{ $subj->guru ? ' — ' . $subj->guru : '' }}
                                    </option>
                                @endforeach
                                <option value="__manual__">{{ $isEn ? '+ Other (enter manually)' : '+ Lainnya (isi manual)' }}</option>
                            @else
                                <option value="__manual__" selected>{{ $isEn ? 'No schedule yet — enter manually (or add in Schedule tab)' : 'Belum ada jadwal — isi manual (atau tambah di tab Jadwal)' }}</option>
                            @endif
                        </select>
                        <input name="group_name" required placeholder="{{ $isEn ? 'Group name (e.g. Group 1)' : 'Nama kelompok (misal: Kelompok 1)' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                    </div>

                    <div id="manual-subject-kelompok" class="{{ $scheduleSubjects->isNotEmpty() ? 'hidden ' : '' }}grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input id="manual-mapel-kelompok" name="mapel" {{ $scheduleSubjects->isEmpty() ? 'required' : '' }} placeholder="{{ $isEn ? 'Subject (manual)' : 'Mata pelajaran (manual)' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        <input id="manual-guru-kelompok" name="guru" placeholder="{{ $isEn ? 'Teacher name (manual)' : 'Nama pengajar (manual)' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                    </div>

                    <textarea name="group_members" rows="3" placeholder="{{ $isEn ? 'Group members (1 name per line)' : 'Daftar anggota kelompok (1 nama per baris)' }}" class="w-full p-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm"></textarea>

                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Due Date & Time (Optional)' : 'Tenggat Waktu (Opsional)' }}</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="date" name="deadline_date" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-xs">
                            <input type="time" name="deadline_time" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-xs">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'File Attachments (Optional)' : 'Lampiran Berkas (Opsional)' }}</label>
                        <input type="file" name="attachments[]" multiple class="w-full text-xs file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-[#E9E1F9] file:text-[#3E0F8D] file:font-bold">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#ECE8F4] dark:border-[#2E2647]">
                        <button type="button" onclick="closeRelaiModal('modal-create-kelompok')" class="px-4 h-11 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] text-sm font-bold cursor-pointer">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                        <button type="submit" class="px-5 h-11 rounded-xl bg-[#3E0F8D] text-white text-sm font-bold cursor-pointer">{{ $isEn ? 'Save Group Task' : 'Simpan Kelompok' }}</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal 3: Posting Informasi --}}
        <div id="modal-create-info" onclick="if (event.target === this) closeRelaiModal(this.id)"
             class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-[2px]">
            <div class="w-full max-w-xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-5 space-y-4 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-[#ECE8F4] dark:border-[#2E2647]">
                    <h2 class="font-extrabold text-lg text-[#1C1530] dark:text-[#F2EFF9]">{{ $isEn ? 'Post New Info' : 'Posting Informasi Baru' }}</h2>
                    <button type="button" onclick="closeRelaiModal('modal-create-info')" aria-label="{{ $isEn ? 'Close' : 'Tutup' }}" class="w-8 h-8 rounded-lg hover:bg-[#F4F3F8] dark:hover:bg-[#211B33] text-lg font-bold cursor-pointer">&times;</button>
                </div>
                <form method="POST" action="{{ route('relai.posts.store', $classroom->id) }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Post Type' : 'Jenis Informasi' }}</label>
                        <select id="post-type-select" name="type" onchange="togglePostFields(this.value)"
                                class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm font-bold">
                            <option value="text">{{ $isEn ? 'Text Announcement' : 'Pengumuman Teks' }}</option>
                            <option value="event">{{ $isEn ? 'Event / Activity' : 'Acara / Kegiatan' }}</option>
                            <option value="poll">{{ $isEn ? 'Poll / Voting' : 'Poling / Voting' }}</option>
                            <option value="check">{{ $isEn ? 'Supply Checklist' : 'Checklist Perlengkapan' }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Announcement Content' : 'Isi Pengumuman' }}</label>
                        <textarea name="body" required rows="3" placeholder="{{ $isEn ? 'Write a class announcement or update...' : 'Tulis pengumuman atau informasi kelas...' }}"
                                  class="w-full p-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm"></textarea>
                    </div>

                    <div id="post-fields-event" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Event Title' : 'Judul Acara' }}</label>
                            <input name="event_title" placeholder="{{ $isEn ? 'e.g. Science Museum Field Trip' : 'Contoh: Study Tour Museum Geologi' }}" class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Event Date' : 'Tanggal Acara' }}</label>
                            <input type="date" name="event_date" value="{{ now()->format('Y-m-d') }}" class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Time (Optional)' : 'Waktu / Jam (Opsional)' }}</label>
                            <input name="event_when" placeholder="{{ $isEn ? 'e.g. 08.00 AM' : 'Contoh: 08.00 WIB' }}" class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Location' : 'Lokasi' }}</label>
                            <input name="event_place" placeholder="{{ $isEn ? 'e.g. Main Hall' : 'Contoh: Aula Sekolah' }}" class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        </div>
                    </div>

                    <div id="post-fields-poll" class="hidden">
                        <textarea name="poll_options" rows="3" placeholder="{{ $isEn ? 'Poll options (1 option per line)' : 'Opsi poling (1 pilihan per baris)' }}" class="w-full p-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm"></textarea>
                    </div>

                    <div id="post-fields-check" class="hidden">
                        <textarea name="check_items" rows="3" placeholder="{{ $isEn ? 'Checklist items (1 item per line)' : 'Daftar item checklist (1 item per baris)' }}" class="w-full p-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'File Attachments (Optional)' : 'Lampiran Berkas (Opsional)' }}</label>
                        <input type="file" name="attachments[]" multiple class="w-full text-xs file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-[#E9E1F9] file:text-[#3E0F8D] file:font-bold">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#ECE8F4] dark:border-[#2E2647]">
                        <button type="button" onclick="closeRelaiModal('modal-create-info')" class="px-4 h-11 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] text-sm font-bold cursor-pointer">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                        <button type="submit" class="px-5 h-11 rounded-xl bg-[#3E0F8D] text-white text-sm font-bold cursor-pointer">{{ $isEn ? 'Publish Post' : 'Posting Informasi' }}</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal 4: Tambah Jadwal --}}
        <div id="modal-create-jadwal" onclick="if (event.target === this) closeRelaiModal(this.id)"
             class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-[2px]">
            <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-5 space-y-4 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-[#ECE8F4] dark:border-[#2E2647]">
                    <h2 class="font-extrabold text-lg text-[#1C1530] dark:text-[#F2EFF9]">{{ $isEn ? 'Add Class Schedule' : 'Tambah Jadwal Pelajaran' }}</h2>
                    <button type="button" onclick="closeRelaiModal('modal-create-jadwal')" aria-label="{{ $isEn ? 'Close' : 'Tutup' }}" class="w-8 h-8 rounded-lg hover:bg-[#F4F3F8] dark:hover:bg-[#211B33] text-lg font-bold cursor-pointer">&times;</button>
                </div>
                <form method="POST" action="{{ route('relai.schedules.store', $classroom->id) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Day' : 'Hari' }}</label>
                        <select name="hari" required class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm font-bold">
                            <option value="0">{{ $isEn ? 'Monday' : 'Senin' }}</option>
                            <option value="1">{{ $isEn ? 'Tuesday' : 'Selasa' }}</option>
                            <option value="2">{{ $isEn ? 'Wednesday' : 'Rabu' }}</option>
                            <option value="3">{{ $isEn ? 'Thursday' : 'Kamis' }}</option>
                            <option value="4">{{ $isEn ? 'Friday' : 'Jumat' }}</option>
                            <option value="5">{{ $isEn ? 'Saturday' : 'Sabtu' }}</option>
                            <option value="6">{{ $isEn ? 'Sunday' : 'Minggu' }}</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input name="mapel" required placeholder="{{ $isEn ? 'Subject' : 'Mata pelajaran' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        <input name="guru" required placeholder="{{ $isEn ? 'Teacher name' : 'Nama pengajar' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <input name="mulai" required placeholder="{{ $isEn ? 'Start time (e.g. 07.00)' : 'Jam mulai (misal: 07.00)' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        <input name="selesai" required placeholder="{{ $isEn ? 'End time (e.g. 08.30)' : 'Jam selesai (misal: 08.30)' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                    </div>
                    <input name="ruang" placeholder="{{ $isEn ? 'Room (e.g. Room 12)' : 'Ruang (misal: R. 12)' }}" class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#ECE8F4] dark:border-[#2E2647]">
                        <button type="button" onclick="closeRelaiModal('modal-create-jadwal')" class="px-4 h-11 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] text-sm font-bold cursor-pointer">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                        <button type="submit" class="px-5 h-11 rounded-xl bg-[#3E0F8D] text-white text-sm font-bold cursor-pointer">{{ $isEn ? 'Save Schedule' : 'Simpan Jadwal' }}</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal 5: Edit Tugas --}}
        <div id="modal-edit-tugas" onclick="if (event.target === this) closeRelaiModal(this.id)"
             class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-[2px]">
            <div class="w-full max-w-xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-5 space-y-4 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-[#ECE8F4] dark:border-[#2E2647]">
                    <h2 class="font-extrabold text-lg text-[#1C1530] dark:text-[#F2EFF9]">{{ $isEn ? 'Edit Task' : 'Edit Tugas' }}</h2>
                    <button type="button" onclick="closeRelaiModal('modal-edit-tugas')" aria-label="{{ $isEn ? 'Close' : 'Tutup' }}" class="w-8 h-8 rounded-lg hover:bg-[#F4F3F8] dark:hover:bg-[#211B33] text-lg font-bold cursor-pointer">&times;</button>
                </div>
                <form id="form-edit-tugas" method="POST" action="#" data-action-template="{{ route('relai.tasks.update', [$classroom->id, '__ID__']) }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf @method('PATCH')
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <input id="edit-tugas-ket" name="ket" required placeholder="{{ $isEn ? 'Task description...' : 'Keterangan tugas...' }}" class="sm:col-span-2 h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        <select id="edit-tugas-jenis" name="jenis" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm font-bold">
                            <option value="luring">{{ $isEn ? 'Offline (Yellow)' : 'Luring (Kuning)' }}</option>
                            <option value="daring">{{ $isEn ? 'Online (Blue)' : 'Daring (Biru)' }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Subject & Teacher' : 'Mata Pelajaran & Pengajar' }}</label>
                        <select id="edit-tugas-subject-choice" name="subject_choice" required onchange="syncSubjectFields(this, 'edit-tugas')"
                                class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                            @if($scheduleSubjects->isNotEmpty())
                                @foreach($scheduleSubjects as $subj)
                                    <option value="{{ $subj->mapel }}|||{{ $subj->guru }}">
                                        {{ $subj->mapel }}{{ $subj->guru ? ' — ' . $subj->guru : '' }}
                                    </option>
                                @endforeach
                                <option value="__manual__">{{ $isEn ? '+ Other (enter manually)' : '+ Lainnya (isi manual)' }}</option>
                            @else
                                <option value="__manual__" selected>{{ $isEn ? 'Enter subject manually' : 'Isi manual mata pelajaran' }}</option>
                            @endif
                        </select>
                    </div>

                    <div id="manual-subject-edit-tugas" class="{{ $scheduleSubjects->isNotEmpty() ? 'hidden ' : '' }}grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input id="manual-mapel-edit-tugas" name="mapel" placeholder="{{ $isEn ? 'Subject (manual)' : 'Mata pelajaran (manual)' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        <input id="manual-guru-edit-tugas" name="guru" placeholder="{{ $isEn ? 'Teacher name (manual)' : 'Nama pengajar (manual)' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Due Date & Time (Optional)' : 'Tenggat Waktu (Opsional)' }}</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input id="edit-tugas-date" type="date" name="deadline_date" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-xs">
                            <input id="edit-tugas-time" type="time" name="deadline_time" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-xs">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Add New Attachments (Optional)' : 'Tambah Lampiran Baru (Opsional)' }}</label>
                        <input type="file" name="attachments[]" multiple class="w-full text-xs file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-[#E9E1F9] file:text-[#3E0F8D] file:font-bold">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#ECE8F4] dark:border-[#2E2647]">
                        <button type="button" onclick="closeRelaiModal('modal-edit-tugas')" class="px-4 h-11 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] text-sm font-bold cursor-pointer">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                        <button type="submit" class="px-5 h-11 rounded-xl bg-[#3E0F8D] text-white text-sm font-bold cursor-pointer">{{ $isEn ? 'Save Changes' : 'Simpan Perubahan' }}</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal 6: Edit Tugas Kelompok --}}
        <div id="modal-edit-kelompok" onclick="if (event.target === this) closeRelaiModal(this.id)"
             class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-[2px]">
            <div class="w-full max-w-xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-5 space-y-4 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-[#ECE8F4] dark:border-[#2E2647]">
                    <h2 class="font-extrabold text-lg text-[#1C1530] dark:text-[#F2EFF9]">{{ $isEn ? 'Edit Group Task' : 'Edit Tugas Kelompok' }}</h2>
                    <button type="button" onclick="closeRelaiModal('modal-edit-kelompok')" aria-label="{{ $isEn ? 'Close' : 'Tutup' }}" class="w-8 h-8 rounded-lg hover:bg-[#F4F3F8] dark:hover:bg-[#211B33] text-lg font-bold cursor-pointer">&times;</button>
                </div>
                <form id="form-edit-kelompok" method="POST" action="#" data-action-template="{{ route('relai.tasks.update', [$classroom->id, '__ID__']) }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf @method('PATCH')
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <input id="edit-kelompok-ket" name="ket" required placeholder="{{ $isEn ? 'Group task title / description...' : 'Judul / keterangan tugas kelompok...' }}" class="sm:col-span-2 h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        <select id="edit-kelompok-jenis" name="jenis" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm font-bold">
                            <option value="luring">{{ $isEn ? 'Offline (Yellow)' : 'Luring (Kuning)' }}</option>
                            <option value="daring">{{ $isEn ? 'Online (Blue)' : 'Daring (Biru)' }}</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <select id="edit-kelompok-subject-choice" name="subject_choice" required onchange="syncSubjectFields(this, 'edit-kelompok')"
                                class="sm:col-span-2 h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                            @if($scheduleSubjects->isNotEmpty())
                                @foreach($scheduleSubjects as $subj)
                                    <option value="{{ $subj->mapel }}|||{{ $subj->guru }}">
                                        {{ $subj->mapel }}{{ $subj->guru ? ' — ' . $subj->guru : '' }}
                                    </option>
                                @endforeach
                                <option value="__manual__">{{ $isEn ? '+ Other (enter manually)' : '+ Lainnya (isi manual)' }}</option>
                            @else
                                <option value="__manual__" selected>{{ $isEn ? 'Enter subject manually' : 'Isi manual mata pelajaran' }}</option>
                            @endif
                        </select>
                        <input id="edit-kelompok-group-name" name="group_name" required placeholder="{{ $isEn ? 'Group name' : 'Nama kelompok' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                    </div>

                    <div id="manual-subject-edit-kelompok" class="{{ $scheduleSubjects->isNotEmpty() ? 'hidden ' : '' }}grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input id="manual-mapel-edit-kelompok" name="mapel" placeholder="{{ $isEn ? 'Subject (manual)' : 'Mata pelajaran (manual)' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        <input id="manual-guru-edit-kelompok" name="guru" placeholder="{{ $isEn ? 'Teacher name (manual)' : 'Nama pengajar (manual)' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                    </div>

                    <textarea id="edit-kelompok-members" name="group_members" rows="3" placeholder="{{ $isEn ? 'Group members (1 name per line)' : 'Daftar anggota kelompok (1 nama per baris)' }}" class="w-full p-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm"></textarea>

                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Due Date & Time (Optional)' : 'Tenggat Waktu (Opsional)' }}</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input id="edit-kelompok-date" type="date" name="deadline_date" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-xs">
                            <input id="edit-kelompok-time" type="time" name="deadline_time" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-xs">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Add New Attachments (Optional)' : 'Tambah Lampiran Baru (Opsional)' }}</label>
                        <input type="file" name="attachments[]" multiple class="w-full text-xs file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-[#E9E1F9] file:text-[#3E0F8D] file:font-bold">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#ECE8F4] dark:border-[#2E2647]">
                        <button type="button" onclick="closeRelaiModal('modal-edit-kelompok')" class="px-4 h-11 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] text-sm font-bold cursor-pointer">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                        <button type="submit" class="px-5 h-11 rounded-xl bg-[#3E0F8D] text-white text-sm font-bold cursor-pointer">{{ $isEn ? 'Save Changes' : 'Simpan Perubahan' }}</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal 7: Edit Informasi --}}
        <div id="modal-edit-info" onclick="if (event.target === this) closeRelaiModal(this.id)"
             class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-[2px]">
            <div class="w-full max-w-xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-5 space-y-4 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-[#ECE8F4] dark:border-[#2E2647]">
                    <h2 class="font-extrabold text-lg text-[#1C1530] dark:text-[#F2EFF9]">{{ $isEn ? 'Edit Info' : 'Edit Informasi' }}</h2>
                    <button type="button" onclick="closeRelaiModal('modal-edit-info')" aria-label="{{ $isEn ? 'Close' : 'Tutup' }}" class="w-8 h-8 rounded-lg hover:bg-[#F4F3F8] dark:hover:bg-[#211B33] text-lg font-bold cursor-pointer">&times;</button>
                </div>
                <form id="form-edit-info" method="POST" action="#" data-action-template="{{ route('relai.posts.update', [$classroom->id, '__ID__']) }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf @method('PATCH')
                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Post Type' : 'Jenis Informasi' }}</label>
                        <select id="edit-info-type" name="type" onchange="toggleEditPostFields(this.value)"
                                class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm font-bold">
                            <option value="text">{{ $isEn ? 'Text Announcement' : 'Pengumuman Teks' }}</option>
                            <option value="event">{{ $isEn ? 'Event / Activity' : 'Acara / Kegiatan' }}</option>
                            <option value="poll">{{ $isEn ? 'Poll / Voting' : 'Poling / Voting' }}</option>
                            <option value="check">{{ $isEn ? 'Supply Checklist' : 'Checklist Perlengkapan' }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Announcement Content' : 'Isi Pengumuman' }}</label>
                        <textarea id="edit-info-body" name="body" required rows="3" placeholder="{{ $isEn ? 'Write a class announcement or update...' : 'Tulis pengumuman atau informasi kelas...' }}"
                                  class="w-full p-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm"></textarea>
                    </div>

                    <div id="edit-post-fields-event" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Event Title' : 'Judul Acara' }}</label>
                            <input id="edit-info-event-title" name="event_title" placeholder="{{ $isEn ? 'Event title' : 'Judul acara' }}" class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Event Date' : 'Tanggal Acara' }}</label>
                            <input id="edit-info-event-date" type="date" name="event_date" class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Time (Optional)' : 'Waktu / Jam (Opsional)' }}</label>
                            <input id="edit-info-event-when" name="event_when" placeholder="{{ $isEn ? 'e.g. 08.00 AM' : 'Contoh: 08.00 WIB' }}" class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Location' : 'Lokasi' }}</label>
                            <input id="edit-info-event-place" name="event_place" placeholder="{{ $isEn ? 'Event location' : 'Lokasi acara' }}" class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        </div>
                    </div>

                    <div id="edit-post-fields-poll" class="hidden">
                        <textarea id="edit-info-poll-options" name="poll_options" rows="3" placeholder="{{ $isEn ? 'Poll options (1 option per line)' : 'Opsi poling (1 pilihan per baris)' }}" class="w-full p-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm"></textarea>
                    </div>

                    <div id="edit-post-fields-check" class="hidden">
                        <textarea id="edit-info-check-items" name="check_items" rows="3" placeholder="{{ $isEn ? 'Checklist items (1 item per line)' : 'Daftar item checklist (1 item per baris)' }}" class="w-full p-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Add New Attachments (Optional)' : 'Tambah Lampiran Baru (Opsional)' }}</label>
                        <input type="file" name="attachments[]" multiple class="w-full text-xs file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-[#E9E1F9] file:text-[#3E0F8D] file:font-bold">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#ECE8F4] dark:border-[#2E2647]">
                        <button type="button" onclick="closeRelaiModal('modal-edit-info')" class="px-4 h-11 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] text-sm font-bold cursor-pointer">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                        <button type="submit" class="px-5 h-11 rounded-xl bg-[#3E0F8D] text-white text-sm font-bold cursor-pointer">{{ $isEn ? 'Save Changes' : 'Simpan Perubahan' }}</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal 8: Edit Jadwal --}}
        <div id="modal-edit-jadwal" onclick="if (event.target === this) closeRelaiModal(this.id)"
             class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-[2px]">
            <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-5 space-y-4 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-[#ECE8F4] dark:border-[#2E2647]">
                    <h2 class="font-extrabold text-lg text-[#1C1530] dark:text-[#F2EFF9]">{{ $isEn ? 'Edit Class Schedule' : 'Edit Jadwal Pelajaran' }}</h2>
                    <button type="button" onclick="closeRelaiModal('modal-edit-jadwal')" aria-label="{{ $isEn ? 'Close' : 'Tutup' }}" class="w-8 h-8 rounded-lg hover:bg-[#F4F3F8] dark:hover:bg-[#211B33] text-lg font-bold cursor-pointer">&times;</button>
                </div>
                <form id="form-edit-jadwal" method="POST" action="#" data-action-template="{{ route('relai.schedules.update', [$classroom->id, '__ID__']) }}" class="space-y-3">
                    @csrf @method('PATCH')
                    <div>
                        <label class="block text-xs font-bold text-[#5B5670] dark:text-[#A89FC4] mb-1">{{ $isEn ? 'Day' : 'Hari' }}</label>
                        <select id="edit-jadwal-hari" name="hari" required class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm font-bold">
                            <option value="0">{{ $isEn ? 'Monday' : 'Senin' }}</option>
                            <option value="1">{{ $isEn ? 'Tuesday' : 'Selasa' }}</option>
                            <option value="2">{{ $isEn ? 'Wednesday' : 'Rabu' }}</option>
                            <option value="3">{{ $isEn ? 'Thursday' : 'Kamis' }}</option>
                            <option value="4">{{ $isEn ? 'Friday' : 'Jumat' }}</option>
                            <option value="5">{{ $isEn ? 'Saturday' : 'Sabtu' }}</option>
                            <option value="6">{{ $isEn ? 'Sunday' : 'Minggu' }}</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input id="edit-jadwal-mapel" name="mapel" required placeholder="{{ $isEn ? 'Subject' : 'Mata pelajaran' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        <input id="edit-jadwal-guru" name="guru" required placeholder="{{ $isEn ? 'Teacher name' : 'Nama pengajar' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <input id="edit-jadwal-mulai" name="mulai" required placeholder="{{ $isEn ? 'Start time (e.g. 07.00)' : 'Jam mulai (misal: 07.00)' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                        <input id="edit-jadwal-selesai" name="selesai" required placeholder="{{ $isEn ? 'End time (e.g. 08.30)' : 'Jam selesai (misal: 08.30)' }}" class="h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                    </div>
                    <input id="edit-jadwal-ruang" name="ruang" placeholder="{{ $isEn ? 'Room (e.g. Room 12)' : 'Ruang (misal: R. 12)' }}" class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#ECE8F4] dark:border-[#2E2647]">
                        <button type="button" onclick="closeRelaiModal('modal-edit-jadwal')" class="px-4 h-11 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] text-sm font-bold cursor-pointer">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                        <button type="submit" class="px-5 h-11 rounded-xl bg-[#3E0F8D] text-white text-sm font-bold cursor-pointer">{{ $isEn ? 'Save Changes' : 'Simpan Perubahan' }}</button>
                    </div>
                </form>
            </div>
        </div>

    @endif

    {{-- Footbar Navigasi Mobile --}}
    <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white dark:bg-[#181326] border-t border-[#DDD6EC] dark:border-[#2E2647] z-30">
        <div class="grid grid-cols-5 h-[72px]">
            @foreach($navTabs as $key => $label)
                <a href="{{ route('relai.class', ['classroom' => $classroom->id, 'tab' => $key]) }}"
                   class="flex flex-col items-center justify-center gap-1 text-[11px] {{ $tab === $key ? 'font-extrabold text-[#3E0F8D] dark:text-[#E4DA72]' : 'font-semibold text-[#5B5670] dark:text-[#A89FC4]' }}">
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </div>
    </nav>
    <script>
        function copyClassCode(code, btn) {
            function markCopied() {
                if (!btn) return;
                var prev = btn.dataset.prevLabel || btn.textContent.trim();
                btn.dataset.prevLabel = prev;
                btn.textContent = btn.dataset.copiedLabel || 'Copied!';
                setTimeout(function () {
                    btn.textContent = prev;
                }, 1800);
            }
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(code).then(markCopied).catch(function () {
                    fallbackCopyText(code, markCopied);
                });
            } else {
                fallbackCopyText(code, markCopied);
            }
        }

        function fallbackCopyText(text, onSuccess) {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            try {
                document.execCommand('copy');
                if (onSuccess) onSuccess();
            } catch (err) {}
            document.body.removeChild(ta);
        }

        function openRelaiModal(id) {
            var modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            var firstInput = modal.querySelector('input:not([type="hidden"]), select, textarea');
            if (firstInput) setTimeout(function () { firstInput.focus(); }, 40);
        }

        function closeRelaiModal(id) {
            var modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        document.addEventListener('keydown', function (e) {
            if (e.key !== 'Escape') return;
            [
                'modal-create-tugas', 'modal-create-kelompok', 'modal-create-info', 'modal-create-jadwal',
                'modal-edit-tugas', 'modal-edit-kelompok', 'modal-edit-info', 'modal-edit-jadwal',
                'modal-add-class', 'modal-profile-settings'
            ]
                .forEach(function (id) {
                    var el = document.getElementById(id);
                    if (el && !el.classList.contains('hidden')) {
                        closeRelaiModal(id);
                    }
                });
        });

        function togglePostFields(val) {
            document.getElementById('post-fields-event').classList.toggle('hidden', val !== 'event');
            document.getElementById('post-fields-poll').classList.toggle('hidden', val !== 'poll');
            document.getElementById('post-fields-check').classList.toggle('hidden', val !== 'check');
        }

        function toggleEditPostFields(val) {
            document.getElementById('edit-post-fields-event').classList.toggle('hidden', val !== 'event');
            document.getElementById('edit-post-fields-poll').classList.toggle('hidden', val !== 'poll');
            document.getElementById('edit-post-fields-check').classList.toggle('hidden', val !== 'check');
        }

        function syncSubjectFields(selectEl, prefix) {
            var wrap = document.getElementById('manual-subject-' + prefix);
            var mapelInput = document.getElementById('manual-mapel-' + prefix);
            var guruInput = document.getElementById('manual-guru-' + prefix);
            var isManual = selectEl.value === '__manual__';
            if (wrap) wrap.classList.toggle('hidden', !isManual);
            if (mapelInput) {
                mapelInput.required = isManual;
                if (!isManual && selectEl.value.indexOf('|||') !== -1) {
                    var parts = selectEl.value.split('|||');
                    mapelInput.value = parts[0] || '';
                    if (guruInput) guruInput.value = parts[1] || '';
                    mapelInput.dataset.wasAuto = '1';
                } else if (isManual && mapelInput.dataset.wasAuto === '1') {
                    mapelInput.value = '';
                    if (guruInput) guruInput.value = '';
                    mapelInput.dataset.wasAuto = '0';
                }
            }
        }

        function openEditTaskModal(btn, kind) {
            var data = JSON.parse(btn.dataset.payload || '{}');
            var prefix = 'edit-' + kind;
            var form = document.getElementById('form-' + prefix);
            if (!form) return;
            form.action = form.dataset.actionTemplate.replace('__ID__', data.id);
            document.getElementById(prefix + '-ket').value = data.ket || '';
            document.getElementById(prefix + '-jenis').value = data.jenis || 'luring';
            document.getElementById(prefix + '-date').value = data.deadline_date || '';
            document.getElementById(prefix + '-time').value = data.deadline_time || '';

            if (kind === 'kelompok') {
                document.getElementById('edit-kelompok-group-name').value = data.group_name || '';
                document.getElementById('edit-kelompok-members').value = data.group_members || '';
            }

            var selectEl = document.getElementById(prefix + '-subject-choice');
            var manualMapel = document.getElementById('manual-mapel-' + prefix);
            var manualGuru = document.getElementById('manual-guru-' + prefix);
            var targetExact = (data.mapel || '') + '|||' + (data.guru || '');
            var matchedValue = null;

            Array.from(selectEl.options).forEach(function (opt) {
                if (opt.value === targetExact) matchedValue = opt.value;
            });
            if (!matchedValue && data.mapel) {
                Array.from(selectEl.options).forEach(function (opt) {
                    if (opt.value.indexOf(data.mapel + '|||') === 0) matchedValue = opt.value;
                });
            }

            if (matchedValue) {
                selectEl.value = matchedValue;
            } else {
                selectEl.value = '__manual__';
                if (manualMapel) {
                    manualMapel.dataset.wasAuto = '0';
                    manualMapel.value = data.mapel || '';
                }
                if (manualGuru) manualGuru.value = data.guru || '';
            }
            syncSubjectFields(selectEl, prefix);
            openRelaiModal('modal-' + prefix);
        }

        function openEditPostModal(btn) {
            var data = JSON.parse(btn.dataset.payload || '{}');
            var form = document.getElementById('form-edit-info');
            if (!form) return;
            form.action = form.dataset.actionTemplate.replace('__ID__', data.id);
            var typeSelect = document.getElementById('edit-info-type');
            typeSelect.value = data.type || 'text';
            toggleEditPostFields(typeSelect.value);
            document.getElementById('edit-info-body').value = data.body || '';
            document.getElementById('edit-info-event-title').value = data.event_title || '';
            document.getElementById('edit-info-event-date').value = data.event_date || '';
            document.getElementById('edit-info-event-when').value = data.event_when || '';
            document.getElementById('edit-info-event-place').value = data.event_place || '';
            document.getElementById('edit-info-poll-options').value = data.poll_options || '';
            document.getElementById('edit-info-check-items').value = data.check_items || '';
            openRelaiModal('modal-edit-info');
        }

        function openEditScheduleModal(btn) {
            var data = JSON.parse(btn.dataset.payload || '{}');
            var form = document.getElementById('form-edit-jadwal');
            if (!form) return;
            form.action = form.dataset.actionTemplate.replace('__ID__', data.id);
            document.getElementById('edit-jadwal-hari').value = String(data.hari ?? 0);
            document.getElementById('edit-jadwal-mapel').value = data.mapel || '';
            document.getElementById('edit-jadwal-guru').value = data.guru || '';
            document.getElementById('edit-jadwal-mulai').value = data.mulai || '';
            document.getElementById('edit-jadwal-selesai').value = data.selesai || '';
            document.getElementById('edit-jadwal-ruang').value = data.ruang || '';
            openRelaiModal('modal-edit-jadwal');
        }
    </script>
@endsection
