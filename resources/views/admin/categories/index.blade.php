@extends('layouts.admin')
@section('title', 'Kelola Kategori - Admin')
@section('page_title', 'Kelola Kategori')
@section('page_subtitle', 'Buat dan atur kategori acara Anda di sini.')

@section('content')
    <main class="flex-1 p-10 overflow-y-auto">
        {{-- Alert Sukses --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl font-medium flex items-center gap-3 animate-fade-in">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-4 text-right">
            <a href="{{ route('admin.categories.create') }}" class="inline-block px-10 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100
            hover:bg-indigo-700 active:scale-95 transition">
            + Tambah Kategori Baru
            </a>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
            <form action="{{ route('admin.categories.index') }}" method="GET" class="px-8 py-6 bg-slate-50/50 border-b flex gap-4">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kategori lalu tekan Enter..."
                    class="flex-1 px-5 py-3 rounded-xl border-slate-200 border bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
                @if(request('search'))
                    <a href="{{ route('admin.categories.index') }}" class="px-5 py-3 bg-slate-200 text-slate-700 rounded-xl font-medium hover:bg-slate-300 transition flex items-center">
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
                            <th class="px-8 py-4">Nama Kategori</th>
                            <th class="px-8 py-4 text-center">Status</th>
                            <th class="px-8 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y border-t">
                        @forelse($categories as $index => $category)
                            <tr class="hover:bg-slate-50/50 transition">
                                {{-- Penomoran dinamis yang mendukung paginasi --}}
                                <td class="px-8 py-6 font-bold text-slate-400 text-center">
                                    {{ $categories->firstItem() + $index }}
                                </td>
                                <td class="px-8 py-6">
                                    <p class="font-black text-slate-800 text-lg">{{ $category->name }}</p>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    {{-- Menggunakan status dinamis jika ada di database, default Aktif jika belum ada --}}
                                    <span class="px-3 py-1 {{ isset($category->status) && $category->status == 'Non-Aktif' ? 'bg-slate-100 text-slate-700' : 'bg-emerald-100 text-emerald-700' }} rounded-lg text-xs font-bold uppercase">
                                        {{ $category->status ?? 'Aktif' }}
                                    </span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex justify-end gap-2">
                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </a>

                                        {{-- Form Hapus (Metode DELETE) --}}
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2.5 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-8 py-10 text-center text-slate-400 font-medium">
                                    Belum ada data kategori.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Link Navigasi Paginasi Laravel --}}
            @if($categories->hasPages())
                <div class="px-8 py-6 bg-slate-50/50 border-t">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </main>
@endsection