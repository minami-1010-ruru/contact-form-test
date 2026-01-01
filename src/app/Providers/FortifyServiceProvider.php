<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // PG08: 会員登録画面の紐付け
        Fortify::registerView(function () {
            return view('register');
        });

        // PG09: ログイン画面の紐付け
        Fortify::loginView(function () {
            return view('login');
        });

        // 登録処理のロジックを指定
        Fortify::createUsersUsing(CreateNewUser::class);
    }
}