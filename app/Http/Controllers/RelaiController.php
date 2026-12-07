<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\CheckItem;
use App\Models\Classroom;
use App\Models\PollOption;
use App\Models\PollVote;
use App\Models\Post;
use App\Models\PushSubscription;
use App\Models\Schedule;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RelaiController extends Controller
{
    public function home(Request $request)
    {
        $user = $request->user();
        Carbon::setLocale($user->preferred_lang ?? 'id');
        $mode = $request->query('mode', 'diikuti');
        $classes = Classroom::forUser($user, $mode)->get();
        $diikutiCount = Classroom::forUser($user, 'diikuti')->count();
        $dikelolaCount = Classroom::forUser($user, 'dikelola')->count();

        return view('relai.home', compact('classes', 'mode', 'diikutiCount', 'dikelolaCount'));
    }

    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'preferred_lang' => ['nullable', 'in:id,en'],
            'preferred_theme' => ['nullable', 'in:light,dark'],
        ]);

        $request->user()->update(array_filter($validated));

        return back();
    }

    public function storeClassroom(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'school' => ['nullable', 'string', 'max:120'],
            'academic_year' => ['nullable', 'string', 'max:30'],
            'color' => ['nullable', 'string', 'max:16'],
        ]);

        $user = $request->user();
        $code = strtoupper(Str::random(3)) . '-' . random_int(100, 999);

        $classroom = Classroom::create([
            'leader_id' => $user->id,
            'name' => $validated['name'],
            'ab' => User::makeInitials($validated['name']),
            'description' => $validated['description'] ?? null,
            'school' => $validated['school'] ?? 'SMK Negeri 1',
            'academic_year' => $validated['academic_year'] ?? '2026/2027',
            'color' => $validated['color'] ?? '#3E0F8D',
            'code' => $code,
        ]);

        $classroom->members()->attach($user->id, ['role' => 'ketua']);

        return redirect()->route('relai.class', ['classroom' => $classroom->id, 'tab' => 'tugas']);
    }

    public function joinClassroom(Request $request)
    {
        $isEn = ($request->user()->preferred_lang ?? 'id') === 'en';
        $validated = $request->validate(['code' => ['required', 'string']]);
        $classroom = Classroom::whereRaw('UPPER(code) = ?', [strtoupper(trim($validated['code']))])->first();

        if (! $classroom) {
            return back()->withErrors([
                'code' => $isEn ? 'Class code not found.' : 'Kode kelas tidak ditemukan.',
            ]);
        }

        $classroom->members()->syncWithoutDetaching([
            $request->user()->id => ['role' => 'anggota'],
        ]);

        return redirect()->route('relai.class', ['classroom' => $classroom->id, 'tab' => 'tugas']);
    }

    public function showClass(Request $request, Classroom $classroom)
    {
        $user = $request->user();
        Carbon::setLocale($user->preferred_lang ?? 'id');
        abort_unless($classroom->members()->where('users.id', $user->id)->exists(), 403);

        $tab = $request->query('tab', 'tugas');
        $mode = $classroom->leader_id === $user->id ? 'dikelola' : 'diikuti';
        $classes = Classroom::forUser($user, $mode)->get();
        $diikutiCount = Classroom::forUser($user, 'diikuti')->count();
        $dikelolaCount = Classroom::forUser($user, 'dikelola')->count();

        $classroom->load([
            'leader',
            'members',
            'pendingInvites',
            'tasks.attachments',
            'groupTasks.attachments',
            'groupTasks.groupMembers',
            'posts.author',
            'posts.pollOptions',
            'posts.checkItems',
            'posts.attachments',
            'schedules',
        ]);

        $sortedSchedules = $classroom->schedules
            ->sortBy(fn ($s) => sprintf(
                '%02d-%04d-%04d',
                (int) $s->hari,
                $this->parseTimeMinutes($s->mulai),
                $this->parseTimeMinutes($s->selesai)
            ))
            ->values();
        $classroom->setRelation('schedules', $sortedSchedules);

        $groupTasksBySubject = $classroom->groupTasks
            ->sortBy('mapel', SORT_NATURAL | SORT_FLAG_CASE)
            ->groupBy('mapel');

        $scheduleSubjects = $sortedSchedules
            ->unique(fn ($s) => mb_strtolower(trim($s->mapel)) . '|' . mb_strtolower(trim((string) $s->guru)))
            ->sortBy('mapel', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $allIds = $classroom->tasks->pluck('id')->merge($classroom->groupTasks->pluck('id'));
        $completedTaskIds = $user->completedTasks()
            ->whereIn('tasks.id', $allIds)
            ->pluck('tasks.id')
            ->flip();

        $userVotes = PollVote::where('user_id', $user->id)
            ->whereIn('post_id', $classroom->posts->pluck('id'))
            ->pluck('poll_option_id', 'post_id');

        return view('relai.class', compact(
            'classroom',
            'classes',
            'mode',
            'tab',
            'diikutiCount',
            'dikelolaCount',
            'completedTaskIds',
            'groupTasksBySubject',
            'scheduleSubjects',
            'userVotes'
        ));
    }

    public function toggleTask(Request $request, Classroom $classroom, Task $task)
    {
        abort_unless($task->classroom_id === $classroom->id, 404);
        // Status centang selesai hanya milik user yang login (tabel pivot task_completions)
        $request->user()->completedTasks()->toggle($task->id);

        return back();
    }

    public function storeTask(Request $request, Classroom $classroom)
    {
        abort_unless($classroom->leader_id === $request->user()->id, 403);

        $subjectChoice = (string) $request->input('subject_choice', '');
        if ($subjectChoice !== '' && $subjectChoice !== '__manual__' && str_contains($subjectChoice, '|||')) {
            [$chosenMapel, $chosenGuru] = array_pad(explode('|||', $subjectChoice, 2), 2, '');
            $request->merge([
                'mapel' => trim($chosenMapel),
                'guru' => trim($chosenGuru),
            ]);
        }

        $validated = $request->validate([
            'category' => ['required', 'in:tugas,kelompok'],
            'ket' => ['required', 'string', 'max:255'],
            'mapel' => ['required', 'string', 'max:100'],
            'guru' => ['nullable', 'string', 'max:100'],
            'jenis' => ['required', 'in:luring,daring'],
            'deadline_date' => ['nullable', 'date'],
            'deadline_time' => ['nullable', 'date_format:H:i'],
            'group_name' => ['nullable', 'string', 'max:120'],
            'group_members' => ['nullable', 'string'],
            'attachments.*' => ['nullable', 'file', 'max:10240'],
        ]);

        $task = $classroom->allTasks()->create([
            'category' => $validated['category'],
            'ket' => $validated['ket'],
            'mapel' => $validated['mapel'],
            'guru' => $validated['guru'] ?? null,
            'jenis' => $validated['jenis'],
            'deadline_date' => $validated['deadline_date'] ?? null,
            'deadline_time' => $validated['deadline_time'] ?? null,
            'group_name' => $validated['group_name'] ?? null,
        ]);

        if ($validated['category'] === 'kelompok' && ! empty($validated['group_members'])) {
            $members = collect(preg_split('/\r\n|\r|\n/', $validated['group_members']))
                ->map(fn ($m) => trim($m))
                ->filter()
                ->map(fn ($m) => ['member_name' => $m])
                ->all();
            if (! empty($members)) {
                $task->groupMembers()->createMany($members);
            }
        }

        $this->storeAttachments($request, 'task', $task->id);
        $this->sendTaskPushNotifications($classroom, $task, $request->user());

        return redirect()->route('relai.class', [
            'classroom' => $classroom->id,
            'tab' => $validated['category'] === 'kelompok' ? 'kelompok' : 'tugas',
        ]);
    }

    public function updateTask(Request $request, Classroom $classroom, Task $task)
    {
        abort_unless($classroom->leader_id === $request->user()->id && $task->classroom_id === $classroom->id, 403);

        $subjectChoice = (string) $request->input('subject_choice', '');
        if ($subjectChoice !== '' && $subjectChoice !== '__manual__' && str_contains($subjectChoice, '|||')) {
            [$chosenMapel, $chosenGuru] = array_pad(explode('|||', $subjectChoice, 2), 2, '');
            $request->merge([
                'mapel' => trim($chosenMapel),
                'guru' => trim($chosenGuru),
            ]);
        }

        $validated = $request->validate([
            'ket' => ['required', 'string', 'max:255'],
            'mapel' => ['required', 'string', 'max:100'],
            'guru' => ['nullable', 'string', 'max:100'],
            'jenis' => ['required', 'in:luring,daring'],
            'deadline_date' => ['nullable', 'date'],
            'deadline_time' => ['nullable', 'date_format:H:i'],
            'group_name' => ['nullable', 'string', 'max:120'],
            'group_members' => ['nullable', 'string'],
            'attachments.*' => ['nullable', 'file', 'max:10240'],
        ]);

        $task->update([
            'ket' => $validated['ket'],
            'mapel' => $validated['mapel'],
            'guru' => $validated['guru'] ?? null,
            'jenis' => $validated['jenis'],
            'deadline_date' => $validated['deadline_date'] ?? null,
            'deadline_time' => $validated['deadline_time'] ?? null,
            'group_name' => $task->category === 'kelompok' ? ($validated['group_name'] ?? null) : null,
        ]);

        if ($task->category === 'kelompok') {
            $task->groupMembers()->delete();
            if (! empty($validated['group_members'])) {
                $members = collect(preg_split('/\r\n|\r|\n/', $validated['group_members']))
                    ->map(fn ($m) => trim($m))
                    ->filter()
                    ->map(fn ($m) => ['member_name' => $m])
                    ->all();
                if (! empty($members)) {
                    $task->groupMembers()->createMany($members);
                }
            }
        }

        $this->storeAttachments($request, 'task', $task->id);

        $isEn = ($request->user()->preferred_lang ?? 'id') === 'en';

        return redirect()
            ->route('relai.class', [
                'classroom' => $classroom->id,
                'tab' => $task->category === 'kelompok' ? 'kelompok' : 'tugas',
            ])
            ->with('status', $task->category === 'kelompok'
                ? ($isEn ? 'Group task updated successfully.' : 'Tugas kelompok berhasil diperbarui.')
                : ($isEn ? 'Task updated successfully.' : 'Tugas berhasil diperbarui.'));
    }

    public function destroyTask(Request $request, Classroom $classroom, Task $task)
    {
        abort_unless($classroom->leader_id === $request->user()->id && $task->classroom_id === $classroom->id, 403);
        $task->delete();

        return back();
    }

    public function storePost(Request $request, Classroom $classroom)
    {
        abort_unless($classroom->leader_id === $request->user()->id, 403);

        $validated = $request->validate([
            'type' => ['required', 'in:text,image,poll,check,event'],
            'body' => ['required', 'string'],
            'event_title' => ['nullable', 'string', 'max:160'],
            'event_date' => ['nullable', 'date'],
            'event_when' => ['nullable', 'string', 'max:120'],
            'event_place' => ['nullable', 'string', 'max:120'],
            'poll_options' => ['nullable', 'string'],
            'check_items' => ['nullable', 'string'],
            'attachments.*' => ['nullable', 'file', 'max:10240'],
        ]);

        $lang = $request->user()->preferred_lang ?? 'id';
        $eventAttrs = $this->resolveEventAttributes($validated, null, $lang);

        $post = $classroom->posts()->create(array_merge([
            'author_id' => $request->user()->id,
            'type' => $validated['type'],
            'body' => $validated['body'],
        ], $eventAttrs));

        if ($validated['type'] === 'poll' && ! empty($validated['poll_options'])) {
            foreach (preg_split('/\r\n|\r|\n/', $validated['poll_options']) as $opt) {
                if (trim($opt) !== '') {
                    $post->pollOptions()->create(['label' => trim($opt), 'votes_count' => 0]);
                }
            }
        }

        if ($validated['type'] === 'check' && ! empty($validated['check_items'])) {
            foreach (preg_split('/\r\n|\r|\n/', $validated['check_items']) as $label) {
                if (trim($label) !== '') {
                    $post->checkItems()->create(['label' => trim($label), 'is_checked' => false]);
                }
            }
        }

        $this->storeAttachments($request, 'post', $post->id);

        return redirect()->route('relai.class', ['classroom' => $classroom->id, 'tab' => 'info']);
    }

    public function votePoll(Request $request, Classroom $classroom, Post $post)
    {
        $validated = $request->validate(['poll_option_id' => ['required', 'exists:poll_options,id']]);
        $userId = $request->user()->id;

        DB::transaction(function () use ($userId, $post, $validated) {
            $existing = PollVote::where('user_id', $userId)->where('post_id', $post->id)->first();
            if ($existing) {
                PollOption::where('id', $existing->poll_option_id)->decrement('votes_count');
                $existing->update(['poll_option_id' => $validated['poll_option_id']]);
            } else {
                PollVote::create([
                    'user_id' => $userId,
                    'post_id' => $post->id,
                    'poll_option_id' => $validated['poll_option_id'],
                ]);
            }
            PollOption::where('id', $validated['poll_option_id'])->increment('votes_count');
        });

        return back();
    }

    public function toggleCheckItem(Classroom $classroom, CheckItem $item)
    {
        $item->update(['is_checked' => ! $item->is_checked]);
        return back();
    }

    public function updatePost(Request $request, Classroom $classroom, Post $post)
    {
        abort_unless($classroom->leader_id === $request->user()->id && $post->classroom_id === $classroom->id, 403);

        $validated = $request->validate([
            'type' => ['required', 'in:text,image,poll,check,event'],
            'body' => ['required', 'string'],
            'event_title' => ['nullable', 'string', 'max:160'],
            'event_date' => ['nullable', 'date'],
            'event_when' => ['nullable', 'string', 'max:120'],
            'event_place' => ['nullable', 'string', 'max:120'],
            'poll_options' => ['nullable', 'string'],
            'check_items' => ['nullable', 'string'],
            'attachments.*' => ['nullable', 'file', 'max:10240'],
        ]);

        $lang = $request->user()->preferred_lang ?? 'id';
        DB::transaction(function () use ($post, $validated, $lang) {
            $eventAttrs = $this->resolveEventAttributes($validated, $post, $lang);
            $post->update(array_merge([
                'type' => $validated['type'],
                'body' => $validated['body'],
            ], $eventAttrs));

            if ($validated['type'] === 'poll') {
                $labels = collect(preg_split('/\r\n|\r|\n/', (string) ($validated['poll_options'] ?? '')))
                    ->map(fn ($o) => trim($o))
                    ->filter()
                    ->values();
                $existingByLabel = $post->pollOptions()->get()->keyBy(fn ($o) => mb_strtolower($o->label));
                $keptKeys = [];
                foreach ($labels as $label) {
                    $key = mb_strtolower($label);
                    $keptKeys[] = $key;
                    if (! $existingByLabel->has($key)) {
                        $post->pollOptions()->create(['label' => $label, 'votes_count' => 0]);
                    } else {
                        $existingByLabel->get($key)->update(['label' => $label]);
                    }
                }
                foreach ($existingByLabel as $key => $opt) {
                    if (! in_array($key, $keptKeys, true)) {
                        $opt->delete();
                    }
                }
            } else {
                $post->pollOptions()->delete();
            }

            if ($validated['type'] === 'check') {
                $labels = collect(preg_split('/\r\n|\r|\n/', (string) ($validated['check_items'] ?? '')))
                    ->map(fn ($i) => trim($i))
                    ->filter()
                    ->values();
                $existingByLabel = $post->checkItems()->get()->keyBy(fn ($i) => mb_strtolower($i->label));
                $keptKeys = [];
                foreach ($labels as $label) {
                    $key = mb_strtolower($label);
                    $keptKeys[] = $key;
                    if (! $existingByLabel->has($key)) {
                        $post->checkItems()->create(['label' => $label, 'is_checked' => false]);
                    } else {
                        $existingByLabel->get($key)->update(['label' => $label]);
                    }
                }
                foreach ($existingByLabel as $key => $item) {
                    if (! in_array($key, $keptKeys, true)) {
                        $item->delete();
                    }
                }
            } else {
                $post->checkItems()->delete();
            }
        });

        $this->storeAttachments($request, 'post', $post->id);

        $isEn = ($request->user()->preferred_lang ?? 'id') === 'en';

        return redirect()
            ->route('relai.class', ['classroom' => $classroom->id, 'tab' => 'info'])
            ->with('status', $isEn ? 'Announcement updated successfully.' : 'Informasi berhasil diperbarui.');
    }

    public function destroyPost(Request $request, Classroom $classroom, Post $post)
    {
        abort_unless($classroom->leader_id === $request->user()->id && $post->classroom_id === $classroom->id, 403);
        $post->delete();
        return back();
    }

    public function storeSchedule(Request $request, Classroom $classroom)
    {
        abort_unless($classroom->leader_id === $request->user()->id, 403);

        $validated = $request->validate([
            'hari' => ['required', 'integer', 'between:0,6'],
            'mapel' => ['required', 'string', 'max:100'],
            'guru' => ['required', 'string', 'max:100'],
            'mulai' => ['required', 'string', 'max:10'],
            'selesai' => ['required', 'string', 'max:10'],
            'ruang' => ['nullable', 'string', 'max:60'],
        ]);

        $validated['mulai'] = $this->normalizeTimeLabel($validated['mulai']);
        $validated['selesai'] = $this->normalizeTimeLabel($validated['selesai']);

        $classroom->schedules()->create($validated);

        return redirect()->route('relai.class', ['classroom' => $classroom->id, 'tab' => 'jadwal']);
    }

    public function updateSchedule(Request $request, Classroom $classroom, Schedule $schedule)
    {
        abort_unless($classroom->leader_id === $request->user()->id && $schedule->classroom_id === $classroom->id, 403);

        $validated = $request->validate([
            'hari' => ['required', 'integer', 'between:0,6'],
            'mapel' => ['required', 'string', 'max:100'],
            'guru' => ['required', 'string', 'max:100'],
            'mulai' => ['required', 'string', 'max:10'],
            'selesai' => ['required', 'string', 'max:10'],
            'ruang' => ['nullable', 'string', 'max:60'],
        ]);

        $validated['mulai'] = $this->normalizeTimeLabel($validated['mulai']);
        $validated['selesai'] = $this->normalizeTimeLabel($validated['selesai']);

        $schedule->update($validated);

        $isEn = ($request->user()->preferred_lang ?? 'id') === 'en';

        return redirect()
            ->route('relai.class', ['classroom' => $classroom->id, 'tab' => 'jadwal'])
            ->with('status', $isEn ? 'Schedule updated successfully.' : 'Jadwal berhasil diperbarui.');
    }

    public function destroySchedule(Request $request, Classroom $classroom, Schedule $schedule)
    {
        abort_unless($classroom->leader_id === $request->user()->id && $schedule->classroom_id === $classroom->id, 403);
        $schedule->delete();
        return back();
    }

    public function inviteMember(Request $request, Classroom $classroom)
    {
        abort_unless($classroom->leader_id === $request->user()->id, 403);
        $validated = $request->validate(['email' => ['required', 'email', 'max:160']]);
        $classroom->pendingInvites()->firstOrCreate(['email' => $validated['email']], ['role' => 'Anggota']);

        return redirect()
            ->route('relai.class', ['classroom' => $classroom->id, 'tab' => 'orang'])
            ->with('status', 'Undangan untuk ' . $validated['email'] . ' disimpan. Klik "Kirim Email" untuk mengirim kode kelas.');
    }

    public function kickMember(Request $request, Classroom $classroom, User $user)
    {
        abort_unless($classroom->leader_id === $request->user()->id && $user->id !== $classroom->leader_id, 403);
        $classroom->members()->detach($user->id);
        return back();
    }

    public function transferLeader(Request $request, Classroom $classroom)
    {
        abort_unless($classroom->leader_id === $request->user()->id, 403);
        $validated = $request->validate(['next_leader_id' => ['required', 'exists:users,id']]);

        DB::transaction(function () use ($classroom, $request, $validated) {
            $classroom->update(['leader_id' => $validated['next_leader_id']]);
            $classroom->members()->updateExistingPivot($request->user()->id, ['role' => 'anggota']);
            $classroom->members()->updateExistingPivot($validated['next_leader_id'], ['role' => 'ketua']);
        });

        return redirect()->route('relai.class', ['classroom' => $classroom->id, 'tab' => 'orang']);
    }

    public function leaveClassroom(Request $request, Classroom $classroom)
    {
        abort_if($classroom->leader_id === $request->user()->id, 403);
        $classroom->members()->detach($request->user()->id);
        return redirect()->route('relai.home');
    }

    public function destroyClassroom(Request $request, Classroom $classroom)
    {
        abort_unless($classroom->leader_id === $request->user()->id, 403);
        $classroom->delete();
        return redirect()->route('relai.home');
    }

    private function storeAttachments(Request $request, string $type, int $id): void
    {
        if (! $request->hasFile('attachments')) {
            return;
        }
        foreach ($request->file('attachments') as $file) {
            if (! $file) {
                continue;
            }
            $path = $file->store('relai/attachments', 'public');
            $isImage = str_starts_with((string) $file->getMimeType(), 'image/');
            $kb = max(1, (int) round($file->getSize() / 1024));
            Attachment::create([
                'attachable_type' => $type,
                'attachable_id' => $id,
                'name' => $file->getClientOriginalName(),
                'kind' => $isImage ? 'image' : 'file',
                'size_label' => $kb >= 1024 ? number_format($kb / 1024, 1) . ' MB' : $kb . ' KB',
                'file_path' => $path,
            ]);
        }
    }

    private function parseTimeMinutes(?string $time): int
    {
        $raw = trim((string) $time);
        if (preg_match('/(\d{1,2})\D+(\d{1,2})/', $raw, $m)) {
            return ((int) $m[1]) * 60 + (int) $m[2];
        }
        if (preg_match('/(\d{1,2})/', $raw, $m)) {
            return ((int) $m[1]) * 60;
        }
        return 9999;
    }

    private function normalizeTimeLabel(string $time): string
    {
        $raw = trim($time);
        if (preg_match('/^(\d{1,2})\D+(\d{1,2})$/', $raw, $m)) {
            return sprintf('%02d.%02d', (int) $m[1], (int) $m[2]);
        }
        return $raw;
    }

    private function resolveEventAttributes(array $validated, ?Post $existing = null, string $lang = 'id'): array
    {
        if ($validated['type'] !== 'event') {
            return [
                'event_title' => null,
                'event_when' => null,
                'event_place' => null,
                'event_month' => null,
                'event_day' => null,
            ];
        }

        $isEn = $lang === 'en';
        $monthAbbr = $isEn
            ? [1 => 'JAN', 2 => 'FEB', 3 => 'MAR', 4 => 'APR', 5 => 'MAY', 6 => 'JUN', 7 => 'JUL', 8 => 'AUG', 9 => 'SEP', 10 => 'OCT', 11 => 'NOV', 12 => 'DEC']
            : [1 => 'JAN', 2 => 'FEB', 3 => 'MAR', 4 => 'APR', 5 => 'MEI', 6 => 'JUN', 7 => 'JUL', 8 => 'AGU', 9 => 'SEP', 10 => 'OKT', 11 => 'NOV', 12 => 'DES'];
        $shortMonths = $isEn
            ? [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec']
            : [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
        $dayNames = $isEn
            ? ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']
            : ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        $date = ! empty($validated['event_date']) ? Carbon::parse($validated['event_date']) : null;
        $rawWhen = trim((string) ($validated['event_when'] ?? ''));
        $cleanTime = trim((string) preg_replace('/^(?:Minggu|Senin|Selasa|Rabu|Kamis|Jumat|Sabtu|Sunday|Monday|Tuesday|Wednesday|Thursday|Friday|Saturday),\s+\d{1,2}\s+[A-Za-z]+\s+\d{4}(?:\s*·\s*)?/u', '', $rawWhen));

        if ($date) {
            $dateLabel = $dayNames[$date->dayOfWeek] . ', ' . $date->format('j') . ' ' . $shortMonths[$date->month] . ' ' . $date->format('Y');
            $eventWhen = $cleanTime !== '' ? $dateLabel . ' · ' . $cleanTime : $dateLabel;
            $eventMonth = $monthAbbr[$date->month] ?? strtoupper($date->format('M'));
            $eventDay = $date->format('d');
        } else {
            $eventWhen = $rawWhen !== '' ? $rawWhen : ($existing?->event_when ?: null);
            $eventMonth = $existing?->event_month ?: ($monthAbbr[(int) now()->format('n')] ?? strtoupper(now()->format('M')));
            $eventDay = $existing?->event_day ?: now()->format('d');
        }

        return [
            'event_title' => trim((string) ($validated['event_title'] ?? '')) ?: ($isEn ? 'Class Event' : 'Kegiatan Kelas'),
            'event_when' => $eventWhen,
            'event_place' => trim((string) ($validated['event_place'] ?? '')) ?: null,
            'event_month' => $eventMonth,
            'event_day' => $eventDay,
        ];
    }
    public function storePushSubscription(Request $request)
    {
        $validated = $request->validate([
            'endpoint' => ['required', 'url', 'max:2000'],
            'keys.p256dh' => ['required', 'string', 'max:512'],
            'keys.auth' => ['required', 'string', 'max:512'],
            'contentEncoding' => ['nullable', 'string', 'max:32'],
        ]);

        PushSubscription::updateOrCreate(
            ['endpoint' => $validated['endpoint']],
            [
                'user_id' => $request->user()->id,
                'public_key' => $validated['keys']['p256dh'],
                'auth_token' => $validated['keys']['auth'],
                'content_encoding' => $validated['contentEncoding'] ?? 'aes128gcm',
                'user_agent' => Str::limit((string) $request->userAgent(), 255, ''),
            ]
        );

        return response()->json(['ok' => true]);
    }

    public function destroyPushSubscription(Request $request)
    {
        $validated = $request->validate([
            'endpoint' => ['required', 'string', 'max:2000'],
        ]);

        PushSubscription::where('user_id', $request->user()->id)
            ->where('endpoint', $validated['endpoint'])
            ->delete();

        return response()->json(['ok' => true]);
    }

    public function testPushNotification(Request $request)
    {
        $user = $request->user();
        $isEn = ($user->preferred_lang ?? 'id') === 'en';

        if (! class_exists(\Minishlink\WebPush\WebPush::class)) {
            return response()->json([
                'ok' => false,
                'message' => $isEn
                    ? 'Web Push library is not installed yet. Run: composer update'
                    : 'Library Web Push belum terpasang. Jalankan: composer update',
            ], 422);
        }

        if (! config('app.vapid.public_key') || ! config('app.vapid.private_key')) {
            return response()->json([
                'ok' => false,
                'message' => $isEn
                    ? 'VAPID keys are empty. Run: php artisan relai:vapid'
                    : 'Kunci VAPID belum dibuat. Jalankan: php artisan relai:vapid',
            ], 422);
        }

        $subs = $user->pushSubscriptions()->get();
        if ($subs->isEmpty()) {
            return response()->json([
                'ok' => false,
                'message' => $isEn
                    ? 'Enable task notifications on this browser first.'
                    : 'Aktifkan notifikasi tugas di browser ini terlebih dahulu.',
            ], 422);
        }

        try {
            $sent = $this->dispatchWebPush($subs, fn () => [
                'title' => $isEn ? 'Relai Task Notifications Active' : 'Notifikasi Tugas Relai Aktif',
                'body' => $isEn
                    ? 'You will receive alerts here whenever a new task is posted, even when Relai is closed.'
                    : 'Kamu akan menerima pengingat di sini setiap ada tugas baru, walau browser sedang ditutup.',
                'url' => route('relai.home'),
                'tag' => 'relai-test-' . $user->id,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Relai WebPush test failed: ' . $e->getMessage());
            $msg = $e->getMessage();
            if (str_contains($msg, 'Unable to create the local key')) {
                $msg = $isEn
                    ? 'OpenSSL config missing on Windows (OPENSSL_CONF). Point OPENSSL_CONF to PHP extras/ssl/openssl.cnf and restart php artisan serve.'
                    : 'Konfigurasi OpenSSL Windows (OPENSSL_CONF) belum terbaca. Arahkan OPENSSL_CONF ke extras/ssl/openssl.cnf PHP Laragon lalu restart php artisan serve.';
            }
            return response()->json([
                'ok' => false,
                'message' => $msg,
            ], 500);
        }

        return response()->json([
            'ok' => $sent > 0,
            'sent' => $sent,
            'message' => $sent > 0
                ? ($isEn ? 'Test notification sent!' : 'Notifikasi tes dikirim!')
                : ($isEn ? 'Subscription expired or failed. Try re-enabling.' : 'Langganan kedaluwarsa atau gagal. Coba aktifkan ulang.'),
        ]);
    }

    private function sendTaskPushNotifications(Classroom $classroom, Task $task, User $actor): void
    {
        if (! class_exists(\Minishlink\WebPush\WebPush::class)) {
            return;
        }
        if (! config('app.vapid.public_key') || ! config('app.vapid.private_key')) {
            return;
        }

        try {
            $members = $classroom->members()
                ->where('users.id', '!=', $actor->id)
                ->with('pushSubscriptions')
                ->get();

            $subs = $members->flatMap(function (User $member) {
                return $member->pushSubscriptions->map(function (PushSubscription $sub) use ($member) {
                    $sub->setRelation('user', $member);
                    return $sub;
                });
            });

            if ($subs->isEmpty()) {
                return;
            }

            $targetUrl = route('relai.class', [
                'classroom' => $classroom->id,
                'tab' => $task->category === 'kelompok' ? 'kelompok' : 'tugas',
            ]);

            $this->dispatchWebPush($subs, function (PushSubscription $sub) use ($classroom, $task, $targetUrl) {
                $isEn = ($sub->user?->preferred_lang ?? 'id') === 'en';
                $title = $task->category === 'kelompok'
                    ? ($isEn ? 'New Group Task · ' : 'Tugas Kelompok Baru · ') . $classroom->name
                    : ($isEn ? 'New Task · ' : 'Tugas Baru · ') . $classroom->name;

                $deadline = $task->deadline_date
                    ? ($isEn ? ' (Due ' : ' (Tenggat ') . $task->deadline_date . ')'
                    : '';

                return [
                    'title' => $title,
                    'body' => $task->mapel . ': ' . $task->ket . $deadline,
                    'url' => $targetUrl,
                    'tag' => 'relai-task-' . $task->id,
                ];
            });
        } catch (\Throwable $e) {
            Log::warning('Relai WebPush dispatch failed: ' . $e->getMessage());
        }
    }

    private function dispatchWebPush($subscriptions, callable $payloadBuilder): int
    {
        $publicKey = (string) config('app.vapid.public_key', '');
        $privateKey = (string) config('app.vapid.private_key', '');
        $subject = (string) config('app.vapid.subject', config('app.url', 'mailto:admin@relai.id'));

        if ($publicKey === '' || $privateKey === '' || ! class_exists(\Minishlink\WebPush\WebPush::class)) {
            return 0;
        }

        $this->ensureOpenSslConf();

        $webPush = new \Minishlink\WebPush\WebPush([
            'VAPID' => [
                'subject' => str_starts_with($subject, 'http') || str_starts_with($subject, 'mailto:')
                    ? $subject
                    : 'mailto:admin@relai.id',
                'publicKey' => $publicKey,
                'privateKey' => $privateKey,
            ],
        ]);
        $webPush->setReuseVAPIDHeaders(true);

        foreach ($subscriptions as $sub) {
            $subscription = \Minishlink\WebPush\Subscription::create([
                'endpoint' => $sub->endpoint,
                'publicKey' => $sub->public_key,
                'authToken' => $sub->auth_token,
                'contentEncoding' => $sub->content_encoding ?: 'aes128gcm',
            ]);
            $payload = json_encode($payloadBuilder($sub), JSON_UNESCAPED_UNICODE);
            $webPush->queueNotification($subscription, $payload ?: '{}');
        }

        $sent = 0;
        foreach ($webPush->flush() as $report) {
            if ($report->isSuccess()) {
                $sent++;
            } elseif ($report->isSubscriptionExpired()) {
                PushSubscription::where('endpoint', $report->getEndpoint())->delete();
            }
        }

        return $sent;
    }

    private function ensureOpenSslConf(): void
    {
        $current = (string) getenv('OPENSSL_CONF');
        if ($current !== '' && is_file($current)) {
            return;
        }

        $phpDir = dirname(PHP_BINARY);
        $iniDir = php_ini_loaded_file() ? dirname((string) php_ini_loaded_file()) : '';
        $candidates = array_filter([
            $phpDir . DIRECTORY_SEPARATOR . 'extras' . DIRECTORY_SEPARATOR . 'ssl' . DIRECTORY_SEPARATOR . 'openssl.cnf',
            $phpDir . DIRECTORY_SEPARATOR . 'extras' . DIRECTORY_SEPARATOR . 'openssl.cnf',
            $iniDir ? $iniDir . DIRECTORY_SEPARATOR . 'extras' . DIRECTORY_SEPARATOR . 'ssl' . DIRECTORY_SEPARATOR . 'openssl.cnf' : null,
            'C:\\laragon\\etc\\ssl\\openssl.cnf',
            'C:\\laragon\\bin\\openssl\\openssl.cnf',
        ]);

        foreach ($candidates as $path) {
            if (is_file($path)) {
                putenv('OPENSSL_CONF=' . $path);
                $_ENV['OPENSSL_CONF'] = $path;
                return;
            }
        }
    }
}
