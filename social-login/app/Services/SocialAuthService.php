<?php

namespace App\Services;

use App\Models\User;
use Laravel\Socialite\Contracts\User as SocialUser;

class SocialAuthService
{
    /**
     * Tìm hoặc tạo user từ thông tin OAuth provider.
     * Nếu email đã tồn tại → cập nhật provider info và đăng nhập.
     * Nếu chưa tồn tại → tạo mới.
     */
    public function findOrCreateUser(SocialUser $socialUser, string $provider): User
    {
        // Tìm theo provider_id trước
        $user = User::where('provider', $provider)
                    ->where('provider_id', $socialUser->getId())
                    ->first();

        if ($user) {
            // Cập nhật avatar mới nhất
            $user->update(['avatar' => $socialUser->getAvatar()]);
            return $user;
        }

        // Tìm theo email (tài khoản đã tồn tại nhưng chưa liên kết)
        if ($socialUser->getEmail()) {
            $user = User::where('email', $socialUser->getEmail())->first();
            if ($user) {
                $user->update([
                    'provider'    => $provider,
                    'provider_id' => $socialUser->getId(),
                    'avatar'      => $socialUser->getAvatar(),
                ]);
                return $user;
            }
        }

        // Tạo user mới
        return User::create([
            'name'        => $socialUser->getName() ?? $socialUser->getNickname() ?? 'User',
            'email'       => $socialUser->getEmail(),
            'avatar'      => $socialUser->getAvatar(),
            'provider'    => $provider,
            'provider_id' => $socialUser->getId(),
            'password'    => null,
        ]);
    }
}
