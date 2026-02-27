<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-950 text-white min-h-screen">

<div class="max-w-3xl mx-auto py-12 px-6">

    <h1 class="text-3xl font-bold mb-8">Tambah Buku</h1>

    <form action="{{ route('buku.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6 bg-slate-900 p-8 rounded-2xl shadow-2xl">
        @csrf

        <div>
            <label class="block mb-2 text-gray-400">Judul</label>
            <input type="text" name="judul"
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <div>
            <label class="block mb-2 text-gray-400">Penulis</label>
            <input type="text" name="penulis"
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <div>
            <label class="block mb-2 text-gray-400">Cover</label>
            <input type="file" name="cover"
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2">
        </div>

        <div>
            <label class="block mb-2 text-gray-400">Rating (1-5)</label>
            <input type="number" name="rating" min="1" max="5"
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2">
        </div>

        <div>
            <label class="block mb-2 text-gray-400">Status</label>
            <select name="status"
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2">
                <option value="belum">Belum</option>
                <option value="sedang">Sedang</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>

        <div>
            <label class="block mb-2 text-gray-400">Description</label>
            <textarea name="description" rows="4"
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2"></textarea>
        </div>

        <div class="flex gap-4">
            <button class="bg-blue-600 hover:bg-blue-500 px-6 py-2 rounded-xl">
                Simpan
            </button>

            <a href="{{ route('buku.index') }}"
               class="bg-slate-700 hover:bg-slate-600 px-6 py-2 rounded-xl">
                Batal
            </a>
        </div>

    </form>

</div>

</body>
</html>