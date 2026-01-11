<x-app-layout>
    <div class="max-w-6xl mx-auto py-20 px-6">

        <h1 class="text-3xl font-bold mb-8">CMS Portfolio</h1>

        <!-- ADD PORTFOLIO -->
        <form
            method="POST"
            action="{{ url('/admin/portfolio') }}"
            enctype="multipart/form-data"
            class="grid grid-cols-5 gap-4 mb-10"
        >
            @csrf

            <input name="title" placeholder="Judul Proyek" class="border p-2 rounded" required>
            <input name="category" placeholder="Kategori" class="border p-2 rounded">
            <input name="description" placeholder="Deskripsi" class="border p-2 rounded">
            <input type="file" name="image" class="border p-2 rounded">

            <button class="bg-emerald-500 text-white px-4 py-2 rounded">
                Tambah
            </button>
        </form>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                {{ session('error') }}
            </div>
        @endif


        <!-- LIST PORTFOLIO -->
        <table class="w-full border rounded">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Judul</th>
                    <th class="border p-2">Kategori</th>
                    <th class="border p-2">Gallery</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>

            @foreach($portfolios as $portfolio)
                <tr>
                    <td class="border p-2">{{ $portfolio->title }}</td>
                    <td class="border p-2">{{ $portfolio->category }}</td>

                    <!-- UPLOAD GALLERY (INI YANG TADI ERROR) -->
                    <td class="border p-2">
                        <form
                            method="POST"
                            action="{{ url('/admin/portfolio/'.$portfolio->id.'/images') }}"
                            enctype="multipart/form-data"
                        >
                            @csrf

                            <input
                                type="file"
                                name="images[]"
                                multiple
                                class="border p-1 text-sm"
                            >

                            <button class="mt-1 text-xs bg-slate-700 text-white px-2 py-1 rounded">
                                Upload
                            </button>
                        </form>
                    </td>

                    <td class="border p-2">
                        <form method="POST" action="/admin/portfolio/{{ $portfolio->id }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline text-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach

            </tbody>
        </table>

    </div>
</x-app-layout>
