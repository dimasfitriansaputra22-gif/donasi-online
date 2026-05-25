@extends('layouts.admin')
@section('title', 'Edit Campaign')
@section('page-title', 'Edit Campaign')
@section('page-subtitle', 'Perbarui informasi campaign donasi')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.campaigns.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-blue-700 mb-6">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Campaign
    </a>
    <div class="card p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-6">
            @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
        </div>
        @endif
        <form action="{{ route('admin.campaigns.update', $campaign) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="form-label">Judul Campaign <span class="text-red-500">*</span></label>
                <input type="text" name="title" class="form-input" value="{{ old('title', $campaign->title) }}">
            </div>
            <div>
                <label class="form-label">Deskripsi <span class="text-red-500">*</span></label>
                <textarea name="description" rows="5" class="form-input">{{ old('description', $campaign->description) }}</textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Target Donasi (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="target_amount" class="form-input" value="{{ old('target_amount', $campaign->target_amount) }}">
                </div>
                <div>
                    <label class="form-label">Tanggal Berakhir <span class="text-red-500">*</span></label>
                    <input type="date" name="end_date" class="form-input" value="{{ old('end_date', $campaign->end_date->format('Y-m-d')) }}">
                </div>
            </div>
            <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-input">
                    <option value="active" {{ old('status', $campaign->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="finished" {{ old('status', $campaign->status) === 'finished' ? 'selected' : '' }}>Selesai</option>
                    <option value="closed" {{ old('status', $campaign->status) === 'closed' ? 'selected' : '' }}>Ditutup</option>
                </select>
            </div>
            <div>
                <label class="form-label">Gambar Campaign</label>
                @if($campaign->image)
                <div class="mb-2">
                    @if(str_starts_with($campaign->image,'http'))
                        <img src="{{ $campaign->image }}" class="h-32 rounded-xl object-cover">
                    @else
                        <img src="{{ asset('storage/'.$campaign->image) }}" class="h-32 rounded-xl object-cover">
                    @endif
                    <p class="text-xs text-gray-400 mt-1">Gambar saat ini. Upload baru untuk mengganti.</p>
                </div>
                @endif
                <input type="file" name="image" accept="image/*" class="form-input" id="imageInput" onchange="previewImage(event)">
                <img id="imagePreview" class="mt-3 rounded-xl hidden" style="max-height:200px;object-fit:cover">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary"><i class="fa-solid fa-save"></i> Perbarui Campaign</button>
                <a href="{{ route('admin.campaigns.index') }}" class="px-5 py-2 rounded-xl border-2 border-gray-200 text-gray-600 text-sm font-semibold hover:bg-gray-50 transition-all">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>function previewImage(e){const img=document.getElementById('imagePreview');img.src=URL.createObjectURL(e.target.files[0]);img.classList.remove('hidden');}</script>
@endpush
