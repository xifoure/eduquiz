<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-screen-custom mx-auto px-4">
        <div class="flex justify-between h-20">
            <div class="flex">
                {{-- LOGO --}}
                <div class="shrink-0 flex items-center">
                    <a href="{{ Auth::check() ? route('dashboard.user') : url('/') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>
                {{-- LIST MENU --}}
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex justify-center">
                    <x-nav-link :href="route('dashboard.user')" :active="request()->routeIs('dashboard.user')">
                        Home
                    </x-nav-link>
                    <x-nav-link :href="route('student.myquiz')" :active="request()->routeIs('student.myquiz')">
                        My Quizzes
                    </x-nav-link>
                    <x-nav-link :href="route('student.mybadges')" :active="request()->routeIs('student.mybadges')">
                        My Achievement
                    </x-nav-link>
                </div>
            </div>

            {{-- DROPDOWN PROFILE --}}
            <div class="relative hidden sm:flex sm:items-center sm:ms-6">
                <button id="profileButton" class="flex items-center gap-2 md:gap-4 cursor-pointer hover:bg-white p-2 rounded-xl transition-all duration-200 border border-transparent hover:border-gray-100 hover:shadow-sm focus:outline-none">
                    <div class="text-right hidden sm:block">
                        <p class="text-base font-bold text-gray-900 leading-none">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1">{{ Auth::user()->roles[0]->name }}</p>
                    </div>
                    <div class="h-10 w-10 md:h-12 md:w-12 rounded-full bg-[#FFC107] flex items-center justify-center text-gray-900 font-bold text-lg shadow-sm border-2 border-white overflow-hidden relative">
                            <span class="z-10">{{ substr(Auth::user()->name ?? 'AD', 0, 2) }}</span>
                        <div class="absolute inset-0 bg-black opacity-0 hover:opacity-10 transition-opacity"></div>
                    </div>
                    <i class="fas fa-chevron-down text-gray-400 text-xs ml-1"></i>
                </button>
                <div id="profileDropdown" class="hidden absolute top-full right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 z-50 overflow-hidden transform transition-all duration-200 origin-top-right">
                    <div class="px-5 py-4 border-b border-gray-50 bg-gray-50">
                        <p class="text-sm font-bold text-gray-900">Akun Saya</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email ?? 'admin@eduquiz.com' }}</p>
                    </div>
                    <div class="py-2">
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-5 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            <i class="fas fa-user-cog w-6"></i>
                            <span>Pengaturan Profil</span>
                        </a>
                        <div class="border-t border-gray-50 my-1"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center px-5 py-3 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors text-left">
                                <i class="fas fa-sign-out-alt w-6"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- RESPONSIVE NAV MENU --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard.user')" :active="request()->routeIs('dashboard.user')">
                Home
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('dashboard.user')" :active="request()->routeIs('dashboard.user')">
                My Quizzes
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('dashboard.user')" :active="request()->routeIs('dashboard.user')">
                My Achievement
            </x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
