<?php

namespace MyCompany\ZohoSync;

use Illuminate\Support\ServiceProvider;

class ZohoSyncServiceProvider extends ServiceProvider
{
	public function boot()
	{
		// Load route file
		$this->loadRoutesFrom(__DIR__ . '/routes/web.php');
		$this->loadRoutesFrom(__DIR__ . '/routes/api.php');
		$this->loadViewsFrom(__DIR__ . '/../resources/views', 'zoho-sync');
		$router = $this->app['router'];
		$router->aliasMiddleware('auth.synczoho', \MyCompany\ZohoSync\Http\Middleware\AuthSync::class);
		$this->loadMigrationsFrom(__DIR__.'/../database/migrations');
	}
	protected function loadHelpers()
	{
		foreach (glob(__DIR__ . '/Helpers/*.php') as $filename) {
			require_once $filename;
		}
	}

	public function register()
	{
		$this->mergeConfigFrom(__DIR__ . '/../config/zoho-sync.php', 'zoho-sync');
		$this->mergeConfigFrom(__DIR__ . '/../config/zohopeoplesdk.php', 'zohopeoplesdk');
		$this->loadHelpers();
	}
}
