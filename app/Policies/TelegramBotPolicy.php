<?php

namespace App\Policies;

use App\Models\TelegramBot;
use App\Models\User;

class TelegramBotPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('manage_bots');
    }

    public function view(User $user, TelegramBot $bot): bool
    {
        return $user->isSuperAdmin() || $user->company_id === $bot->company_id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('manage_bots');
    }

    public function update(User $user, TelegramBot $bot): bool
    {
        return $user->isSuperAdmin() || $user->company_id === $bot->company_id;
    }

    public function delete(User $user, TelegramBot $bot): bool
    {
        return $user->isSuperAdmin() || $user->company_id === $bot->company_id;
    }
}
