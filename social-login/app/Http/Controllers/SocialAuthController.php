<?php

namespace App\Http\Controllers;

use App\Services\SocialAuthService;
use Illuminate\Http\RedirectResponse;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class SocialAuthController extends Controller
{
    public function __construct(private SocialAuthService $socialAuthService) {}

    /**
     * Chuyển hướng người dùng đến trang đăng nhập của provider (Google/Facebook).
     */
    public function redirect(string $provider): RedirectResponse
    {
        $this->validateProvider($provider);
        return Socialite::driver($provider)->redirect();
    }

    /**
     * Xử lý callback sau khi người dùng xác thực với provider.
     */
    public function callback(string $provider): RedirectResponse
    {
        $this->validateProvider($provider);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (Throwable $e) {
            // Người dùng từ chối quyền hoặc token lỗi
            return redirect()->route('login')
                ->withErrors(['social' => 'Đăng nhập thất bại hoặc bạn đã từ chối quyền truy cập.']);
        }

        $user = $this->socialAuthService->findOrCreateUser($socialUser, $provider);

        auth()->login($user, remember: true);

        return redirect()->route('dashboard');
    }

    /**
     * Đăng xuất người dùng.
     */
    public function logout(): RedirectResponse
    {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Kiểm tra provider hợp lệ.
     */
    private function validateProvider(string $provider): void
    {
        abort_unless(in_array($provider, ['google', 'facebook']), 404);
    }
}
