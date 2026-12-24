<?php

declare(strict_types=1);

namespace LycheeVerify;

use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Support\ServiceProvider;
use LycheeVerify\Console\Commands\CheckKeyCommand;

class VerifyServiceProvider extends ServiceProvider
{
	public const CONFIG = __DIR__ . '/../config/verify.php';

	/**
	 * Register the service provider.
	 *
	 * @throws BindingResolutionException
	 */
	public function register(): void
	{
		$this->mergeConfigFrom(self::CONFIG, 'verify');

		$this->app->bind('verify', function (): Verify {
			return new Verify(); // Replace with your actual instantiation logic.
		});
	}

	public function boot(): void
	{
		if ($this->app->runningInConsole()) {
			$this->commands([
				CheckKeyCommand::class,
			]);
		}
	}
}
