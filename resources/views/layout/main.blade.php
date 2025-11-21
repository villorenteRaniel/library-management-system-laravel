<!-- header -->
@include('includes.header')

<body class="h-full bg-slate-200 font-sans">
    <div class="flex h-full">
        <!-- sidebar -->
        @include('includes.sidebar')
        <div class="flex-1 flex flex-col min-w-0">
            <!-- topbar -->
            @include('includes.topbar')
            <!-- main content -->
            <main class="p-6 overflow-y-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- JS -->
    <script>
        var $input = $('#book_cover');
        var $preview = $('#cover-preview')

        $input.on('change', function(e) {
            var file = this.files[0];

            var url = URL.createObjectURL(file);
            $preview.html('<img src="' + url + '" class="object-cover w-full h-full rounded" />').fadeIn();
            $('#cover-filename').text(file.name);

        });

        $(document).ready(function() {
            let debounceTimer;

            $('#bookSearch').on('keyup', function() {
                clearTimeout(debounceTimer);

                debounceTimer = setTimeout(() => {
                    let query = $(this).val();

                    $.ajax({
                        url: "{{ route('books.search') }}",
                        type: "GET",
                        data: {
                            query: query
                        },
                        beforeSend: function() {
                            $('#bookTableBody').html(`
                                <tr>
                                    <td colspan="6" class="py-4 text-center text-gray-500 italic">
                                        Searching...
                                    </td>
                                </tr>
                            `);
                        },
                        success: function(response) {
                            let rows = '';
                            let books = response.books;

                            if (books.length > 0) {
                                books.forEach(book => {
                                    rows += `
                                        <tr class="hover:bg-stone-300/80">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="capitalize text-sm font-medium">${book.title}</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="capitalize text-sm italic">${book.author?.name ?? 'N/A'}</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="capitalize text-sm">${book.isbn ?? '-'}</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="bg-purple-500 rounded-full flex items-center justify-center px-2">
                                                    <span class="capitalize text-sm text-white/90 font-medium">${book.category?.name ?? 'Uncategorized'}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="${book.status === 'available' ? 'bg-teal-500' : 'bg-red-500'} rounded-full flex items-center justify-center px-2">
                                                    <span class="capitalize text-sm text-white/90 font-medium">${book.status}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap flex gap-1 items-center">
                                                 <button type="button" data-id="${book.id}" data-url="${viewUrl}"
                                                    class="view-book-btn flex h-7 w-7 bg-sky-500 rounded justify-center items-center hover:bg-sky-600 transition-all cursor-pointer">
                                                    <i class="fa fa-eye text-sm text-white/90"></i>
                                                </button>
                                                <a href="/books/${book.id}/edit"
                                                    class="flex h-7 w-7 bg-teal-500 rounded justify-center items-center hover:bg-teal-600 transition-all">
                                                    <i class="fa fa-pen-to-square text-sm text-white/90"></i>
                                                </a>
                                                <button data-id="${book.id}"
                                                    class="delBookBtn bg-red-500 rounded px-1.5 py-0.5 items-center cursor-pointer hover:bg-red-600 transition-all">
                                                    <i class="fa fa-trash text-sm text-white/90"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    `;
                                });
                            } else {
                                rows = `
                                    <tr>
                                        <td colspan="6" class="py-4 text-center text-gray-500 italic">
                                            No results found.
                                        </td>
                                    </tr>
                                `;
                            }

                            $('#bookTableBody').html(rows);
                        },
                        error: function() {
                            $('#bookTableBody').html(`
                                <tr>
                                    <td colspan="6" class="py-4 text-center text-red-500 italic">
                                        Something went wrong. Please try again.
                                    </td>
                                </tr>
                            `);
                        }
                    });
                }, 300); // debounce delay
            });
        });

        $(document).ready(function() {
            $('#drawerToggle').click(function() {
                $('#sidebar').toggleClass('-translate-x-full');
                $('#drawerOverlay').toggleClass('hidden');
            });

            $('#drawerOverlay').click(function() {
                $('#sidebar').addClass('-translate-x-full');
                $(this).addClass('hidden');
            });
        });
    </script>
</body>

</html>
