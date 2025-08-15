<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use App\Models\User;
use App\Models\Pembina;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);
        
        $user = User::where('email', $request->email)->first();
        $pembina = Pembina::where('email', $request->email)->first();

        if ($user) {
            $status = Password::broker('users')->sendResetLink(
                $request->only('email')
            );
        } elseif ($pembina && in_array($pembina->role, [1, 2])) {
            $status = Password::broker('pembinas')->sendResetLink(
                $request->only('email')
            );
        } else {
            return back()->withErrors(['email' => 'Email tidak ditemukan atau tidak memiliki izin untuk mereset password.']);
        }

        return $status == Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withInput($request->only('email'))
                    ->withErrors(['email' => __($status)]);
    }
}
