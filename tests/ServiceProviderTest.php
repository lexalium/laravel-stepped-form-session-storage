<?php

declare(strict_types=1);

namespace Lexal\LaravelSteppedFormSessionStorage\Tests;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use Lexal\LaravelSteppedFormSessionStorage\ServiceProvider;
use Lexal\LaravelSteppedFormSessionStorage\SessionSessionKeyStorage;
use Lexal\LaravelSteppedFormSessionStorage\SessionStorage;
use LogicException;
use PHPUnit\Framework\TestCase;

final class ServiceProviderTest extends TestCase
{
    public function testSessionStoreNotRegistered(): void
    {
        $this->expectExceptionObject(
            new LogicException('Required service "session.store" is not register in the container.'),
        );

        $serviceProvider = new ServiceProvider(new TestApplication());

        $serviceProvider->register();
    }

    public function testRegisterStorage(): void
    {
        $app = self::createAndRegisterServiceProviderWithSessionStore();

        $storage1 = $app->make(SessionStorage::class, ['namespace' => 'store1']);
        $storage2 = $app->make(SessionStorage::class, ['namespace' => 'store2']);

        $storage1->put('key1', 'session1', 'value1');
        $storage1->put('key2', 'session1', 'value2');

        $storage1->put('key1', 'session2', 'value3');


        $storage2->put('key1', 'session1', 'value4');
        $storage2->put('key2', 'session1', 'value5');

        $storage2->put('key1', 'session2', 'value6');

        self::assertEquals('value1', $storage1->get('key1', 'session1'));
        self::assertEquals('value2', $storage1->get('key2', 'session1'));
        self::assertEquals('value3', $storage1->get('key1', 'session2'));

        self::assertEquals('default', $storage1->get('key15', 'session1', 'default'));

        $storage1->clear('session1');

        self::assertNull($storage1->get('key1', 'session1'));
        self::assertNull($storage1->get('key2', 'session1'));
        self::assertEquals('value3', $storage1->get('key1', 'session2'));

        $storage1->clear('session2');

        self::assertNull($storage1->get('key1', 'session2'));

        self::assertEquals('value4', $storage2->get('key1', 'session1'));
        self::assertEquals('value5', $storage2->get('key2', 'session1'));
        self::assertEquals('value6', $storage2->get('key1', 'session2'));
    }

    public function testRegisterSessionKeyStorage(): void
    {
        $app = self::createAndRegisterServiceProviderWithSessionStore();

        $storage1 = $app->make(SessionSessionKeyStorage::class, ['namespace' => 'store1']);
        $storage2 = $app->make(SessionSessionKeyStorage::class, ['namespace' => 'store2']);

        $storage1->put('key1', 'session1');
        $storage2->put('key1', 'session2');

        self::assertEquals('session1', $storage1->get('key1'));
        self::assertEquals('session2', $storage2->get('key1'));
    }

    private static function createAndRegisterServiceProviderWithSessionStore(): Application
    {
        $app = new TestApplication();

        $app->singleton('session.store', function () {
            return new Store(
                name: 'test',
                handler: new ArraySessionHandler(minutes: 5),
            );
        });

        $serviceProvider = new ServiceProvider($app);

        $serviceProvider->register();

        return $app;
    }
}
