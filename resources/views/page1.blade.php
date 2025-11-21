<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Document</title>
</head>

<body class="h-full bg-gray-50 font-sans">
    <div class="flex h-full">
        <aside class="flex flex-col w-64 text-gray-300 bg-slate-700">
            <div class="text-center flex justify-center items-center">
                <i class="fa fa-school"></i>
                <span class="text-xl font-bold capitalize mb-5">CLSU library</span>
            </div>

            <div class="flex flex-row mb-5 mt-5 space-x-3 p-6">
                <div class="bg-teal-500 h-10 w-10 flex justify-center rounded-full items-center">
                    <span class="capitalize">a</span>
                </div>
                <div class="flex flex-col justify-center text-xs">
                    <span class="capitalize font-bold">raniel villorente</span>
                    <span class="text-muted">ranielvillorente@gmail.com</span>
                </div>
            </div>

            <nav class="flex-1 flex flex-col space-y-5 text-sm">

                <a href="" class="px-4 py-3 hover:bg-slate-600 hover:text-teal-600 transition-colors space-x-3">
                    <i class="fa fa-home"></i>
                    <span class="capitalize">dashboard</span>
                </a>

                <a href="" class="px-4 py-3 hover:bg-slate-600 hover:text-teal-600 transition-colors space-x-3">
                    <i class="fa fa-book"></i>
                    <span class="capitalize">book management</span>
                </a>

                <a href="" class="px-4 py-3 hover:bg-slate-600 hover:text-teal-600 transition-colors space-x-3">
                    <i class="fa fa-users"></i>
                    <span class="capitalize">user management</span>
                </a>

                <a href="" class="mt-auto mb-5 px-4 py-3 hover:bg-slate-600 hover:text-teal-600 transition-colors space-x-3">
                    <i class="fa fa-power-off"></i>
                    <span class="capitalize">logout</span>
                </a>
            </nav>
        </aside>
        <div class="flex-1 flex flex-col">
            <div class="my-5 mx-5 flex flex-row justify-between">
                <!-- search bar -->
                <input type="search"
                    class="px-3 py-2 w-128 rounded-full focus:outline-none focus:ring-1 focus:ring-teal-600"
                    placeholder="search">
                <div class="flex flex-row">
                    <!-- profile pic -->
                    <div class="h-10 w-10 rounded-full text-gray-300 bg-teal-600 flex justify-center items-center">
                        <span class="capitalize">RV</span>
                    </div>
                </div>
            </div>
            <main class="p-6">
                <!-- cards section  -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- card 1 -->
                    <div class="rounded px-4 py-8 bg-sky-500 shadow-lg text-gray-300">
                        <div class="flex flex-row items-center space-x-5">
                            <!-- stat logo -->
                            <div class="h-12 w-12 rounded bg-white"></div>
                            <div>
                                <h1 class="text-md font-medium capitalize">total books</h1>
                                <h1 class="font-bold text-3xl">200</h1>
                            </div>
                        </div>
                    </div>

                    <!-- card 2 -->
                    <div class="rounded px-4 py-8 bg-teal-500 shadow-lg text-gray-300">
                        <div class="flex flex-row items-center space-x-5">
                            <!-- stat logo -->
                            <div class="h-12 w-12 rounded bg-white"></div>
                            <div>
                                <h1 class="text-md font-medium capitalize">total books</h1>
                                <h1 class="font-bold text-3xl">200</h1>
                            </div>
                        </div>
                    </div>

                    <!-- card 3 -->
                    <div class="rounded px-4 py-8 bg-violet-500 shadow-lg text-gray-300">
                        <div class="flex flex-row items-center space-x-5">
                            <!-- stat logo -->
                            <div class="h-12 w-12 rounded bg-white"></div>
                            <div>
                                <h1 class="text-md font-medium capitalize">total books</h1>
                                <h1 class="font-bold text-3xl">200</h1>
                            </div>
                        </div>
                    </div>

                    <!-- card 3 -->
                    <div class="rounded px-4 py-8 bg-red-500 shadow-lg text-gray-300">
                        <div class="flex flex-row items-center space-x-5">
                            <!-- stat logo -->
                            <div class="h-12 w-12 rounded bg-white"></div>
                            <div>
                                <h1 class="text-md font-medium capitalize">total books</h1>
                                <h1 class="font-bold text-3xl">200</h1>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="mt-5 bg-white px-4 py-4 rounded-sm shadow-sm space-y-5">
                    <h1 class="text-lg font-medium capitalize">recent activities</h1>
                    <!-- activity -->
                    <div class="mt-5 flex justify-between">
                        <div class="flex flex-row space-x-2 items-center">
                            <!-- indicator color -->
                            <div class="h-3 w-3 bg-teal-500 rounded-full"></div>
                            <!-- action -->
                            <p class="text-sm font-light">Book "Demon Slayer" returned by John Doe</p>
                        </div>
                        <!-- time of activity -->
                        <p class="text-sm font-light italic">12 minutes ago</p>
                    </div>

                    <!-- activity -->
                    <div class="mt-5 flex justify-between">
                        <div class="flex flex-row space-x-2 items-center">
                            <!-- indicator color -->
                            <div class="h-3 w-3 bg-sky-500 rounded-full"></div>
                            <!-- action -->
                            <p class="text-sm font-light">New user registered: Jane Doe</p>
                        </div>
                        <!-- time of activity -->
                        <p class="text-sm font-light italic">1 day ago</p>
                    </div>

                    <!-- activity -->
                    <div class="mt-5 flex justify-between">
                        <div class="flex flex-row space-x-2 items-center">
                            <!-- indicator color -->
                            <div class="h-3 w-3 bg-amber-500 rounded-full"></div>
                            <!-- action -->
                            <p class="text-sm font-light">Book "Black Clover" borrowed by Taylor Swift</p>
                        </div>
                        <!-- time of activity -->
                        <p class="text-sm font-light italic">2 days ago</p>
                    </div>

                    <!-- activity -->
                    <div class="mt-5 flex justify-between">
                        <div class="flex flex-row space-x-2 items-center">
                            <!-- indicator color -->
                            <div class="h-3 w-3 bg-red-500 rounded-full"></div>
                            <!-- action -->
                            <p class="text-sm font-light">Book "The Bible" overdue for user: Raniel Villorente</p>
                        </div>
                        <!-- time of activity -->
                        <p class="text-sm font-light italic">2 days ago</p>
                    </div>
                </div>

            </main>
        </div>
    </div>
</body>

</html>
