<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-950 text-white min-h-screen">

<div class="max-w-3xl mx-auto py-12 px-6">

    <h1 class="text-3xl font-bold mb-8">Edit Buku</h1>

    <form action="{{ route('buku.update',$buku->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6 bg-slate-900 p-8 rounded-2xl shadow-2xl">
        @csrf
        @method('PUT')

        <div>
            <label class="block mb-2 text-gray-400">Judul</label>
            <input type="text" name="judul"
                value="{{ $buku->judul }}"
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2">
        </div>

        <div>
            <label class="block mb-2 text-gray-400">Penulis</label>
            <input type="text" name="penulis"
                value="{{ $buku->penulis }}"
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2">
        </div>

        <div>
            <label class="block mb-2 text-gray-400">Cover Baru</label>
            <input type="file" name="cover"
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2">

            @if($buku->cover)
                <img src="{{ asset('storage/'.$buku->cover) }}"
                     class="mt-4 h-48 rounded-xl object-cover">
            @endif
        </div>

        <div>
            <label class="block mb-2 text-gray-400">Rating</label>
            <input type="number" name="rating"
                value="{{ $buku->rating }}"
                min="1" max="5"
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2">
        </div>

        <div>
            <label class="block mb-2 text-gray-400">Status</label>
            <select name="status"
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2">
                <option value="belum" {{ $buku->status=='belum'?'selected':'' }}>Belum</option>
                <option value="sedang" {{ $buku->status=='sedang'?'selected':'' }}>Sedang</option>
                <option value="selesai" {{ $buku->status=='selesai'?'selected':'' }}>Selesai</option>
            </select>
        </div>

        <div>
            <label class="block mb-2 text-gray-400">Description</label>
            <textarea name="description" rows="4"
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2">{{ $buku->description }}</textarea>
        </div>

        <div class="flex gap-4">
            <button class="bg-blue-600 hover:bg-blue-500 px-6 py-2 rounded-xl">
                Update
            </button>

            <a href="{{ route('buku.show',$buku->id) }}"
               class="bg-slate-700 hover:bg-slate-600 px-6 py-2 rounded-xl">
                Batal
            </a>
        </div>

    </form>

</div>

</body>
</html>