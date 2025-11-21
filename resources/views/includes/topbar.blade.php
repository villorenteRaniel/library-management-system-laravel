<div class="my-5 mx-5 flex flex-row justify-between">
    <div class="flex flex-row items-center gap-3">
        <button id="drawerToggle" class="w-8 h-8  md:hidden bg-teal-500 hover:bg-teal-600 cursor-pointer rounded text-gray-300">
            <i class="fa fa-bars"></i>
        </button>
        @if (Auth::user() && Auth::user()->role === 'member')
            <form action="{{ route('home.searchResults') }}" method="GET"
                class="flex items-center relative w-full xl:w-128">
                <i class="fa fa-search absolute left-3 text-gray-400"></i>
                <input type="text" name="query"
                    class="px-3 py-2 pl-10 w-full border text-sm border-gray-300 rounded-full focus:outline-none focus:ring-1 focus:ring-teal-600"
                    placeholder="Search books" required>
                <button type="submit"
                    class="ml-2 px-4 py-2 bg-teal-500 text-white rounded-full hover:bg-teal-600 transition-all">
                    Search
                </button>
            </form>
        @endif

    </div>

    @guest
        <a href="{{ route('auth.signin') }}"
            class="px-8 text-white text-sm uppercase font-medium bg-teal-500 rounded-full flex justify-center items-center hover:bg-teal-600">
            <span>Sign in</span>
        </a>
    @endguest

</div>
