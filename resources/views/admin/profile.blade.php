@extends('layouts.admin')
@section('title', 'Profil Admin')
@section('page-title', 'Profil Admin')
@section('page-subtitle', 'Informasi akun administrator Anda')

@section('content')
<div class="max-w-4xl space-y-6">
    
    <!-- Profil Card (Mockup 5. PROFIL ADMIN Style) -->
    <div class="card p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
            <!-- Left: Avatar -->
            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-slate-100 border-4 border-white shadow-md flex items-center justify-center overflow-hidden flex-shrink-0">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                @else
                    <i class="fa-solid fa-user text-slate-400 text-5xl"></i>
                @endif
            </div>
            
            <!-- Right: Info -->
            <div class="flex-1 text-center sm:text-left">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                    <div>
                        <h2 class="text-2xl font-extrabold text-gray-800">{{ $user->name }}</h2>
                        <span class="inline-block mt-1 px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-bold uppercase tracking-wider">
                            {{ $user->role === 'admin' ? 'Administrator' : 'Donatur' }}
                        </span>
                    </div>
                    <div>
                        <a href="#edit-section" style="background: linear-gradient(135deg, #1a56db, #7e3af2);" class="px-5 py-2.5 text-white rounded-xl text-xs font-bold shadow-md hover:shadow-lg transition-all duration-200 inline-flex items-center gap-2">
                            <i class="fa-solid fa-user-pen"></i> Ubah Profil
                        </a>
                    </div>
                </div>
                
                <hr class="border-gray-100 my-4">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-3 gap-x-6 text-sm text-gray-500">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-envelope text-blue-600 w-5"></i>
                        <span class="font-semibold text-gray-700">Email:</span>
                        <span>{{ $user->email }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-calendar-days text-blue-600 w-5"></i>
                        <span class="font-semibold text-gray-700">Bergabung sejak:</span>
                        <span>{{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}</span>
                    </div>
                    @if($user->phone)
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-phone text-blue-600 w-5"></i>
                        <span class="font-semibold text-gray-700">Telepon:</span>
                        <span>{{ $user->phone }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Forms (Blue Theme) -->
    <div id="edit-section" class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4">
        
        <!-- Form Profile Info -->
        <div class="card p-6">
            <h3 class="text-base font-bold text-gray-800 mb-1">Informasi Profil</h3>
            <p class="text-xs text-gray-400 mb-5">Perbarui nama dan alamat email akun Anda.</p>
            
            @if (session('status') === 'profile-updated')
                <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-xl px-4 py-3 mb-5">
                    Profil berhasil diperbarui.
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf @method('patch')

                <div>
                    <label class="form-label">Foto Profil</label>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-slate-50 border border-gray-200 flex items-center justify-center overflow-hidden flex-shrink-0">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                            @else
                                <i class="fa-solid fa-user text-slate-300 text-lg"></i>
                            @endif
                        </div>
                        <input type="file" name="avatar" accept="image/*"
                               class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                    </div>
                    @error('avatar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-input">
                </div>
                
                <div>
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-input">
                </div>
                
                <div>
                    <label class="form-label">Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input" placeholder="Contoh: 0812-3456-7890">
                </div>
                
                <button type="submit" style="background: linear-gradient(135deg, #1a56db, #7e3af2);" class="w-full btn-primary justify-center py-2.5 mt-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Profil
                </button>
            </form>
        </div>

        <!-- Form Password Update -->
        <div class="card p-6">
            <h3 class="text-base font-bold text-gray-800 mb-1">Perbarui Password</h3>
            <p class="text-xs text-gray-400 mb-5">Pastikan akun Anda menggunakan password yang aman.</p>

            @if (session('status') === 'password-updated')
                <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-xl px-4 py-3 mb-5">
                    Password berhasil diperbarui.
                </div>
            @endif
            
            @if ($errors->updatePassword->any())
                <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl px-4 py-3 mb-5">
                    @foreach ($errors->updatePassword->all() as $e)<p>• {{ $e }}</p>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf @method('put')
                
                <div>
                    <label class="form-label">Password Saat Ini</label>
                    <input type="password" name="current_password" required class="form-input">
                </div>
                
                <div>
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" required class="form-input">
                </div>
                
                <div>
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required class="form-input">
                </div>
                
                <button type="submit" style="background: linear-gradient(135deg, #1a56db, #7e3af2);" class="w-full btn-primary justify-center py-2.5 mt-2">
                    <i class="fa-solid fa-key"></i> Perbarui Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
