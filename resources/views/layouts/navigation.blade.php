<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Logo -->
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <span class="font-bold text-xl text-slate-700">
                            Security Risk Management System
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    @if(auth()->user()->role === 'admin')
                        <x-nav-link :href="route('organizations.index')" :active="request()->routeIs('organizations.*')">
                            Organizations
                        </x-nav-link>
                    @endif

                    <x-nav-link :href="route('assets.index')" :active="request()->routeIs('assets.*')">
                        Assets
                    </x-nav-link>

                    <x-nav-link :href="route('vulnerabilities.index')" :active="request()->routeIs('vulnerabilities.*')">
                        Vulnerabilities
                    </x-nav-link>

                    <x-nav-link :href="route('evidences.index')" :active="request()->routeIs('evidences.*')">
                        Evidence
                    </x-nav-link>

                </div>
            </div>

            <!-- Right Side -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">

                <!-- Role Badge -->
                <span class="mr-3 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase text-slate-600">
                    {{ auth()->user()->role }}
                </span>

                <!-- Settings Dropdown -->
                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:text-gray-800">

                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                ▼
                            </div>

                        </button>
                    </x-slot>

                    <x-slot name="content">

                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Logout
                            </x-dropdown-link>
                        </form>

                    </x-slot>

                </x-dropdown>

            </div>

            <!-- Mobile Menu Button -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100">

                    ☰

                </button>
            </div>

        </div>
    </div>

</nav>