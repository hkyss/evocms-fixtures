<?php

declare(strict_types=1);

namespace hkyss\Fixtures\Panel;

final class ManagerGate
{
    private const PERMISSION = 'settings';

    public static function allows(object $evolution): bool
    {
        return (bool) $evolution->isLoggedIn('mgr') && (bool) $evolution->hasPermission(self::PERMISSION, 'mgr');
    }
}
