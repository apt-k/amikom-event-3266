@extends('layouts.admin')
@section('title', 'Edit Partner - Admin')
@section('page_title', 'Edit Partner')
@section('page_subtitle', 'Perbarui nama atau tautan URL logo partner.')

@section('content')
<div class="p-10 max-w-3xl">
    <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
        <form action="{{ route('admin.partners.update', $partner->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nama Partner</label>
                <input type="text" name="name" value="{{ old('name', $partner->name) }}" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-indigo-600 outline-none transition font-medium" required>
                @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Pratinjau Logo Saat Ini</label>
                <div class="mb-4 w-32 h-32 bg-slate-50 rounded-xl border border-slate-100 p-2 flex items-center justify-center overflow-hidden">
                    <img src="{{ $partner->logo_url }}" class="max-h-full max-w-full object-contain" alt="Preview">
                </div>
                
                <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">URL Logo Baru</label>
                <input type="url" name="logo_url" value="{{ old('logo_url', $partner->logo_url) }}" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-indigo-600 outline-none transition font-medium" required>
                @error('logo_url') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="pt-4 flex justify-end gap-4 border-t">
                <a href="{{ route('admin.partners.index') }}" class="px-6 py-4 text-slate-500 font-bold hover:text-slate-800 transition">Batal</a>
                <button type="submit" class="px-8 py-4 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg hover:bg-indigo-700 transition">Perbarui Partner</button>
            </div>
        </form>
    </div>
</div>
@endsection