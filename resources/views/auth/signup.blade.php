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

<body class="h-full font-sans flex justify-center items-center">

    <!-- overlay -->
    <div class="absolute inset-0 bg-black/40 z-0"></div>

    <div class="relative z-10 rounded-2xl bg-white/90 backdrop-blur-md shadow-2xl p-8 w-full max-w-md">
        <!-- sign up form -->
        <form action="{{route('auth.register')}}" class="px-4 md:px-7" method="POST">
            @csrf
            <!-- header -->
            <div class="text-center mb-8">
                <h1 class="capitalize font-bold text-2xl text-gray-800">Welcome!</h1>
                <p class="text-sm text-gray-500 mt-1">Create your account! Please enter your details</p>
            </div>

            <div class="flex flex-row gap-2">
                <!-- first name -->
                <div class="flex flex-col space-y-2 mb-4 text-sm">
                    <label for="firstname" class="capitalize font-medium text-gray-700">first name</label>
                    <input type="text" id="firstname" name="firstname" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm
                        {{ $errors->has('firstname') ? 'ring-1 ring-red-500' : '' }}"
                        placeholder="Enter your firstname">
                    @error('firstname')
                        <p class="text-red-500">{{$message}}</p>
                    @enderror
                </div>

                <!-- last name -->
                <div class="flex flex-col space-y-2 mb-4 text-sm">
                    <label for="lastname" class="capitalize font-medium text-gray-700">last name</label>
                    <input type="text" id="lastname" name="lastname" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm
                        {{ $errors->has('lastname') ? 'ring-1 ring-red-500' : '' }}"
                        placeholder="Enter your lastname">
                    @error('lastname')
                        <p class="text-red-500">{{$message}}</p>
                    @enderror
                </div>
            </div>

            <!-- email -->
            <div class="flex flex-col space-y-2 mb-4 text-sm">
                <label for="email" class="capitalize font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm
                     {{ $errors->has('email') ? 'ring-1 ring-red-500' : '' }}"
                    placeholder="Enter your email">
                @error('email')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- password -->
            <div class="flex flex-col space-y-2 mb-4 text-sm relative">
                <label for="password" class="capitalize font-medium text-gray-700">Password</label>
                <div class="relative">
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm pr-10
                        {{ $errors->has('password') ? 'ring-1 ring-red-500' : '' }}"
                        placeholder="Enter your password">
                    <button type="button" id="togglePassword"
                        class="absolute inset-y-0 right-3 flex items-center text-gray-500 hover:text-teal-600 cursor-pointer">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
                @error('password')
                    <p class="text-red-500">{{$message}}</p>
                @enderror
            </div>

            <!-- confirm password -->
            <div class="flex flex-col space-y-2 mb-4 text-sm relative">
                <label for="password_confirmation" class="capitalize font-medium text-gray-700">confirm password</label>
                <div class="relative">
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm pr-10
                        {{ $errors->has('password_confirmation') ? 'ring-1 ring-red-500' : '' }}"
                        placeholder="Confirm your password">
                    <button type="button" id="togglePassword"
                        class="absolute inset-y-0 right-3 flex items-center text-gray-500 hover:text-teal-600 cursor-pointer">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
                @error('password_confirmation')
                     <p class="text-red-500">{{$message}}</p>
                @enderror
            </div>


            <!-- login button -->
            <button type="submit"
                class="mt-2 px-4 py-3 bg-teal-600 w-full text-white font-semibold rounded-lg hover:bg-teal-700 transition-colors shadow-md cursor-pointer">
                Sign up
            </button>

            <!-- signup link -->
            <div class="mt-6 flex justify-center items-center space-x-1 text-sm">
                <p class="text-gray-700">Already have an account?</p>
                <a href="{{ route('auth.signin') }}"
                    class="font-medium text-teal-600 capitalize hover:text-teal-700">Sign in</a>
            </div>
        </form>
    </div>

    <!-- password toggle script -->
    <script>
        const togglePassword = document.querySelector("#togglePassword");
        const password = document.querySelector("#password");

        togglePassword.addEventListener("click", () => {
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);
            togglePassword.innerHTML = type === "password" ? '<i class="fa fa-eye"></i>' :
                '<i class="fa fa-eye-slash"></i>';
        });
    </script>
</body>

</html>
