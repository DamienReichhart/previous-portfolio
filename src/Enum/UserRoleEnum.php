<?php

namespace App\Enum;

enum UserRoleEnum: string
{
    case ROLE_VISITOR = 'ROLE_VISITOR';
    case ROLE_MODERATOR = 'ROLE_MODERATOR';
    case ROLE_EDITOR = 'ROLE_EDITOR';
    case ROLE_ADMIN = 'ROLE_ADMIN';
}