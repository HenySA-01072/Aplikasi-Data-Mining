@extends('layouts.app')

@section('title', 'Pengaturan')

@section('page-title', 'Pengaturan')
@section('page-subtitle', 'Kelola profil admin dan akun BK.')

@section('content')

    {{-- Alert sukses --}}
    @if(session('success'))
        <div class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm flex items-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Alert error --}}
    @if(session('error'))
        <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- ===== ADMIN ===== --}}
    <p class="text-[11px] font-semibold uppercase tracking-widest mb-3" style="color:#7f1d1d;">Admin</p>

    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-4 shadow-sm">

        {{-- Info profil admin --}}
        <div class="flex items-center gap-4 mb-4">
            <div class="w-11 h-11 rounded-full flex items-center justify-center text-white font-semibold text-sm shrink-0"
                 style="background:#9d1550;">
                {{ strtoupper(substr(auth()->user()->username, 0, 2)) }}
            </div>
            <div>
                <p class="font-semibold text-gray-800 text-sm">{{ auth()->user()->username }}</p>
                <span class="inline-block px-2 py-0.5 rounded text-xs font-medium"
                      style="background:#f3e0f0; color:#7c1c5c;">Admin</span>
            </div>
        </div>

        <hr class="border-gray-100 mb-4">

        <p class="text-sm font-semibold text-gray-800 flex items-center gap-2 mb-0.5">
            <i data-lucide="lock" class="w-4 h-4" style="color:#9d1550;"></i>
            Ganti password admin
        </p>
        <p class="text-xs mb-4" style="color:#7f1d1d;">Ubah password akun admin Anda sendiri.</p>

        <form action="{{ route('admin.pengaturan.update-password-admin') }}" method="POST" class="space-y-3">
            @csrf
            @method('PUT')

            <div class="flex items-start gap-3">
                <label class="text-xs w-36 shrink-0 pt-2" style="color:#7f1d1d;">Password saat ini</label>
                <div class="flex-1">
                    <input type="password" name="current_password"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-pink-300"
                           placeholder="••••••••">
                    @error('current_password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-start gap-3">
                <label class="text-xs w-36 shrink-0 pt-2" style="color:#7f1d1d;">Password baru</label>
                <div class="flex-1">
                    <input type="password" name="password"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-pink-300"
                           placeholder="••••••••">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3">
                <label class="text-xs w-36 shrink-0" style="color:#7f1d1d;">Konfirmasi</label>
                <input type="password" name="password_confirmation"
                       class="flex-1 text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-pink-300"
                       placeholder="••••••••">
            </div>

            <div class="flex justify-end pt-1">
                <button type="submit"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm text-white font-medium transition hover:opacity-90"
                        style="background:#9d1550;">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Simpan password
                </button>
            </div>
        </form>
    </div>

    {{-- ===== MANAJEMEN AKUN BK ===== --}}
    <p class="text-[11px] font-semibold uppercase tracking-widest mb-3 mt-6" style="color:#7f1d1d;">Manajemen Akun BK</p>

    {{-- Daftar akun BK --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-4 shadow-sm">
        <p class="text-sm font-semibold text-gray-800 flex items-center gap-2 mb-0.5">
            <i data-lucide="users" class="w-4 h-4" style="color:#9d1550;"></i>
            Daftar akun BK
        </p>
        <p class="text-xs mb-4" style="color:#7f1d1d;">Akun yang terdaftar dan dapat login ke sistem.</p>

        @forelse($bkUsers as $bk)
            <div class="flex items-center gap-3 py-3 border-b border-gray-100 last:border-0 last:pb-0">
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-semibold shrink-0"
                     style="background:#f3e0f0; color:#7c1c5c;">
                    {{ strtoupper(substr($bk->username, 0, 2)) }}
                </div>
                <p class="flex-1 text-sm font-medium text-gray-800 truncate">{{ $bk->username }}</p>
                <form action="{{ route('admin.pengaturan.hapus-bk', $bk->id) }}" method="POST"
                      onsubmit="return confirm('Hapus akun {{ $bk->username }}? Tindakan ini tidak bisa dibatalkan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs border transition hover:bg-red-50"
                            style="color:#dc2626; border-color:#fca5a5;">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        Hapus
                    </button>
                </form>
            </div>
        @empty
            <p class="text-sm text-gray-400 text-center py-4">Belum ada akun BK yang terdaftar.</p>
        @endforelse
    </div>

    {{-- Tambah akun BK --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-4 shadow-sm">
        <p class="text-sm font-semibold text-gray-800 flex items-center gap-2 mb-0.5">
            <i data-lucide="user-plus" class="w-4 h-4" style="color:#9d1550;"></i>
            Tambah akun BK
        </p>
        <p class="text-xs mb-4" style="color:#7f1d1d;">Buat akun baru untuk staf BK. Akun hanya bisa dibuat oleh admin.</p>

        <form action="{{ route('admin.pengaturan.tambah-bk') }}" method="POST" class="space-y-3">
            @csrf

            <div class="flex items-start gap-3">
                <label class="text-xs w-36 shrink-0 pt-2" style="color:#7f1d1d;">Username</label>
                <div class="flex-1">
                    <input type="text" name="username"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-pink-300"
                           placeholder="Masukkan username BK..." value="{{ old('username') }}">
                    @error('username')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-start gap-3">
                <label class="text-xs w-36 shrink-0 pt-2" style="color:#7f1d1d;">Password awal</label>
                <div class="flex-1">
                    <input type="password" name="password"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-pink-300"
                           placeholder="••••••••">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3">
                <label class="text-xs w-36 shrink-0" style="color:#7f1d1d;">Konfirmasi password</label>
                <input type="password" name="password_confirmation"
                       class="flex-1 text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-pink-300"
                       placeholder="••••••••">
            </div>

            <div class="flex justify-end pt-1">
                <button type="submit"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm text-white font-medium transition hover:opacity-90"
                        style="background:#9d1550;">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Buat akun
                </button>
            </div>
        </form>
    </div>

    {{-- Reset password BK --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-6 shadow-sm">
        <p class="text-sm font-semibold text-gray-800 flex items-center gap-2 mb-0.5">
            <i data-lucide="key" class="w-4 h-4" style="color:#9d1550;"></i>
            Reset password akun BK
        </p>
        <p class="text-xs mb-4" style="color:#7f1d1d;">Pilih akun BK lalu tetapkan password baru. Informasikan password baru langsung kepada BK.</p>

        <form action="{{ route('admin.pengaturan.reset-password-bk') }}" method="POST" class="space-y-3">
            @csrf
            @method('PUT')

            <div class="flex items-start gap-3">
                <label class="text-xs w-36 shrink-0 pt-2" style="color:#7f1d1d;">Pilih akun BK</label>
                <div class="flex-1">
                    <select name="bk_id"
                            class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-pink-300">
                        <option value="" disabled selected>Pilih...</option>
                        @foreach($bkUsers as $bk)
                            <option value="{{ $bk->id }}">{{ $bk->username }}</option>
                        @endforeach
                    </select>
                    @error('bk_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-start gap-3">
                <label class="text-xs w-36 shrink-0 pt-2" style="color:#7f1d1d;">Password baru</label>
                <div class="flex-1">
                    <input type="password" name="password"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-pink-300"
                           placeholder="••••••••">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3">
                <label class="text-xs w-36 shrink-0" style="color:#7f1d1d;">Konfirmasi</label>
                <input type="password" name="password_confirmation"
                       class="flex-1 text-sm border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-pink-300"
                       placeholder="••••••••">
            </div>

            <div class="flex justify-end pt-1">
                <button type="submit"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm text-white font-medium transition hover:opacity-90"
                        style="background:#9d1550;">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Simpan password baru
                </button>
            </div>
        </form>

        <div class="mt-4 flex items-start gap-2 px-3 py-2.5 rounded-lg bg-blue-50 text-blue-700 text-xs">
            <i data-lucide="info" class="w-4 h-4 shrink-0 mt-0.5"></i>
            <span>Setelah password direset, BK harus login ulang menggunakan password yang baru.</span>
        </div>
    </div>

@endsection