<?php

namespace App\Http\Requests\Auth;

use App\Models\Pembina;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;


use App\Models\User;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules()
    {
        return [
            'email' => 'required|email',
            'password' => 'required',
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate()
{
    $credentials = $this->only('email', 'password');
    
    // Cari user di tabel Pembina
    $pembina = Pembina::where('email', $credentials['email'])->first();
    if ($pembina && Hash::check($credentials['password'], $pembina->password)) {
        if ($pembina->role == 1) {
            Auth::guard('admin')->login($pembina, $this->boolean('remember'));
            return redirect()->route('admin.dashboard');
        } elseif ($pembina->role == 2) {
            Auth::guard('pembina')->login($pembina, $this->boolean('remember'));
            return redirect()->route('pembina.dashboard');
        }
    }

    // Jika tidak ditemukan di tabel Pembina, cari di tabel Anggota
    $anggota = User::where('email', $credentials['email'])->first();
    if ($anggota && Hash::check($credentials['password'], $anggota->password)) {
        Auth::guard('web')->login($anggota, $this->boolean('remember'));
        return redirect()->route('anggota.dashboard');
    }

    // Jika tidak ada user yang ditemukan

    toastr()->addSuccess('Selamat Akun Berhasil Masuk!!!');
    throw ValidationException::withMessages([
        'email' => __('auth.failed'),
    ]);
}

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
