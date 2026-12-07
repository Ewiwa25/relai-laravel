<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Relai</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#3E0F8D] lg:bg-[#F4F3F8] flex flex-col lg:grid lg:grid-cols-2">
    <div class="bg-[#3E0F8D] text-white px-7 pt-12 pb-10 lg:p-16 flex flex-col justify-between">
        <div class="flex items-center gap-3">
            <span class="w-4 h-4 rounded-full bg-[#E4DA72]"></span>
            <span class="text-3xl font-extrabold">Relai</span>
        </div>
        <h1 class="mt-6 text-2xl font-extrabold">Buat akun Relai baru.</h1>
    </div>
    <div class="flex-1 bg-white rounded-t-[28px] lg:rounded-none px-6 py-8 lg:p-16 flex items-center justify-center">
        <div class="w-full max-w-md">
            <h2 class="text-2xl font-extrabold text-[#1C1530]">Daftar</h2>
            @if($errors->any())
                <p class="mt-4 p-3 rounded-xl bg-[#FDECEC] text-xs font-bold text-[#B3261E]">{{ $errors->first() }}</p>
            @endif
            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                @csrf
                <input name="name" required placeholder="Nama lengkap" class="w-full h-12 px-4 rounded-xl border border-[#CFC8E0]">
                <input name="email" type="email" required placeholder="nama@email.com" class="w-full h-12 px-4 rounded-xl border border-[#CFC8E0]">
                <input name="password" type="password" required placeholder="Kata sandi (min 6 karakter)" class="w-full h-12 px-4 rounded-xl border border-[#CFC8E0]">
                <input name="password_confirmation" type="password" required placeholder="Ulangi kata sandi" class="w-full h-12 px-4 rounded-xl border border-[#CFC8E0]">
                <button type="submit" class="w-full h-12 rounded-xl bg-[#3E0F8D] text-white font-bold">Daftar</button>
            </form>
            <p class="mt-5 text-sm text-center text-[#5B5670]">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-[#3E0F8D]">Masuk</a>
            </p>
        </div>
    </div>
</body>
</html>
