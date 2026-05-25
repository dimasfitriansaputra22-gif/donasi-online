@extends('layouts.admin')
@section('title', 'Buat Campaign Baru')
@section('page-title', 'Buat Campaign Baru')
@section('page-subtitle', 'Tambahkan program donasi baru')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.campaigns.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-blue-700 mb-6">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Campaign
    </a>
    <div class="card p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-6">
            <p class="font-semibold mb-1">Terdapat kesalahan:</p>
            @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
        </div>
        @endif
        <form action="{{ route('admin.campaigns.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div>
                <label class="form-label">Judul Campaign <span class="text-red-500">*</span></label>
                <input type="text" name="title" class="form-input" placeholder="Contoh: Bantuan Pendidikan Anak Yatim" value="{{ old('title') }}">
            </div>
            <div>
                <label class="form-label">Deskripsi <span class="text-red-500">*</span></label>
                <textarea name="description" rows="5" class="form-input" placeholder="Ceritakan program donasi ini...">{{ old('description') }}</textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Target Donasi (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="target_amount" class="form-input" placeholder="Contoh: 50000000" value="{{ old('target_amount') }}">
                </div>
                <div>
                    <label class="form-label">Tanggal Berakhir <span class="text-red-500">*</span></label>
                    <input type="date" name="end_date" class="form-input" value="{{ old('end_date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                </div>
            </div>
            <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-input">
                    <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="finished" {{ old('status') === 'finished' ? 'selected' : '' }}>Selesai</option>
                    <option value="closed" {{ old('status') === 'closed' ? 'selected' : '' }}>Ditutup</option>
                </select>
            </div>
            <div>
                <label class="form-label">Gambar Campaign</label>
                <input type="file" name="image" accept="image/*" class="form-input" id="imageInput" onchange="previewImage(event)">
                <img id="imagePreview" class="mt-3 rounded-xl hidden" style="max-height:200px;object-fit:cover">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-save"></i> Simpan Campaign
                </button>
                <a href="{{ route('admin.campaigns.index') }}" class="px-5 py-2 rounded-xl border-2 border-gray-200 text-gray-600 text-sm font-semibold hover:bg-gray-50 transition-all">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>function previewImage(e){const img=document.getElementById('imagePreview');img.src=URL.createObjectURL(e.target.files[0]);img.classList.remove('hidden');}</script>
@endpush
