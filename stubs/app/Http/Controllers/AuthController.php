<?php

namespace App\Http\Controllers;

use App\Classes\ResponseMaker;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\CheckRecoveryCodeRequest;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\RecoverPasswordRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\VerifyEmailRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        public AuthService $auth
    )
    {}

    protected function success(): ResponseMaker
    {
        return ResponseMaker::success();
    }

    protected function error(): ResponseMaker
    {
        return ResponseMaker::error();
    }

    /**
     * User registration
     * 
     * @param App\Http\Requests\RegisterRequest $request
     * @return JSON Response
     * */
    public function register(RegisterRequest $request)
    {
        if($user = $this->auth->register($request->safe())){
            return $this->success()
                ->code(201)
                ->message('User is created!')
                ->data(['user' => new UserResource($user)])
                ->get();
        }
        return $this->error()->message("User is'nt created")->get();
    }

    /**
     * User login
     * 
     * @param App\Http\Requests\LoginRequest $request
     * @return JSON Response
     * */
    public function login(LoginRequest $request)
    {
        if($auth = $this->auth->login($request->safe())){
            return $this->success()
                ->message('User is logged on!')
                ->data([
                    'user' => new UserResource($auth['user']),
                    'token' => $auth['token'],
                ])
                ->get();
        }
        return $this->error()->message("Login incorrect!")->get();
    }

    /**
     * Authenticated user
     * 
     * @param Illuminate\Http\Request $request
     * @return JSON Response
     * */
    public function me(Request $request)
    {
        if($user = $this->auth->me($request)){
            return $this->success()
                ->message('Authenticated user!')
                ->data(['user' => new UserResource($user)])
                ->get();
        }

        return $this->error()
            ->message('Unauthorized')
            ->code(401)
            ->get();
    }

    /**
     * User email verification
     * 
     * @param App\Http\Requests\VerifyEmailRequest $request
     * @return JSON Response
     * */
    public function verifyEmail(VerifyEmailRequest $request)
    {
        if($user = $this->auth->verifyEmail($request->safe())){
            return $this->success()
                ->message('Email is verified!')
                ->data(['user' => new UserResource($user)])
                ->get();
        }

        return $this->error()->message("Email verification failed!")->get();
    }

    /**
     * User password recovery
     * 
     * @param App\Http\Requests\ForgotPasswordRequest $request
     * @return JSON Response
     * */
    public function recoverPassword(RecoverPasswordRequest $request)
    {
        $this->auth->recoverPassword($request->safe());

        return $this->success()
            ->message('If the account exists, a recovery code will be sent.')
            ->get();
    }

    /**
     * User password recovery code check
     * 
     * @param App\Http\Requests\CheckRecoveryCodeRequest $request
     * @return JSON Response
     * */
    public function checkRecoveryCode(CheckRecoveryCodeRequest $request)
    {
        if($this->auth->checkRecoveryCode($request->safe())){
            return $this->success()
                ->message('Password recovery code is valid!')
                ->get();
        }

        return $this->error()->message("Password recovery code is invalid!")->get();
    }

    /**
     * User password reset
     * 
     * @param App\Http\Requests\ResetPasswordRequest $request
     * @return JSON Response
     * */
    public function resetPassword(ResetPasswordRequest $request)
    {
        if($this->auth->resetPassword($request->safe())){
            return $this->success()
                ->message('Password is updated!')
                ->get();
        }

        return $this->error()->message("Password reset failed!")->get();
    }

    /**
     * Authenticated user password change
     * 
     * @param App\Http\Requests\ChangePasswordRequest $request
     * @return JSON Response
     * */
    public function changePassword(ChangePasswordRequest $request)
    {
        if($this->auth->changePassword($request)){
            return $this->success()
                ->message('Password is updated!')
                ->get();
        }

        return $this->error()->message("Password change failed!")->get();
    }
}
