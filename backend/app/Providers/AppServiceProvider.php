<?php

namespace App\Providers;

use App\Events\UsersAssignedToTicket;
use Illuminate\Support\Facades\Event;
use App\Events\UsersAssignedToProject;
use Illuminate\Support\ServiceProvider;
use App\Listeners\SendTicketAssignmentEmail;
use App\Listeners\SendProjectAssignmentEmail;
use Illuminate\Auth\Notifications\ResetPassword;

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
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return config('app.frontend_url') . "/password-reset/$token?email={$notifiable->getEmailForPasswordReset()}";
        });

        Event::listen(
            [UsersAssignedToProject::class => SendProjectAssignmentEmail::class],
            [UsersAssignedToTicket::class => SendTicketAssignmentEmail::class],
        );
    }
}
