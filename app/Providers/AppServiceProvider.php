<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Notifications\ChannelManager;
use App\Notifications\Channels\SmsChannel;

class AppServiceProvider extends ServiceProvider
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
        // ✅ Settings (مشاركة بيانات عامة لكل الصفحات)
        view()->composer('*', function ($view) {
            $view->with('settings', [
                'footer_text'   => '© 2025 منصة يد تعطي ويد تبني',
                'contact_email' => 'support@example.com',
                'contact_phone' => '777123456',
            ]);
        });

        // ✅ تسجيل قناة SMS Notifications
        $this->app->make(ChannelManager::class)->extend('sms', function ($app) {
            return new SmsChannel();
        });
    }
}