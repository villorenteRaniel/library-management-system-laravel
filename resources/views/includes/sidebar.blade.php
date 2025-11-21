<aside id="sidebar" class="fixed left-0 top-0 h-full w-64 bg-white/90 text-gray-700 transform -translate-x-full transition-transform duration-300 z-40 md:relative md:translate-x-0 lg:flex flex-col">
    <div class="mt-5 text-center flex flex-col justify-center items-center">
        <img src="{{ url('/images/clsu_logo.png') }}" alt="" class="h-18 w-18">
        <span class="text-xl font-bold capitalize mb-5">CLSU library</span>
    </div>

    <div class="flex flex-row mb-5 mt-5 space-x-3 p-6">
        <img src="{{Auth::check() ? Auth::user()->avatar : asset('images/default_profile.jpg') }}" alt="avatar.png" class="h-10 w-10 rounded-full">
        <div class="flex flex-col justify-center text-xs">
            <span class="capitalize font-bold">
                {{ Auth::check() ? Auth::user()->firstname . ' ' . Auth::user()->lastname : 'Guest' }}
            </span>
            <span class="text-muted">
                {{ Auth::check() ? Auth::user()->email : 'Guest Account' }}
            </span>

        </div>
    </div>

    <nav class="flex-1 flex flex-col text-sm font-medium">

        @if (Auth::check() && Auth::user()->role === 'administrator')
            {{-- ✅ Administrator Menu --}}
            <a href="{{ route('admin.index') }}" id="adminDashboard"
                class="px-6 py-4 hover:bg-gray-300 hover:text-teal-600  transition-colors space-x-3 
                {{request()->routeIs('admin.index') ? 'border-l-4 pl-5 text-teal-600 bg-gray-300' : ''}}  ">
                <i class="fa fa-home"></i>
                <span class="capitalize">dashboard</span>
            </a>

            <a href="{{ route('books.index') }}" id="bookManagement"
                class="px-6 py-4 hover:bg-gray-300 hover:text-teal-600 transition-colors space-x-3
                {{request()->routeIs('books.*') ? 'border-l-4 pl-5 text-teal-600 bg-gray-300' : ''}}">
                <i class="fa fa-book"></i>
                <span class="capitalize">book management</span>
            </a>

            <a href="{{route('members.index')}}" id="userManagement"
                class="px-6 py-4 hover:bg-gray-300 hover:text-teal-600 transition-colors space-x-3
                {{request()->routeIs('members.*') ? 'border-l-4 pl-5 text-teal-600 bg-gray-300' : ''}}">
                <i class="fa fa-users"></i>
                <span class="capitalize">user requests</span>
            </a>
        @else
            {{-- ✅ Guest OR Member Menu --}}
            <a href="{{route('home.index')}}"
                class="px-6 py-4 hover:bg-gray-300 hover:text-teal-600 transition-colors space-x-3
                {{request()->routeIs('home.*') ? 'border-l-4 pl-5 text-teal-600 bg-gray-300' : ''}}">
                <i class="fa fa-home"></i>
                <span class="capitalize">home</span>
            </a>

            <a href="{{route('myBooks.index')}}" 
                class="px-6 py-4 hover:bg-gray-300 hover:text-teal-600 transition-colors space-x-3
                {{request()->routeIs('myBooks.*') ? 'border-l-4 pl-5 text-teal-600 bg-gray-300' : ''}}">
                <i class="fa fa-bookmark"></i>
                <span class="capitalize">my books</span>
            </a>
        @endif

        {{-- Logout (only show if logged in) --}}
        @auth
            <form action="{{ route('auth.logout') }}" method="POST"
                class="mt-auto mb-5 px-6 py-4 hover:bg-gray-300 hover:text-teal-600 transition-colors cursor-pointer">
                @csrf
                <button class="cursor-pointer space-x-3">
                    <i class="fa fa-power-off"></i>
                    <span class="capitalize">logout</span>
                </button>
            </form>
        @endauth

    </nav>

</aside>

<!-- Overlay when drawer is open -->
<div id="drawerOverlay" class="fixed inset-0 bg-black/50 hidden z-30 md:hidden"></div>
