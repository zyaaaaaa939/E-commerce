{{-- resources/views/layouts/navigation.blade.php --}}
{{-- Vendora Premium Sidebar --}}

<aside x-data="{ open: false }"
    class="fixed inset-y-0 left-0 z-50 w-72
           bg-[#070B1D]/95 backdrop-blur-2xl
           border-r border-white/10
           flex flex-col overflow-hidden
           transition-all duration-300
           sm:translate-x-0"
    :class="{ '-translate-x-full': !open, 'translate-x-0': open }">

    {{-- BACKGROUND GLOW --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-24 -left-20 w-72 h-72 bg-blue-600/20 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-0 right-0 w-72 h-72 bg-purple-600/20 blur-[120px] rounded-full"></div>
    </div>

    {{-- BRAND --}}
    <div class="relative z-10 px-6 py-6 border-b border-white/5">

        <div class="flex items-center gap-4">

            {{-- LOGO --}}
            <!-- <div class="relative">
                <div class="absolute inset-0 bg-blue-500 blur-xl opacity-40 rounded-2xl"></div>

                <div class="relative flex items-center justify-center
                            w-12 h-12 rounded-2xl
                            bg-gradient-to-br from-blue-500 to-purple-600
                            shadow-2xl shadow-blue-500/20">

                    <x-application-logo class="block h-6 w-auto fill-current text-white" />
                </div>
            </div> -->

            {{-- BRAND TEXT --}}
            <div>
                <h1 class="text-xl font-black tracking-tight text-white">
                    Ven<span class="bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">dora</span>
                </h1>

                <p class="text-xs text-slate-500 mt-0.5 tracking-wide">
                    Premium Commerce Panel
                </p>
            </div>

        </div>

    </div>

    {{-- NAVIGATION --}}
    <nav class="relative z-10 flex-1 overflow-y-auto px-4 py-6">

        {{-- MAIN --}}
        <div class="mb-7">

            <p class="px-3 mb-3 text-[10px] uppercase tracking-[0.25em]
                      font-bold text-slate-600">
                Main Menu
            </p>

            <div class="space-y-2">

                {{-- DASHBOARD --}}
                <x-sidebar-nav-link
                    :href="route('admin.dashboard')"
                    :active="request()->routeIs('dashboard')">

                    <x-slot name="icon">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7"/>
                            <rect x="14" y="3" width="7" height="7"/>
                            <rect x="14" y="14" width="7" height="7"/>
                            <rect x="3" y="14" width="7" height="7"/>
                        </svg>
                    </x-slot>

                    Dashboard
                </x-sidebar-nav-link>

                {{-- PRODUCTS --}}
                <x-sidebar-nav-link
                    :href="route('admin.products.index')"
                    :active="request()->routeIs('products.*')">

                    <x-slot name="icon">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <path d="M16 10a4 4 0 01-8 0"/>
                        </svg>
                    </x-slot>

                    Produk
                </x-sidebar-nav-link>

                {{-- ORDERS --}}
                <x-sidebar-nav-link
                    :href="route('admin.orders.index')"
                    :active="request()->routeIs('orders.*')">

                    <x-slot name="icon">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                            <rect x="9" y="3" width="6" height="4" rx="2"/>
                            <line x1="9" y1="12" x2="15" y2="12"/>
                            <line x1="9" y1="16" x2="13" y2="16"/>
                        </svg>
                    </x-slot>

                    Pesanan
                </x-sidebar-nav-link>

            </div>

        </div>

        {{-- SETTINGS --}}
        <div>

            <p class="px-3 mb-3 text-[10px] uppercase tracking-[0.25em]
                      font-bold text-slate-600">
                Pengaturan
            </p>

            <div class="space-y-2">

                {{-- PROFILE --}}
                <x-sidebar-nav-link
                    :href="route('profile.edit')"
                    :active="request()->routeIs('profile.*')">

                    <x-slot name="icon">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </x-slot>

                    Profil
                </x-sidebar-nav-link>

            </div>

        </div>

    </nav>

    {{-- USER CARD --}}
    <div class="relative z-10 p-4 border-t border-white/5">

        <div class="relative overflow-hidden rounded-3xl
                    bg-white/5 border border-white/10
                    backdrop-blur-2xl p-4">

            {{-- glow --}}
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-blue-500/10 blur-3xl rounded-full"></div>
            </div>

            <div class="relative z-10 flex items-center gap-3">

                {{-- AVATAR --}}
                <div class="flex-shrink-0 relative">

                    <div class="absolute inset-0 bg-blue-500 blur-xl opacity-30 rounded-full"></div>

                    <div class="relative flex items-center justify-center
                                w-12 h-12 rounded-full
                                bg-gradient-to-br from-blue-500 to-purple-600
                                text-white font-bold text-sm shadow-xl">

                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}

                    </div>

                </div>

                {{-- USER --}}
                <div class="flex-1 min-w-0">

                    <p class="text-sm font-semibold text-white truncate">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="text-xs text-slate-500 truncate mt-0.5">
                        {{ Auth::user()->email }}
                    </p>

                </div>

                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="flex items-center justify-center
                               w-10 h-10 rounded-xl
                               bg-white/5 border border-white/10
                               text-slate-400
                               hover:text-white
                               hover:bg-red-500/20
                               hover:border-red-400/20
                               transition-all duration-200">

                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round" viewBox="0 0 24 24">

                            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>

                        </svg>

                    </button>

                </form>

            </div>

        </div>

    </div>

</aside>

{{-- MOBILE OVERLAY --}}
<div x-data="{ open: false }"
     @sidebar-open.window="open = true"
     @sidebar-close.window="open = false">

    <div x-show="open"
         @click="open = false"
         class="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm sm:hidden"
         x-transition:enter="transition-opacity duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100">

    </div>

</div>