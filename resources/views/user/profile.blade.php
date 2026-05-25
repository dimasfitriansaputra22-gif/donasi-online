@extends('layouts.app')
@section('title', 'Profil Saya - Sistem Donasi Online')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10 space-y-8">
    
    <!-- Title -->
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Profil Saya</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola data profil dan pengaturan keamanan Anda.</p>
    </div>

    <!-- Profil Card (Mockup 5. PROFIL DONATUR Style) -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
            <!-- Left: Avatar -->
            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-slate-50 border-4 border-white shadow-md flex items-center justify-center overflow-hidden flex-shrink-0">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                @else
                    <i class="fa-solid fa-user text-slate-300 text-5xl"></i>
                @endif
            </div>
            
            <!-- Right: Info -->
            <div class="flex-1 text-center sm:text-left">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                    <div>
                        <h2 class="text-2xl font-extrabold text-gray-800">{{ $user->name }}</h2>
                        <span class="inline-block mt-1 px-3 py-1 bg-purple-50 text-purple-700 rounded-full text-xs font-bold uppercase tracking-wider">
                            Donatur Aktif
                        </span>
                    </div>
                    <div>
                        <a href="#edit-section" style="background: linear-gradient(135deg, #7e3af2, #6b21a8);" class="px-5 py-2.5 text-white rounded-xl text-xs font-bold shadow-md hover:shadow-lg transition-all duration-200 inline-flex items-center gap-2">
                            <i class="fa-solid fa-user-pen"></i> Ubah Profil
                        </a>
                    </div>
                </div>
                
                <hr class="border-gray-100 my-4">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-3 gap-x-6 text-sm text-gray-500">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-envelope text-purple-600 w-5"></i>
                        <span class="font-semibold text-gray-700">Email:</span>
                        <span>{{ $user->email }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-phone text-purple-600 w-5"></i>
                        <span class="font-semibold text-gray-700">Telepon:</span>
                        <span>{{ $user->phone ?? 'Belum ditambahkan' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-calendar-days text-purple-600 w-5"></i>
                        <span class="font-semibold text-gray-700">Bergabung sejak:</span>
                        <span>{{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Forms (Purple Theme) -->
    <div id="edit-section" class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-4">
        
        <!-- Form Profile Info -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-gray-800 mb-1">Informasi Profil</h3>
            <p class="text-xs text-gray-400 mb-6">Perbarui nama lengkap, nomor telepon, dan email Anda.</p>
            
            @if (session('status') === 'profile-updated')
                <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-xl px-4 py-3 mb-6">
                    Profil berhasil diperbarui.
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf @method('patch')

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Foto Profil</label>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-slate-50 border border-gray-200 flex items-center justify-center overflow-hidden flex-shrink-0">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                            @else
                                <i class="fa-solid fa-user text-slate-300 text-lg"></i>
                            @endif
                        </div>
                        <input type="file" name="avatar" accept="image/*"
                               class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 cursor-pointer">
                    </div>
                    @error('avatar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-4 py-3 border-2 border-gray-100 rounded-xl text-sm outline-none transition-all duration-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-4 py-3 border-2 border-gray-100 rounded-xl text-sm outline-none transition-all duration-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                           placeholder="Contoh: 0812-3456-7890"
                           class="w-full px-4 py-3 border-2 border-gray-100 rounded-xl text-sm outline-none transition-all duration-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
                </div>
                
                <button type="submit" style="background: linear-gradient(135deg, #7e3af2, #6b21a8);"
                        class="w-full py-3.5 mt-2 rounded-xl text-white font-bold text-sm shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5 active:translate-y-0 text-center flex items-center justify-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Profil
                </button>
            </form>
        </div>

        <!-- Form Password Update -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-gray-800 mb-1">Perbarui Password</h3>
            <p class="text-xs text-gray-400 mb-6">Pastikan akun Anda menggunakan password yang aman.</p>

            @if (session('status') === 'password-updated')
                <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-xl px-4 py-3 mb-6">
                    Password berhasil diperbarui.
                </div>
            @endif
            
            @if ($errors->updatePassword->any())
                <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl px-4 py-3 mb-6">
                    @foreach ($errors->updatePassword->all() as $e)<p>• {{ $e }}</p>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf @method('put')
                
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Password Saat Ini</label>
                    <input type="password" name="current_password" required
                           class="w-full px-4 py-3 border-2 border-gray-100 rounded-xl text-sm outline-none transition-all duration-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Password Baru</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 border-2 border-gray-100 rounded-xl text-sm outline-none transition-all duration-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full px-4 py-3 border-2 border-gray-100 rounded-xl text-sm outline-none transition-all duration-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
                </div>
                
                <button type="submit" style="background: linear-gradient(135deg, #7e3af2, #6b21a8);"
                        class="w-full py-3.5 mt-2 rounded-xl text-white font-bold text-sm shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5 active:translate-y-0 text-center flex items-center justify-center gap-2">
                    <i class="fa-solid fa-key"></i> Perbarui Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
