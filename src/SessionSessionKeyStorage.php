<?php

declare(strict_types=1);

namespace Lexal\LaravelSteppedFormSessionStorage;

use Illuminate\Contracts\Session\Session;
use Lexal\SteppedForm\Form\Storage\SessionKeyStorageInterface;

use function sprintf;

final readonly class SessionSessionKeyStorage implements SessionKeyStorageInterface
{
    public function __construct(private Session $session, private string $namespace)
    {
    }

    public function get(string $key): ?string
    {
        return $this->session->get($this->getStorageKey($key));
    }

    public function put(string $key, string $session): void
    {
        $this->session->put($this->getStorageKey($key), $session);
    }

    private function getStorageKey(string $key): string
    {
        return sprintf("%s.%s", $this->namespace, $key);
    }
}
