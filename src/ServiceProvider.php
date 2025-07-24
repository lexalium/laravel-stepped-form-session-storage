<?php

declare(strict_types=1);

namespace Lexal\LaravelSteppedFormSessionStorage;

use Illuminate\Contracts\Session\Session;
use Illuminate\Support\ServiceProvider as LaravelServiceProvider;
use LogicException;

final class ServiceProvider extends LaravelServiceProvider
{
    public function register(): void
    {
        if (!$this->app->bound('session.store')) {
            throw new LogicException('Required service "session.store" is not register in the container.');
        }

        $this->addSessionDependency(SessionStorage::class);
        $this->addSessionDependency(SessionSessionKeyStorage::class);
    }

    private function addSessionDependency(string $concrete): void
    {
        $this->app->when($concrete)
            ->needs(Session::class)
            ->give('session.store');
    }
}
