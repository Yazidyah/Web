<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;

use function Livewire\Volt\form;
use function Livewire\Volt\layout;

layout('layouts.guest');

form(LoginForm::class);

$login = function () {
    $this->validate();

    $this->form->authenticate();

    Session::regenerate();

    $userRole=Auth::user()->role;

    switch($userRole){
        case 1:
            $this->redirectIntended(default: route('admin', absolute: false,), navigate: true);
            break;
        case 2:
            $this->redirectIntended(default: route('pembina', absolute: false,), navigate: true);
            break;
        case 3:
            $this->redirectIntended(default: route('dashboard', absolute: false,), navigate: true);
            break;
        default:
        return redirect('/');
    }



    $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
};

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../public/css/style.css" rel="stylesheet">
    @vite('resources/css/app.css')
    <title>Login</title>
</head>

<body>
    <div class="md:flex bg-dasar2 justify-between items-center lg:h-[880px] h-[650px] mx-auto">
        <a href="tes2.html" class=" flex flex-col items-center gap-1 md:w-1/2 justify-center px-6 py-12">
            <div class=" flex items-center gap-2 justify-center px-6 py-5">
                <img class="w-[150px] " src="/logo/AMBALAN PUTRA.png" alt="">
                <img class="w-[135px] " src="/logo/AMBALAN PUTRI.png" alt="">
            </div>
            <div class="flex flex-col items-center text-center justify-center ">
                <h1 class=" text-2xl font-bold text-white font-poppins py-1">KHALANSA</h1>
                <h1 class=" text-xl font-bold text-white font-poppins py-1">MAN 1 KOTA BOGOR</h1>
            </div>
        </a>
        
        

        <div class=" bg-white w-full md:w-1/2 h-full flex flex-col justify-center items-center sm:rounded-t-2xl md:rounded-l-2xl rounded-tr-none">
            <h1 class="text-3xl font-bold text-center py-16 flex items-center">MASUK</h1>
            <x-auth-session-status class="mb-4" :status="session('status')" />
            <form wire:submit="login">
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input wire:model="form.email" id="email" class="block mt-1 w-full" type="email" name="email" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
            </div>
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />

                <x-text-input wire:model="form.password" id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
            </div>

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>

            <div class="block mt-4">
            <label for="remember" class="inline-flex items-center">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
            </div>
            <div class="text-center">
                <h2>Belum Punya Akun? <span class="text-blue-600"><a class="hover:text-dasar2" href="daftar.html">Buat Akun</a></span></h2>
            </div>
            
            <div class="text-center">
                <h2><span class="text-blue-600">
                    <span>
                    @if (Route::has('password.request'))
                        <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}" wire:navigate>
                    {{ __('Lupa Password?') }}
                </a>
            @endif
        </span></h2>
            </div>
    </form>
</div>
</body>
</html>