@extends('layouts.app')
@section('title','Manajemen Kandidat')
@section('body')
<main class="mx-auto max-w-6xl px-5 py-8">
    <a class="text-indigo-600" href="{{route('admin.dashboard')}}">← Dashboard</a>
    <h1 class="my-5 text-3xl font-bold">Kandidat</h1>
    @if($errors->any())<div class="mb-4 rounded bg-red-50 p-3 text-red-700">{{$errors->first()}}</div>@endif
    <div class="card mb-6 p-6">
        <h2 class="mb-4 font-bold">Tambah kandidat</h2>
        <form method="POST" enctype="multipart/form-data" action="{{route('admin.candidates.store')}}" class="grid gap-3 md:grid-cols-2">@csrf
            <input class="field" name="nomor_urut" type="number" min="1" placeholder="Nomor urut" required>
            <input class="field" name="nama" placeholder="Nama lengkap" required>
            <input class="field" name="kelas" placeholder="Kelas" required>
            <label class="text-sm font-semibold">Foto kandidat (opsional)<input class="field mt-1" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp"></label>
            <textarea class="field" name="visi" placeholder="Visi" required></textarea>
            <textarea class="field" name="misi" placeholder="Misi (satu poin per baris)" required></textarea>
            <textarea class="field" name="program_kerja" placeholder="Program kerja (opsional)"></textarea>
            <button class="btn md:col-span-2">Tambah kandidat</button>
        </form>
        <p class="mt-2 text-xs text-slate-500">Minimal 4 kandidat. Foto JPG/PNG/WebP maksimal 3 MB.</p>
    </div>
    <div class="space-y-4">
        @forelse($candidates as $c)
            <details class="card p-5">
                <summary class="flex cursor-pointer list-none items-center justify-between"><span><b>No. {{$c->nomor_urut}} — {{$c->nama}}</b><small class="ml-2 text-slate-500">{{$c->kelas}} · {{$c->votes_count}} suara</small></span><span class="text-indigo-600">Edit</span></summary>
                <form class="mt-5 grid gap-3 border-t pt-5 md:grid-cols-2" method="POST" enctype="multipart/form-data" action="{{route('admin.candidates.update',$c)}}">@csrf @method('PUT')
                    <input class="field" type="number" min="1" name="nomor_urut" value="{{$c->nomor_urut}}" required>
                    <input class="field" name="nama" value="{{$c->nama}}" required>
                    <input class="field" name="kelas" value="{{$c->kelas}}" required>
                    <div class="md:col-span-2"><p class="mb-2 text-sm font-semibold">Foto saat ini</p><img class="mb-3 h-28 w-24 rounded-xl bg-slate-100 object-contain" src="{{$c->photo_url}}" alt="Foto {{$c->nama}}"><label class="mb-1 block text-sm font-semibold">Unggah foto baru (opsional)</label><input class="field" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp"><label class="mt-3 block text-sm font-semibold">Atau jalur foto di public/assets/candidates</label><input class="field" name="foto_asset" value="{{str_starts_with((string)$c->foto, 'assets/') ? $c->foto : ''}}" placeholder="assets/candidates/nama-file.jpg"><p class="mt-1 text-xs text-slate-500">Contoh: assets/candidates/alya.jpg. Unggahan baru mengganti foto manual.</p></div>
                    <textarea class="field" name="visi" required>{{$c->visi}}</textarea>
                    <textarea class="field" name="misi" required>{{$c->misi}}</textarea>
                    <textarea class="field" name="program_kerja">{{$c->program_kerja}}</textarea>
                    <button class="btn">Simpan perubahan</button>
                </form>
                <form class="mt-3" method="POST" action="{{route('admin.candidates.destroy',$c)}}" onsubmit="return confirm('Hapus kandidat ini? Minimal empat kandidat harus tetap ada.')">@csrf @method('DELETE')<button class="text-sm font-semibold text-red-600">Hapus kandidat</button></form>
            </details>
        @empty
            <div class="card p-8 text-center">Belum ada kandidat.</div>
        @endforelse
    </div>
</main>
@endsection
