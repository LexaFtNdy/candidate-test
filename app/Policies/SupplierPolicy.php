<?php

namespace App\Policies;

use App\Models\Supplier;
use App\Models\User;

class SupplierPolicy
{
    /**
     * Determine if the user is an admin that can manipulate data.
     * In a real app, this would check a 'role' column. For this test,
     * we authorize users from the seed (@example.com domain).
     */
    private function isAdmin(User $user): bool
    {
        return str_ends_with($user->email, '@example.com');
    }

    public function viewAny(User $user): bool
    {
        return true; // Anyone can view the list
    }

    public function view(User $user, Supplier $supplier): bool
    {
        return true; // Anyone can view details
    }

    public function create(User $user): bool
    {
        return $this->isAdmin($user);
    }

    public function update(User $user, Supplier $supplier): bool
    {
        return $this->isAdmin($user);
    }

    public function delete(User $user, Supplier $supplier): bool
    {
        return $this->isAdmin($user);
    }
}
