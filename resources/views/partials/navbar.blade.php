<header id="navbar"
    class="w-full h-14 flex items-center justify-between px-5 shrink-0 z-20 shadow-lg"
    style="background: linear-gradient(90deg, #4a0020 0%, #9d1550 100%);
           border-bottom: 1px solid #7d1040;">

    <div class="flex items-center gap-3">
        <button id="toggle-sidebar" class="lg:hidden p-1.5 rounded-md hover:bg-white/10 text-white/70">
            <i data-lucide="menu" style="width:20px;height:20px;"></i>
        </button>
        <span class="w-2 h-2 rounded-full hidden lg:block" style="background:#ec4899;"></span>
        <span id="app-title" class="text-white font-bold text-lg tracking-tight">NaiveBayes</span>
    </div>

    {{-- ── USER MENU ── --}}
    <div class="relative flex items-center gap-3">

        {{-- Info user --}}
        <div class="hidden sm:flex flex-col items-end">
            <span class="text-white text-xs font-semibold leading-tight">{{ auth()->user()->name ?? auth()->user()->username }}</span>
            <span class="text-xs leading-tight" style="color:#f9a8d4;">
                {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>

        {{-- Avatar / toggle button --}}
        <button id="user-menu-btn"
                class="w-8 h-8 rounded-full flex items-center justify-center focus:outline-none"
                style="background: linear-gradient(135deg, #be185d 0%, #9d174d 100%);
                       border: 1.5px solid rgba(236,72,153,0.4);">
            <i data-lucide="user" style="width:16px;height:16px;" class="text-white"></i>
        </button>

        {{-- Dropdown popup --}}
        <div id="user-menu-dropdown"
             class="absolute right-0 top-11 w-52 rounded-xl shadow-xl overflow-hidden z-50"
             style="display:none; background:#fff; border:1px solid #f0d6e8;">

            {{-- Header info --}}
            <div class="px-4 py-3" style="background:#fdf4f8; border-bottom:1px solid #f0d6e8;">
                <p class="text-xs font-bold" style="color:#4a0020;">{{ auth()->user()->name ?? auth()->user()->username }}</p>
                <p class="text-xs" style="color:#9d1550;">{{ auth()->user()->username }}</p>
                <span class="inline-block mt-1 text-[10px] font-semibold px-2 py-0.5 rounded-full"
                      style="background:#fce7f3; color:#9d1550;">
                    {{ ucfirst(auth()->user()->role) }}
                </span>
            </div>

            {{-- Ganti Profil --}}
            <a href="#"
               onclick="openProfileModal(); return false;"
               class="flex items-center gap-2 px-4 py-2.5 text-sm hover:bg-pink-50 transition-colors"
               style="color:#4a0020;">
                <i data-lucide="user-pen" style="width:14px;height:14px;color:#9d1550;"></i>
                Ganti Profil
            </a>

            {{-- Divider --}}
            <div style="border-top:1px solid #f0d6e8;"></div>

            {{-- Keluar --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2 px-4 py-2.5 text-sm hover:bg-red-50 transition-colors"
                        style="color:#dc2626;">
                    <i data-lucide="log-out" style="width:14px;height:14px;"></i>
                    Keluar
                </button>
            </form>

        </div>
    </div>
</header>

{{-- ── MODAL GANTI PROFIL ── --}}
<div id="profile-modal"
     class="fixed inset-0 z-50 items-center justify-center"
     style="display:none; background:rgba(74,0,32,0.3); backdrop-filter:blur(2px);">

    <div class="w-full max-w-sm mx-4 rounded-2xl shadow-2xl overflow-hidden"
         style="background:#fff; border:1px solid #f0d6e8;">

        {{-- Header modal --}}
        <div class="flex items-center justify-between px-5 py-4"
             style="background:#fdf4f8; border-bottom:1px solid #f0d6e8;">
            <div class="flex items-center gap-2">
                <i data-lucide="user-pen" style="width:16px;height:16px;color:#9d1550;"></i>
                <span class="font-semibold text-sm" style="color:#4a0020;">Ganti Profil</span>
            </div>
            <button onclick="closeProfileModal()"
                    class="p-1 rounded-lg hover:bg-pink-100 transition-colors"
                    style="color:#9d1550;">
                <i data-lucide="x" style="width:16px;height:16px;"></i>
            </button>
        </div>

        {{-- Body modal --}}
        <form method="POST" action="{{ route('profile.update') }}" class="px-5 py-4 flex flex-col gap-4">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div class="flex flex-col gap-1">
                <label class="text-xs font-medium" style="color:#9d1550;">Nama</label>
                <input type="text" name="name"
                       value="{{ auth()->user()->name ?? '' }}"
                       placeholder="Nama lengkap"
                       class="filter-input w-full"
                       style="border:1px solid #f0d6e8; border-radius:8px; padding:8px 12px; font-size:13px; outline:none; color:#4a0020;" />
            </div>

            {{-- Password baru --}}
            <div class="flex flex-col gap-1">
                <label class="text-xs font-medium" style="color:#9d1550;">Password Baru <span style="color:#c4a0b4;">(kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password"
                       placeholder="Password baru"
                       class="filter-input w-full"
                       style="border:1px solid #f0d6e8; border-radius:8px; padding:8px 12px; font-size:13px; outline:none; color:#4a0020;" />
            </div>

            {{-- Konfirmasi password --}}
            <div class="flex flex-col gap-1">
                <label class="text-xs font-medium" style="color:#9d1550;">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                       placeholder="Ulangi password baru"
                       class="filter-input w-full"
                       style="border:1px solid #f0d6e8; border-radius:8px; padding:8px 12px; font-size:13px; outline:none; color:#4a0020;" />
            </div>

            {{-- Tombol --}}
            <div class="flex gap-2 justify-end pt-1">
                <button type="button" onclick="closeProfileModal()"
                        class="px-4 py-2 text-xs rounded-lg border transition-colors"
                        style="border-color:#f0d6e8; color:#9d1550; background:#fdf4f8;">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 text-xs rounded-lg text-white transition-colors"
                        style="background:#9d1550;">
                    Simpan
                </button>
            </div>
        </form>

    </div>
</div>

{{-- ── SCRIPT DROPDOWN & MODAL ── --}}
<script>
    // Dropdown toggle
    document.getElementById('user-menu-btn').addEventListener('click', function (e) {
        e.stopPropagation();
        var dropdown = document.getElementById('user-menu-dropdown');
        dropdown.style.display = dropdown.style.display === 'none' || dropdown.style.display === '' ? 'block' : 'none';
    });

    // Tutup dropdown kalau klik di luar
    document.addEventListener('click', function () {
        document.getElementById('user-menu-dropdown').style.display = 'none';
    });

    // Modal profil
    function openProfileModal() {
        document.getElementById('user-menu-dropdown').style.display = 'none';
        var modal = document.getElementById('profile-modal');
        modal.style.display = 'flex';
        lucide.createIcons();
    }

    function closeProfileModal() {
        document.getElementById('profile-modal').style.display = 'none';
    }

    // Tutup modal kalau klik backdrop
    document.getElementById('profile-modal').addEventListener('click', function (e) {
        if (e.target === this) closeProfileModal();
    });
</script>