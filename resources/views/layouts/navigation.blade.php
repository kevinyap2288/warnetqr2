<div class="flex min-h-screen bg-gray-100">
    <!-- Sidebar -->
<aside class="w-64 bg-white shadow-md flex flex-col">
    <div class="p-4 border-b">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
            <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
            <span class="font-bold text-lg">MyApp</span>
        </a>
    </div>

    <nav class="mt-4 flex-1">
        <ul class="space-y-2 text-center"> {{-- biar teksnya ke tengah --}}
            <li>
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-lg font-semibold">
                    {{ __('Dashboard') }}
                </x-nav-link>
            </li>
            <li>
                <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="text-lg font-semibold">
                    {{ __('Users') }}
                </x-nav-link>
            </li>
            <li>
                <x-nav-link :href="route('computers.index')" :active="request()->routeIs('computers.*')" class="text-lg font-semibold">
                    {{ __('Computers') }}
                </x-nav-link>
            </li>
        </ul>
    </nav>
</aside>



    <!-- Main Content -->
    <div class="flex-1">
        <!-- Topbar -->
        <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
            <h1 class="text-lg font-semibold">@yield('title', 'Dashboard')</h1>
            <div class="flex items-center space-x-4">
                <span class="text-gray-600">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-500 hover:underline">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-6">
            @yield('content')
        </main>
    </div>
</div>
