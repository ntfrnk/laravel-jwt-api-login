<?php

namespace App\Services;

use App\Classes\ErrorCustomizer;
use App\Classes\JWTAuth;
use App\Classes\MailSender;
use App\Models\ApiUser as User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public User $user,
        public ErrorCustomizer $log,
        public JWTAuth $jwt
    )
    {}

    /**
     * User registration
     * 
     * @param App\Http\Requests\RegisterRequest $request
     * @return App\Models\User|bool
     * */
    public function register($request) : User|bool
    {
        try {
            return DB::transaction(function () use ($request) {
                $code = (string) random_int(100000, 999999);
                $user = User::create($request->only('name', 'email', 'password'));
                $user->profile()->create($request->only('name', 'lastname'));
                $user->verificationTokens()->create(['code' => $code]);

                (new MailSender)
                    ->to($request->email)
                    ->subject('Verificar correo electrónico')
                    ->template('api-auth.mail.verify-email')
                    ->with([
                        'code' => $code,
                        'name' => $request->name,
                    ])
                    ->send();

                return $user->load('profile');
            });
        } 

        catch(\Throwable $e) {
            $this->log->error($e);
            return false;
        }
    }

    /**
     * User login
     * 
     * @param App\Http\Requests\LoginRequest $request
     * @return array|bool
     * */
    public function login($request) : array|bool
    {
        try {
            $credentials = $request->only('email', 'password');

            $user = $this->user->with('profile')->whereEmail($credentials['email'])->first();

            if (! $user || ! Hash::check($credentials['password'], $user->password)) {
                return false;
            }

            $this->saveSession($user);

            $token = $this->jwt->encode([
                'sub' => $user->id,
                'iat' => time(),
                'exp' => now()->addDays(30)->timestamp
            ]);

            return [
                'user' => $user,
                'token' => $token,
            ];
        } 

        catch(\Throwable $e) {
            $this->log->error($e);
            return false;
        }
    }

    /**
     * Authenticated user
     * 
     * @param Illuminate\Http\Request $request
     * @return App\Models\User|bool
     * */
    public function me($request) : User|bool
    {
        try {
            $userId = $request->attributes->get('auth_user_id');

            if(!$userId){
                return false;
            }

            return $this->user->with('profile')->find($userId) ?? false;
        }

        catch(\Throwable $e) {
            $this->log->error($e);
            return false;
        }
    }

    /**
     * User email verification
     * 
     * @param App\Http\Requests\VerifyEmailRequest $request
     * @return App\Models\User|bool
     * */
    public function verifyEmail($request) : User|bool
    {
        try {
            return DB::transaction(function () use ($request) {
                $user = $this->user->whereEmail($request->email)->lockForUpdate()->first();
                $token = $user?->verificationTokens()
                    ->where('created_at', '>=', now()->subMinutes(15))
                    ->latest('id')
                    ->first();

                if (! $token || ! hash_equals($token->code, $request->code)) {
                    return false;
                }

                $user->forceFill(['email_verified_at' => now()])->save();
                $user->verificationTokens()->delete();

                return $user->load('profile');
            });
        }

        catch(\Throwable $e) {
            $this->log->error($e);
            return false;
        }
    }

    /**
     * User password recovery
     * 
     * @param App\Http\Requests\RecoverPasswordRequest $request
     * @return bool
     * */
    public function recoverPassword($request) : bool
    {
        try {
            $user = $this->user->whereEmail($request->email)->first();

            if(is_null($user)) {
                return false;
            }

            $code = (string) random_int(100000, 999999);

            $user->recoveryCodes()->create(['code' => $code]);

            (new MailSender)
                ->to($request->email)
                ->subject('Código de recuperación')
                ->template('api-auth.mail.recover-password')
                ->with([
                    'code' => $code,
                    'name' => $user->profile?->name ?? $user->name
                ])
                ->send();

            return true;
        }

        catch(\Throwable $e) {
            $this->log->error($e);
            return false;
        }
    }

    /**
     * User password recovery code check
     * 
     * @param App\Http\Requests\CheckRecoveryCodeRequest $request
     * @return bool
     * */
    public function checkRecoveryCode($request) : bool
    {
        try {
            $user = $this->user->whereEmail($request->email)->first();

            return $user && $this->matchesRecoveryCode($user, $request->code);
        }

        catch(\Throwable $e) {
            $this->log->error($e);
            return false;
        }
    }

    /**
     * User password reset
     * 
     * @param App\Http\Requests\ResetPasswordRequest $request
     * @return bool
     * */
    public function resetPassword($request) : bool
    {
        try {
            return DB::transaction(function () use ($request) {
                $user = $this->user->whereEmail($request->email)->lockForUpdate()->first();

                if (! $user || ! $this->matchesRecoveryCode($user, $request->code)) {
                    return false;
                }

                $user->forceFill(['password' => $request->password])->save();
                $user->recoveryCodes()->delete();

                return true;
            });
        }

        catch(\Throwable $e) {
            $this->log->error($e);
            return false;
        }
    }

    /**
     * Authenticated user password change
     * 
     * @param App\Http\Requests\ChangePasswordRequest $request
     * @return bool
     * */
    public function changePassword($request) : bool
    {
        try {
            $userId = $request->attributes->get('auth_user_id');
            $user = $userId ? $this->user->find($userId) : null;

            if(is_null($user)){
                return false;
            }

            if(!Hash::check($request->current_password, $user->password)){
                return false;
            }

            $user->forceFill([
                'password' => $request->password,
            ])->save();

            return true;
        }

        catch(\Throwable $e) {
            $this->log->error($e);
            return false;
        }
    }

    /**
     * User session save
     * 
     * @param App\Models\User $user
     * @return null
     * */
    public function saveSession(User $user) : void
    {
        $user->sessions()->create(['last_login' => now()->format('Y-m-d H:i:s')]);
    }

    private function matchesRecoveryCode(User $user, string $code): bool
    {
        $recoveryCode = $user->recoveryCodes()
            ->where('created_at', '>=', now()->subMinutes(15))
            ->latest('id')
            ->first();

        return $recoveryCode && hash_equals($recoveryCode->code, $code);
    }
}
