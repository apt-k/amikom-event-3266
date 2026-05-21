@extends('layouts.admin')
@section('title', 'Kelola Partner - Admin')
@section('page_title', 'Kelola Partner')
@section('page_subtitle', 'Kelola logo perusahaan, instansi, dan rekanan kerja sama di sini.')

@section('content')
<main class="flex-1 p-10 overflow-y-auto">
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl font-medium flex items-center gap-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4 text-right"> 
        <a href="{{ route('admin.partners.create') }}" class="inline-block px-10 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100
        hover:bg-indigo-700 active:scale-95 transition">
            + Tambah Partner Baru
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <form action="{{ route('admin.partners.index') }}" method="GET" class="px-8 py-6 bg-slate-50/50 border-b flex gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama partner lalu tekan Enter..."
                class="flex-1 px-5 py-3 rounded-xl border-slate-200 border bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
            @if(request('search'))
                <a href="{{ route('admin.partners.index') }}" class="px-5 py-3 bg-slate-200 text-slate-700 rounded-xl font-medium hover:bg-slate-300 transition flex items-center">
                    Reset
                </a>
            @endif
            <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition">
                Cari
            </button>
        </form>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                    <tr>
                        <th class="px-8 py-4 w-16 text-center">No</th>
                        <th class="px-8 py-4">Logo</th>
                        <th class="px-8 py-4">Nama Perusahaan / Partner</th>
                        <th class="px-8 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y border-t">
                    @forelse($partners as $index => $partner)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-8 py-6 font-bold text-slate-400 text-center">
                                {{ $partners->firstItem() + $index }}
                            </td>
                            <td class="px-8 py-6">
                                <div class="w-16 h-16 bg-slate-50 rounded-xl border border-slate-100 p-2 flex items-center justify-center overflow-hidden">
                                    @if($partner->logo_url)
                                        <!-- Langsung panggil variabel URL karena alamat gambar sudah utuh (ex: https://site.com/logo.png) -->
                                        <img src="{{ $partner->logo_url }}" alt="Logo {{ $partner->name }}" class="max-h-full max-w-full object-contain">
                                    @else
                                        <span class="text-xs text-slate-300">No Logo</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <p class="font-black text-slate-800 text-lg">{{ $partner->name }}</p>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.partners.edit', $partner->id) }}" class="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST" onsubmit="return confirm('Hapus partner ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2.5 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-10 text-center text-slate-400">Belum ada data partner.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($partners->hasPages())
            <div class="px-8 py-6 bg-slate-50/50 border-t">
                {{ $partners->links() }}
            </div>
        @endif
    </div>
</main>
@endsection