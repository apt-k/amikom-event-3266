@extends('layouts.admin')
@section('page_title', 'Edit Kategori')
@section('page_subtitle', 'Perbarui rincian kategori agar tetap sesuai dengan pengelompokkan event Anda.')

@section('content')
<div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm max-w-3xl">
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nama Kategori</label>
            <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}"
                class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium" 
                placeholder="Contoh: Seminar Bisnis" required>
            @error('name') 
                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> 
            @enderror
        </div>
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Slug (URL)</label>
            <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}"
                class="w-full px-5 py-4 bg-slate-100 border-2 border-slate-100 rounded-2xl outline-none font-medium text-slate-500 cursor-not-allowed" 
                placeholder="seminar-bisnis" readonly>
            <p class="text-xs text-slate-400 mt-1">Sistem mengubah ini secara otomatis jika Anda mengganti nama kategori di atas.</p>
        </div>
        <div class="pt-4 flex justify-end gap-4 border-t border-slate-100">
            <a href="{{ route('admin.categories.index') }}" class="px-6 py-4 text-slate-500 font-bold hover:text-slate-800 transition">
                Batal
            </a>
            <button type="submit" class="px-8 py-4 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition">
                Perbarui Kategori
            </button>
        </div>
    </form>
</div>
<script>
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');

    nameInput.addEventListener('input', function() {
        let text = this.value;
        
        let slug = text.toLowerCase()
                       .replace(/[^a-z0-9\s-]/g, '') 
                       .replace(/\s+/g, '-')         
                       .replace(/-+/g, '-');         
        
        slugInput.value = slug;
    });
</script>
@endsection