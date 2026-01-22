<?php

function role_redirect_url(?string $roleName): string
{
    return match ($roleName) {
        'admin' => '/admin/users',
        'microempresa_P' => '/microempresa/dashboard',
        'vendedor' => '/vendedor/dashboard',
        default => '/login',
    };
}
