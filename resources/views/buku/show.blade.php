<!DOCTYPE html>
<html>
<head>
    <title>{{ $buku->judul }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-950 text-white">

<div class="max-w-6xl mx-auto px-6 py-12">

    <a href="{{ route('buku.index') }}"
       class="text-gray-400 hover:text-white mb-6 inline-block">
        ← Back
    </a>

    <div class="grid md:grid-cols-3 gap-10">

        <div>
            <img src="{{ asset('storage/'.$buku->cover) }}"
                 class="rounded-2xl shadow-2xl w-full h-[450px] object-cover">
        </div>

        <div class="md:col-span-2">

            <h1 class="text-4xl font-bold mb-3">
                {{ $buku->judul }}
            </h1>

            <p class="text-gray-400 mb-2">
                 {{ $buku->penulis }}
            </p>

            <div class="flex items-center gap-4 mb-4">
                <span class="bg-yellow-500 text-black px-3 py-1 rounded-full text-sm font-semibold">
                    &#11088; {{ $buku->rating ?? '-' }}/5
                </span>

                <span class="bg-slate-800 px-3 py-1 rounded-full text-sm">
                    {{ ucfirst($buku->status) }}
                </span>
            </div>


            <form action="{{ route('buku.updateStatus', $buku->id) }}" method="POST">
                @csrf
                @method('PATCH')

                <select name="status"
                    onchange="this.form.submit()"
                    class="bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 w-60">

                    <option value="belum" {{ $buku->status=='belum'?'selected':'' }}>Belum</option>
                    <option value="sedang" {{ $buku->status=='sedang'?'selected':'' }}>Sedang</option>
                    <option value="selesai" {{ $buku->status=='selesai'?'selected':'' }}>Selesai</option>

                </select>
            </form>

            <div class="border-t border-slate-800 pt-6">
                <h2 class="text-xl font-semibold mb-3">
                    Description
                </h2>

                <p class="text-gray-300 leading-relaxed">
                    {{ $buku->description ?? 'Tidak ada deskripsi.' }}
                </p>
            </div>

            <div class="mt-8 flex items-center gap-4">

            <a href="{{ route('buku.edit', $buku->id) }}"
            class="bg-blue-600 px-5 py-2 rounded-xl hover:bg-blue-500 transition font-semibold">
                Edit Buku
            </a>

            <form action="{{ route('buku.destroy',$buku->id) }}"
                method="POST"
                onsubmit="return confirm('Yakin mau hapus buku ini?')">
                @csrf
                @method('DELETE')

                <button class="bg-red-600 px-5 py-2 rounded-xl hover:bg-red-500 transition font-semibold">
                    Delete Buku
                </button>
            </form>

        </div>

        </div>

    </div>

</div>

</body>
</html>