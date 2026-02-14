<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        Fortify::loginView(function () {
            return view('login');
        });

        Fortify::registerView(function () {
            return view('register');
        });

        // メール認証通知画面
        Fortify::verifyEmailView(function () {
            return view('mail');
        });

        // 認証処理（管理者と一般ユーザー両方に対応）
        Fortify::authenticateUsing(function (Request $request) {
            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required'],
            ], [
                'email.required' => 'メールアドレスを入力してください。',
                'email.email' => '正しいメールアドレスの形式で入力してください。',
                'password.required' => 'パスワードを入力してください。',
            ]);

            $user = User::where('email', $credentials['email'])->first();

            // ユーザーが存在しない場合
            if (!$user) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'email' => ['ログイン情報が登録されていません。'],
                ]);
            }

            // パスワードが正しい場合
            if (Hash::check($credentials['password'], $user->password)) {
                // 管理者ログインかどうかをチェック
                if ($request->is('admin/login') || $request->routeIs('admin.login')) {
                    // 管理者かどうかを確認
                    if ($user->role === 'admin') {
                        Auth::login($user, $request->boolean('remember'));
                        return $user;
                    } else {
                        // 管理者権限がない場合
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'email' => ['管理者権限がありません。'],
                        ]);
                    }
                } else {
                    // 一般ユーザーのログイン
                    if ($user->role === 'user') {
                        Auth::login($user, $request->boolean('remember'));
                        return $user;
                    } else {
                        // 一般ユーザー権限がない場合
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'email' => ['このアカウントではログインできません。'],
                        ]);
                    }
                }
            }

            // パスワードが間違っている場合
            throw \Illuminate\Validation\ValidationException::withMessages([
                'password' => ['パスワードが正しくありません。'],
            ]);
        });

        // 管理者ログイン後のリダイレクトをカスタマイズ
        $this->app->singleton(\Laravel\Fortify\Contracts\LoginResponse::class, function ($app) {
            return new class implements \Laravel\Fortify\Contracts\LoginResponse {
                public function toResponse($request)
                {
                    $user = $request->user();
                    
                    // 管理者ログインからの場合、admin-listにリダイレクト
                    if ($user && $user->role === 'admin' && ($request->is('admin/login') || $request->routeIs('admin.login'))) {
                        return redirect()->route('admin-list');
                    }
                    
                    // 一般ユーザーでメール認証が完了していない場合、メール認証画面にリダイレクト
                    if ($user && $user->role === 'user' && !$user->hasVerifiedEmail()) {
                        return redirect()->route('verification.notice');
                    }
                    
                    // 通常のログインの場合はデフォルトのリダイレクト
                    return redirect()->intended('/attendance');
                }
            };
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        // メール認証完了後のリダイレクト先をカスタマイズ
        $this->app->singleton(\Laravel\Fortify\Contracts\VerifyEmailResponse::class, function ($app) {
            return new class implements \Laravel\Fortify\Contracts\VerifyEmailResponse {
                public function toResponse($request)
                {
                    return redirect()->route('attendance.index');
                }
            };
        });

        // メール再送信後のリダイレクト先をカスタマイズ
        $this->app->singleton(\Laravel\Fortify\Contracts\EmailVerificationNotificationSentResponse::class, function ($app) {
            return new class implements \Laravel\Fortify\Contracts\EmailVerificationNotificationSentResponse {
                public function toResponse($request)
                {
                    return back()->with('status', '認証メールを再送しました。メールをご確認ください。');
                }
            };
        });

        // 新規登録後のリダイレクト先をカスタマイズ
        $this->app->singleton(\Laravel\Fortify\Contracts\RegisterResponse::class, function ($app) {
            return new class implements \Laravel\Fortify\Contracts\RegisterResponse {
                public function toResponse($request)
                {
                    $user = $request->user();
                    // 一般ユーザーの場合、メール認証画面にリダイレクト
                    if ($user && $user->role === 'user') {
                        return redirect()->route('verification.notice');
                    }
                    return redirect()->intended('/attendance');
                }
            };
        });
    }
}
