@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-20 px-6">
    <h1 class="text-3xl font-bold mb-6">CMS Konten Website</h1>

    @if(session('success'))
        <div class="mb-4 text-green-600">{{ session('success') }}</div>
    @endif

    <form method="POST">
        @csrf

        <label class="block mb-2 font-semibold">Hero Title</label>
        <input name="hero_title" class="w-full border p-3 mb-4"
               value="{{ cms('hero_title', 'Jasa Pembuatan Sistem Custom') }}">

        <label class="block mb-2 font-semibold">Hero Description</label>
        <textarea name="hero_desc" class="w-full border p-3 mb-6">{{ cms('hero_desc') }}</textarea>

        <label class="block mb-2 font-semibold">Email</label>
        <input name="email" class="w-full border p-3 mb-4"
               value="{{ cms('email', 'info@studioprojectid.com') }}">

        <label class="block mb-2 font-semibold">WhatsApp</label>
        <input name="wa" class="w-full border p-3 mb-6"
               value="{{ cms('wa') }}">

        <button class="bg-emerald-500 text-white px-6 py-3 rounded">
            Simpan
        </button>
    </form>
</div>
@endsection