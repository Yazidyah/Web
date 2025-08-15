<x-login>
<div class="md:flex bg-dasar2 justify-between items-center h-screen mx-auto">
        <a href="/" class=" flex flex-col items-center gap-1 md:w-1/2 justify-center px-6 py-12">
            <div class=" flex items-center gap-2 justify-center px-6 py-5">
                <img class="w-[150px] " src="/logo/AMBALAN PUTRA.png" alt="">
                <img class="w-[135px] " src="/logo/AMBALAN PUTRI.png" alt="">
            </div>
            <div class="flex flex-col items-center text-center justify-center ">
                <h1 class=" text-2xl font-bold text-white font-poppins py-1">KHALANSA</h1>
                <h1 class=" text-xl font-bold text-white font-poppins py-1">MAN 1 KOTA BOGOR</h1>
            </div>
        </a>
        <div class=" bg-white w-full md:w-1/2 h-full flex flex-col justify-center items-center sm:rounded-t-2xl md:rounded-l-2xl md:rounded-tr-none">
        <h1 class="text-3xl font-bold text-center py-16 flex items-center">MASUK</h1>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="w-[40dvh]">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="my-4 w-[40dvh]">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>


        <x-primary-button class="mx-auto mb-2">
                    {{ __('Log in') }}
                </x-primary-button>

                
        <div class="flex mb-4 item-center justify-center">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded dark:bg-dasar2 border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 " name="remember">
                        <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
                    </label>
            </div>
            <div class="text-center">
                <h2>Belum Punya Akun? <span class="text-blue-600"><a class="hover:text-dasar2" href="/register">Buat Akun</a></span></h2>
            </div>
            
            <div class="text-center">
                <h2><span class="text-blue-600">
                    <span>
                    @if (Route::has('password.request'))
                    <a class="underline text-sm text-blue-600 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                    {{ __('Lupa Password?') }}</a>
            @endif
        </span></h2>
            </div>
    </form>
    </div>
</x-login>