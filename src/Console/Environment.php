<?php

declare(strict_types=1);

namespace hkyss\Fixtures\Console;

final class Environment
{
    private const DEVELOPMENT = ['local', 'development', 'dev', 'testing', 'test'];

    public function __construct(
        public readonly string $name,
        public readonly bool $debug,
    ) {
    }

    public static function detect(mixed $configured, mixed $debug): self
    {
        $given = getenv('APP_ENV');
        $name = is_string($given) && $given !== '' ? $given : (is_string($configured) ? $configured : 'production');

        return new self($name, filter_var($debug, FILTER_VALIDATE_BOOLEAN));
    }

    public function looksLikeDevelopment(): bool
    {
        return $this->debug || in_array(strtolower($this->name), self::DEVELOPMENT, true);
    }

    public function describe(): string
    {
        return sprintf('app.env is "%s", app.debug is %s', $this->name, $this->debug ? 'on' : 'off');
    }
}
