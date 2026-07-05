<?php declare(strict_types=1);

namespace App\Enum;

enum RoleUser: string
{
    case ROLE_USER = 'ROLE_USER';

    case ROLE_ADMIN = 'ROLE_ADMIN';

    case ROLE_AUTHOR = 'ROLE_AUTHOR';

    case ROLE_MODERATOR = 'ROLE_MODERATOR';
}
