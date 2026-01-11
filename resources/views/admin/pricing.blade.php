<x-app-layout>
    <div class="max-w-6xl mx-auto py-20 px-6">

        <h1 class="text-3xl font-bold mb-8">CMS Pricing</h1>

        <!-- ADD PRICING -->
        <form method="POST" class="grid grid-cols-5 gap-4 mb-10">
            @csrf

            <input
                name="name"
                placeholder="Nama Paket"
                class="border p-2 rounded"
                required
            >

            <input
                name="price"
                placeholder="Harga (contoh: Mulai 2 Jt)"
                class="border p-2 rounded"
            >

            <input
                name="description"
                placeholder="Deskripsi singkat"
                class="border p-2 rounded"
            >

            <input
                name="features"
                placeholder="Fitur (pisahkan dengan | )"
                class="border p-2 rounded"
            >

            <button class="bg-emerald-500 text-white px-4 py-2 rounded">
                Tambah
            </button>
        </form>

        <!-- LIST -->
        <table class="w-full border rounded">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Nama</th>
                    <th class="border p-2">Harga</th>
                    <th class="border p-2">Featured</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pricings as $pricing)
                    <tr>
                        <td class="border p-2">{{ $pricing->name }}</td>
                        <td class="border p-2">{{ $pricing->price }}</td>
                        <td class="border p-2">
                            {{ $pricing->is_featured ? 'Yes' : 'No' }}
                        </td>
                        <td class="border p-2">
                            <form method="POST" action="/admin/pricing/{{ $pricing->id }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center p-4 text-gray-500">
                            Belum ada paket.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</x-app-layout>