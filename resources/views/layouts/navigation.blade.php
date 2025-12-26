<nav x-data="{ open: false }" class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Left -->
            <div class="flex">
                <div class="flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-bold text-lg">
                        URL Shortener
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden sm:flex sm:space-x-6 sm:ml-10">

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    {{-- SuperAdmin --}}
                    @if(auth()->user()->hasRole('SuperAdmin'))
                        <x-nav-link :href="route('invite.index')" :active="request()->routeIs('invite.*')">
                            Companies & Admins
                        </x-nav-link>
                    @endif

                    {{-- Admin --}}
                    @if(auth()->user()->hasRole('Admin'))
                        <x-nav-link :href="route('invite.index')" :active="request()->routeIs('invite.*')">
                            Invite Users
                        </x-nav-link>

                        <x-nav-link :href="route('short-urls.index')" :active="request()->routeIs('short-urls.*')">
                            View Short URLs
                        </x-nav-link>
                    @endif

                    {{-- Member --}}
                    @if(auth()->user()->hasRole('Member'))
                        <x-nav-link :href="route('short-urls.index')" :active="request()->routeIs('short-urls.*')">
                            View Short URLs
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Right -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center text-sm">
                            {{ auth()->user()->name }}
                            <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Hamburger -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>
