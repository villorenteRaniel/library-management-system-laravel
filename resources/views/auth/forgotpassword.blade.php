<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Login</title>

    <style>
        /* background gradient that fits your teal theme */
        body {
            background: url('/images/clsu_campus.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
        }
    </style>
</head>

<body class="h-full font-sans flex justify-center items-center relative">

    <!-- overlay -->
    <div class="absolute inset-0 bg-black/40 z-0"></div>

    <div class="relative z-10 rounded-2xl bg-white/90 backdrop-blur-md shadow-2xl p-8 w-full max-w-md">
        <form action="{{route('auth.sendResetEmailLink')}}" class="px-4 md:px-8" method="POST">
            @csrf
            <!-- header -->
            <div class="text-center mb-8">
                <h1 class="capitalize font-bold text-2xl text-gray-800">forgot password</h1>
                <p class="text-sm text-gray-500 mt-1">Please enter a valid email address</p>
            </div>

            <!-- email -->
            <div class="flex flex-col space-y-2 mb-4 text-sm">
                <label for="email" class="capitalize font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm
                    {{ $errors->has('email') ? 'ring-1 ring-red-500' : '' }}"
                    placeholder="Enter your email">
                @error('email')
                    <p class="text-red-500">{{$message}}</p>
                @enderror
            </div>

            <!-- send email button -->
            <button type="submit"
                class="mt-2 px-4 py-3 bg-teal-600 w-full text-white font-semibold rounded-lg hover:bg-teal-700 transition-colors shadow-md cursor-pointer">
                Send email
            </button>
        </form>
    </div>
</body>

</html>
