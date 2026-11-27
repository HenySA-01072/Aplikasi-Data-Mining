{{-- ================= SIDEBAR ================= --}}
<aside id="sidebar"
    class="w-56 shrink-0 flex flex-col py-4 px-3 gap-1 overflow-y-auto
           transition-all duration-300
           fixed lg:static top-14 left-0 bottom-0
           z-40
           -translate-x-full lg:translate-x-0
           shadow-xl"
    style="background: linear-gradient(180deg, #4a0020 0%, #7d1040 60%, #9d1550 100%);">

    <p class="text-[11px] font-semibold uppercase tracking-widest text-white/30 px-3 mb-2">
        Menu
    </p>

    {{-- DASHBOARD --}}
    <a href="{{ route('admin.dashboard') }}"
       class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}
              flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
              w-full text-left transition
              {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
        <i data-lucide="layout-dashboard" class="w-[18px] h-[18px]"></i>
        Dashboard
    </a>

    {{-- NAIVE BAYES --}}
    <a href="{{ route('admin.proses_naive_bayes') }}"
       class="sidebar-item {{ request()->routeIs('admin.proses_naive_bayes') ? 'active' : '' }}
              flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
              w-full text-left transition
              {{ request()->routeIs('admin.proses_naive_bayes') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
        <i data-lucide="brain" class="w-[18px] h-[18px]"></i>
        Proses Naive Bayes
    </a>

    {{-- INFORMASI HASIL --}}
    <a href="{{ route('admin.informasi-hasil') }}"
       class="sidebar-item {{ request()->routeIs('admin.informasi-hasil') ? 'active' : '' }}
              flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
              w-full text-left transition
              {{ request()->routeIs('admin.informasi-hasil') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
        <i data-lucide="bar-chart-2" class="w-[18px] h-[18px]"></i>
        Informasi Hasil
    </a>

    {{-- PENGATURAN --}}
    <a href="{{ route('admin.pengaturan') }}"
       class="sidebar-item {{ request()->routeIs('admin.pengaturan') ? 'active' : '' }}
              flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
              w-full text-left transition
              {{ request()->routeIs('admin.pengaturan') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
        <i data-lucide="settings" class="w-[18px] h-[18px]"></i>
        Pengaturan
    </a>

</aside>

{{-- OVERLAY MOBILE --}}
<div id="sidebar-overlay"
    class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"
    style="top:56px;">
</div>