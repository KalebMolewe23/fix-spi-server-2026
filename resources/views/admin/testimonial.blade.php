<x-app-layout>
    <div class="max-w-5xl mx-auto py-20 px-6">

        <h1 class="text-3xl font-bold mb-6">CMS Testimoni</h1>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- ADD -->
        <form method="POST" class="grid grid-cols-3 gap-4 mb-8">
            @csrf
            <input name="name" placeholder="Nama Klien" class="border p-2 rounded" required>
            <input name="company" placeholder="Perusahaan (opsional)" class="border p-2 rounded">
            <input name="message" placeholder="Testimoni" class="border p-2 rounded" required>
            <button class="bg-emerald-500 text-white px-4 py-2 rounded col-span-3">
                Tambah Testimoni
            </button>
        </form>

        <!-- LIST -->
        <table class="w-full border rounded">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Nama</th>
                    <th class="border p-2">Perusahaan</th>
                    <th class="border p-2">Pesan</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($testimonials as $t)
                <tr>
                    <td class="border p-2">{{ $t->name }}</td>
                    <td class="border p-2">{{ $t->company }}</td>
                    <td class="border p-2 text-sm">{{ $t->message }}</td>
                    <td class="border p-2">
                        <form method="POST" action="/admin/testimonial/{{ $t->id }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 text-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

    </div>
</x-app-layout>
