<?php

declare(strict_types=1);

namespace Lexal\LaravelSteppedFormSessionStorage;

use Illuminate\Contracts\Session\Session;
use Lexal\SteppedForm\Form\Storage\StorageInterface;

use function sprintf;

final readonly class SessionStorage implements StorageInterface
{
    public function __construct(private Session $session, private string $namespace)
    {
    }

    public function get(string $key, string $session, mixed $default = null): mixed
    {
        return $this->session->get($this->getStorageKey($key, $session), $default);
    }

    public function put(string $key, string $session, mixed $data): void
    {
        $this->session->put($this->getStorageKey($key, $session), $data);
    }

    public function clear(string $session): void
    {
        $this->session->forget(sprintf('%s.%s', $this->namespace, $session));
    }

    private function getStorageKey(string $key, string $session): string
    {
        return sprintf("%s.%s.%s", $this->namespace, $session, $key);
    }
}
