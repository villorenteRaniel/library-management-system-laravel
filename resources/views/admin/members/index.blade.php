@extends('layout.main')
@section('title', 'User Requests')
@section('content')
    <nav class="capitalize text-sm text-gray-500">
        <ol class="list-remove flex">
            <li>
                <a href="" class="hover:text-teal-600">
                    <i class="fa fa-home"></i>
                </a>
                <span class="mx-2">/</span>
            </li>
            <li>
                <a href="" class="hover:text-teal-600">
                    <span>member management</span>
                </a>
            </li>
        </ol>
    </nav>

    <!-- wrapper -->
    <div class="rounded-lg shadow-lg bg-white">
        <h1 class="mt-5 px-2 text-xl capitalize texttext-center">rent request management</h1>
        <!-- table header -->
        <div class="px-2 mb-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <!-- search bar -->
            <div class="mt-3 flex relative items-center">
                <i class="fa fa-search text-sm text-gray-500 absolute left-3"></i>
                <input type="search" placeholder="Search members' request"
                    class="rounded-full pl-10 py-2 md:128 w-full border border-gray-300 focus:outline-none focus:ring-1 focus:ring-teal-500">
            </div>
            <!-- buttons -->
            <div class="flex justify-center items-center md:justify-end gap-4">
                <!-- filter -->
                <form action="" method="GET">
                    <div class="flex gap-2 items-center text-sm">
                        <label for="" class="capitalize">showing</label>
                        <select name="perPage" id="perPage" onchange="this.form.submit()"
                            class="px-3 py-1.5 border border-gray-300 rounded cursor-pointer transition-all">
                            <option value="5" {{ request('perPage') == 5 ? 'selected' : '' }}>5</option>
                            <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
                            <option value="20" {{ request('perPage') == 20 ? 'selected' : '' }}>20</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-5 overflow-x-auto px-2">
            <table class="min-w-full table-fixed divide-y divide-gray-300">
                <thead class="bg-teal-500 tracking-wider uppercase text-xs text-left text-white/90">
                    <tr>
                        <th class="px-6 py-3 w-1/4">name</th>
                        <th class="px-6 py-3 w-1/3">book</th>
                        <th class="px-6 py-3 w-1/6">status</th>
                        <th class="px-6 py-3 w-1/4">action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y text-gray-700 divide-gray-300">
                    @foreach ($rents as $rent)
                        <!-- table data -->
                        <tr class="hover:bg-stone-300/80">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="capitalize text-sm">{{ $rent->user->firstname }}
                                    {{ $rent->user->lastname }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="capitalize text-sm font-medium">{{ $rent->book->title }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @switch($rent->status)
                                    @case('pending')
                                        <div class="bg-amber-500 rounded-full flex items-center justify-center px-2">
                                            <span class="capitalize text-sm text-white/90 font-medium">{{ $rent->status }}</span>
                                        </div>
                                    @break

                                    @case('return_pending')
                                        <div class="bg-amber-500 rounded-full flex items-center justify-center px-2">
                                            <span class="capitalize text-sm text-white/90 font-medium">{{ $rent->status }}</span>
                                        </div>
                                    @break

                                    @case('approved')
                                        <div class="bg-sky-500 rounded-full flex items-center justify-center px-2">
                                            <span class="capitalize text-sm text-white/90 font-medium">{{ $rent->status }}</span>
                                        </div>
                                    @break

                                    @case('declined')
                                        <div class="bg-red-500 rounded-full flex items-center justify-center px-2">
                                            <span class="capitalize text-sm text-white/90 font-medium">{{ $rent->status }}</span>
                                        </div>
                                    @break

                                    @case('returned')
                                        <div class="bg-teal-500 rounded-full flex items-center justify-center px-2">
                                            <span class="capitalize text-sm text-white/90 font-medium">{{ $rent->status }}</span>
                                        </div>
                                    @break
                                @endswitch
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap flex gap-1 items-center">
                                @switch($rent->status)
                                    @case('pending')
                                        <!-- Decline -->
                                        <button data-id="{{ $rent->id }}"
                                            class="declineRentBtn bg-red-500 rounded px-3 py-0.5 text-white/90 cursor-pointer hover:bg-red-600 transition-all">
                                            <i class="fa fa-xmark text-sm"></i>
                                            Decline
                                        </button>

                                        <!-- Approve -->
                                        <button data-id="{{ $rent->id }}"
                                            class="approveRentBtn bg-teal-500 rounded px-1.5 py-0.5 text-white/90 cursor-pointer hover:bg-teal-600 transition-all">
                                            <i class="fa fa-check text-sm"></i>
                                            Approve
                                        </button>
                                    @break

                                    @case('approved')
                                        <!-- Mark as returned (disabled) -->
                                        <button disabled
                                            class="bg-gray-400 rounded px-1.5 py-0.5 text-white/80 cursor-not-allowed transition-all">
                                            <i class="fa fa-rotate-left text-sm"></i>
                                            Waiting for user return...
                                        </button>
                                    @break

                                    @case('return_pending')
                                        <!-- Active Mark as Returned -->
                                        <button data-id="{{ $rent->id }}"
                                            class="returnRentBtn bg-amber-500 hover:bg-amber-600 rounded px-1.5 py-0.5 text-white/90 cursor-pointer transition-all">
                                            <i class="fa fa-rotate-left text-sm"></i>
                                            Mark as Returned
                                        </button>
                                    @break

                                    @case('returned')
                                        <!-- Archive button -->
                                        <button disabled
                                            class="archiveRentBtn bg-teal-500 rounded px-1.5 py-0.5 text-white/90 cursor-default transition-all">
                                            <i class="fa fa-check text-sm"></i>
                                            completed
                                        </button>
                                    @break

                                    @case('declined')
                                        <!-- Archive button -->
                                        <button disabled
                                            class="archiveRentBtn bg-red-500 rounded px-1.5 py-0.5 text-white/90 cursor-default transition-all">
                                            <i class="fa fa-xmark text-sm"></i>
                                            declined
                                        </button>
                                    @break

                                    @default
                                        <button disabled
                                            class="bg-red-500 rounded px-1.5 py-0.5 text-white/70 cursor-not-allowed transition-all">
                                            <i class="fa fa-trash text-sm"></i>
                                            Archived
                                        </button>
                                @endswitch

                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- pagination -->
    <div class="mt-3">
        {{ $rents->links() }}
    </div>
@endsection
