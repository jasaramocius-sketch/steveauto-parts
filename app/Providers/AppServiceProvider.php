<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\Transport\MicrosoftGraphTransport;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Bootstrap any application services.
   *
   * @return void
   */
  public function boot()
  {
      Schema::defaultStringLength(191);
      Paginator::defaultView('pagination.custom');
      Paginator::defaultSimpleView('pagination.custom-simple');

      // Microsoft Graph mail transport. Selected when admin SMTP Settings "Type"
      // is "Microsoft" (MAIL_DRIVER=microsoft). Sends via the Azure app
      // registration using the OAuth2 client-credentials flow.
      Mail::extend('microsoft', function (array $config = []) {
          return new MicrosoftGraphTransport(
              config('mail.tenant_id'),
              config('mail.client_id'),
              config('mail.client_secret'),
              config('mail.from.address')
          );
      });

      // NOTE: A DB::listen() block that logged EVERY query to storage/logs/sql.log
      // was removed — it was debug instrumentation left enabled in production and
      // had grown the log to 584 MB, making every request (esp. the dashboard) slow.
      // If you need query logging temporarily during local debugging, re-enable it
      // ONLY behind: if (config('app.debug')) { DB::listen(...); }
  }

  /**
   * Register any application services.
   *
   * @return void
   */
  public function register()
  {
    //
  }
}
