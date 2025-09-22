<?php

namespace App\Middleware;

use App\Middleware\Middleware;
use App\Model\User;

class AdminMiddleware extends Middleware
{
    final public function run(): void
    {
        $this->checkAdmin();
    }

    private function checkAdmin(): void
    {
        $userId = (int)($_SESSION['user_id'] ?? -1);
        if ($userId === -1) {
            $this->redirect('/login');
        }
        try {
            $user = new User($userId);
            if (!$user->isAdmin()) {
                $this->redirect('/login');
            }
        } catch (\RuntimeException $e) {            // If the user is not found
            $this->redirect('/login');
        }
    }
}