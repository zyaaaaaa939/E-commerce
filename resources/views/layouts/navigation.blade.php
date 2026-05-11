{{-- resources/views/layouts/navigation.blade.php --}}
{{-- Sidebar layout — replace the original navigation.blade.php --}}

<aside x-data="{ open: false }"
    class="fixed inset-y-0 left-0 z-50 flex flex-col w-64 bg-gray-900 border-r border-gray-800 transition-transform duration-300
           sm:translate-x-0"
    :class="{ '-translate-x-full': !open, 'translate-x-0': open }">

    {{-- Brand --}}
    <div class="flex items-center gap-3 px-5 py-5 border-b border-gray-800">
        <div class="flex items-center justify-center w-9 h-9 bg-blue-600 rounded-xl flex-shrink-0">
            <x-application-logo class="block h-5 w-auto fill-current text-white" />
        </div>
        <div>
            <p class="text-sm font-semibold text-gray-100 leading-tight">ShopBuy</p>
            <p class="text-xs text-gray-500">Management Panel</p>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-0.5">

        {{-- Section: Main --}}
        <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-widest text-gray-500">Main</p>

        {{-- Dashboard --}}
        <x-sidebar-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('dashboard')">
            <x-slot name="icon">
                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                    <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                </svg>
            </x-slot>
            {{ __('Dashboard') }}
        </x-sidebar-nav-link>

        {{-- Daftar Produk --}}
        <x-sidebar-nav-link :href="route('admin.products.index')" :active="request()->routeIs('products.*')">
            <x-slot name="icon">
                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 01-8 0"/>
                </svg>
            </x-slot>
            {{ __('Daftar Produk') }}
        </x-sidebar-nav-link>

        {{-- Pesanan --}}
        <x-sidebar-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('orders.*')">
            <x-slot name="icon">
                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                    <rect x="9" y="3" width="6" height="4" rx="2"/>
                    <line x1="9" y1="12" x2="15" y2="12"/>
                    <line x1="9" y1="16" x2="13" y2="16"/>
                </svg>
            </x-slot>
            {{ __('Pesanan') }}
        </x-sidebar-nav-link>

        {{-- Section: Pengaturan --}}
        <p class="px-3 pt-5 pb-2 text-[10px] font-semibold uppercase tracking-widest text-gray-500">Pengaturan</p>

        {{-- Profile --}}
        <x-sidebar-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
            <x-slot name="icon">
                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </x-slot>
            {{ __('Profil') }}
        </x-sidebar-nav-link>

    </nav>

    {{-- User + Logout --}}
    <div class="flex items-center gap-3 px-4 py-4 border-t border-gray-800">
        {{-- Avatar initials --}}
        <div class="flex-shrink-0 flex items-center justify-center w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-blue-600 text-white text-xs font-semibold">
            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-gray-100 truncate">{{ Auth::user()->name }}</p>
            <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
        </div>
        {{-- Logout button --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" title="Log Out"
                class="flex items-center justify-center text-gray-500 hover:text-gray-300 transition-colors duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
            </button>
        </form>
    </div>

</aside>

{{-- Mobile overlay --}}
<div x-data="{ open: false }"
     @sidebar-open.window="open = true"
     @sidebar-close.window="open = false">
    <div x-show="open" @click="open = false"
         class="fixed inset-0 z-40 bg-black/60 sm:hidden"
         x-transition:enter="transition-opacity duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100">
    </div>
</div>