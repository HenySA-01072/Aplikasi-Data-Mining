<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Admin & BK</title>

    <!-- Tailwind (Laravel Mix) -->
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">

    <!-- Alpine -->
    <script src="//unpkg.com/alpinejs" defer></script>
</head>

<body class="min-h-screen font-sans bg-login-gradient">

<div class="flex min-h-screen" x-data="{ role: 'admin', showPassword: false }">

    <!-- ================= LEFT ================= -->
    <div class="hidden md:flex flex-1 items-center justify-center p-10">
        <div class="backdrop-blur-md animate-slide-in-delay
                    w-full max-w-sm aspect-square
                    bg-white/10 rounded-2xl
                    border border-white/20
                    flex items-center justify-center">

            <!-- ICON -->
           <img src="{{ asset('images/login.png') }}"
             alt="Login Illustration"
             class="w-4/5 h-4/5 object-contain">
        </div>
    </div>

    <!-- ================= RIGHT ================= -->
    <div class="flex flex-1 items-center justify-center md:p-10 p-5">

        <div class="backdrop-blur-md animate-slide-in
                    w-full max-w-md lg:max-w-lg
                    bg-white/10 rounded-2xl
                    border border-white/20
                    shadow-login
                    px-8 md:px-12 py-10
                    transition-transform hover:scale-[1.02]">

            <!-- HEADER -->
            <div class="mb-8">
                <h1 class="text-2xl font-extrabold text-white mb-1">
                    Selamat Datang
                </h1>
                <p class="text-sm text-white/80">
                    Masuk ke akun Anda
                </p>
            </div>

            <!-- FORM -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <input type="hidden" name="role" :value="role">

                <!-- USERNAME -->
                <div class="mb-5">
                    <label class="block mb-2 text-xs text-white uppercase">
                        Username
                    </label>
                    <input type="text" name="username"
                        value="{{ old('username') }}"
                        required
                        class="w-full px-4 py-3
                               bg-white/10 text-white text-sm
                               border border-white/20 rounded-xl
                               placeholder-white/50
                               focus:outline-none focus:border-white/50
                               focus:ring-2 focus:ring-white/20">
                </div>

                <!-- PASSWORD -->
                <div class="mb-5">
                    <label class="block mb-2 text-xs text-white uppercase">
                        Password
                    </label>

                    <div class="relative">
                        <input :type="showPassword ? 'text' : 'password'"
                            name="password"
                            required
                            class="w-full px-4 py-3 pr-10
                                   bg-white/10 text-white text-sm
                                   border border-white/20 rounded-xl
                                   placeholder-white/50
                                   focus:outline-none focus:border-white/50
                                   focus:ring-2 focus:ring-white/20">

                        <!-- TOGGLE SHOW -->
                        <button type="button"
                            @click="showPassword = !showPassword"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-white/70 text-xs">
                            👁
                        </button>
                    </div>
                </div>

                <!-- BUTTON -->
                <button type="submit"
                    class="w-full py-3 mt-2
                           bg-btn-gradient hover:bg-btn-gradient-hover
                           text-white text-sm font-bold uppercase
                           rounded-xl shadow-btn hover:shadow-btn-hover
                           transition-all">

                    Login
                </button>

                <!-- ERROR -->
                @if(session('error'))
                    <div class="mt-4 p-3 text-xs text-center
                                bg-red-500/20 border border-red-400/40
                                rounded-lg text-red-200">
                        {{ session('error') }}
                    </div>
                @endif

            </form>
        </div>
    </div>

</div>

</body>
</html>