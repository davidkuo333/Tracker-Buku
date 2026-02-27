<!DOCTYPE html>
<html>
<head>
    <title>Reading Tracker</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-950 text-white min-h-screen">

<div class="max-w-7xl mx-auto px-6 py-10">

    <div class="flex justify-between items-center mb-10">
        <h1 class="text-3xl font-bold tracking-wide">
            &#128214; My Library
        </h1>

        <div>

        
        </div>
        <form method="GET" class="flex items-center gap-3">
                <select name="sort"
                        onchange="this.form.submit()"
                        class="bg-slate-800 border border-slate-700 text-white px-4 py-2 rounded-xl focus:ring-2 focus:ring-blue-500">

                    <option value="">Sort: Latest</option>
                    <option value="oldest" {{ request('sort')=='oldest'?'selected':'' }}>
                        Oldest
                    </option>
                    <option value="rating_high" {{ request('sort')=='rating_high'?'selected':'' }}>
                        Rating High → Low
                    </option>
                    <option value="rating_low" {{ request('sort')=='rating_low'?'selected':'' }}>
                        Rating Low → High
                    </option>
                    <option value="title_asc" {{ request('sort')=='title_asc'?'selected':'' }}>
                        Title A → Z
                    </option>
                    <option value="title_desc" {{ request('sort')=='title_desc'?'selected':'' }}>
                        Title Z → A
                    </option>
                </select>

                <select name="status"
                        onchange="this.form.submit()"
                        class="bg-slate-800 border border-slate-700 text-white px-4 py-2 rounded-xl">

                    <option value="">All Status</option>
                    <option value="belum" {{ request('status')=='belum'?'selected':'' }}>
                        Belum
                    </option>
                    <option value="sedang" {{ request('status')=='sedang'?'selected':'' }}>
                        Sedang
                    </option>
                    <option value="selesai" {{ request('status')=='selesai'?'selected':'' }}>
                        Selesai
                    </option>
                </select>
        </form>

        <a href="{{ route('buku.create') }}"
           class="bg-blue-600 hover:bg-blue-500 transition px-5 py-2 rounded-xl shadow-lg">
            + Tambah Buku
        </a>
    </div>


    @if($bukus->count() > 0)

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">

            @foreach($bukus as $buku)
            <div class="group relative rounded-2xl overflow-hidden shadow-xl">

                <a href="{{ route('buku.show',$buku->id) }}">
                    <img src="{{ asset('storage/'.$buku->cover) }}"
                         class="h-80 w-full object-cover transition duration-500 group-hover:scale-110">
                </a>

                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>

                <div class="absolute bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition duration-300">

                    <h2 class="font-semibold text-lg leading-tight">
                        {{ $buku->judul }}
                    </h2>

                    <p class="text-sm text-gray-300">
                        {{ ucfirst($buku->status) }}
                    </p>

                    <div class="flex items-center mt-1 text-yellow-400 text-sm">
                        &#11088; {{ $buku->rating ?? '-' }}/5
                    </div>

                    <div class="flex gap-2 mt-3">

                        <a href="{{ route('buku.show',$buku->id) }}"
                           class="text-xs bg-blue-600 px-3 py-1 rounded-full hover:bg-blue-500">
                            Detail
                        </a>

                        <form action="{{ route('buku.destroy',$buku->id) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="text-xs bg-red-600 px-3 py-1 rounded-full hover:bg-red-500">
                                Delete
                            </button>
                        </form>

                    </div>
                </div>

            </div>
            @endforeach

        </div>

    @else

        <div class="flex flex-col items-center justify-center mt-32 text-center">
            <div class="text-6xl mb-6 opacity-40">
                &#128214;
            </div>

            <h2 class="text-2xl font-semibold mb-2">
                Belum ada buku
            </h2>

            <p class="text-gray-400 mb-6">
                Mulai tambahkan buku pertamamu sekarang.
            </p>

            <a href="{{ route('buku.create') }}"
               class="bg-blue-600 hover:bg-blue-500 transition px-6 py-3 rounded-xl shadow-lg">
                + Tambah Buku
            </a>
        </div>

    @endif

</div>

</body>
</html>