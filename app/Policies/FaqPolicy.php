<?php

namespace App\Policies;

use App\Models\Faq;
use App\Models\User;

class FaqPolicy
{
    /**
     * Determine whether the user can view any FAQs.
     */
    public function viewAny(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $user->isSuperAdmin() 
            || $user->hasPermissionTo('faqs.view') 
            || $user->hasPermissionTo('faqs.read');
    }

    /**
     * Determine whether the user can view the FAQ.
     */
    public function view(?User $user, Faq $faq): bool
    {
        return $this->viewAny($user);
    }

    /**
     * Determine whether the user can create FAQs.
     */
    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->hasPermissionTo('faqs.create');
    }

    /**
     * Determine whether the user can update the FAQ.
     */
    public function update(User $user, Faq $faq): bool
    {
        return $user->isSuperAdmin() 
            || $user->hasPermissionTo('faqs.edit') 
            || $user->hasPermissionTo('faqs.update');
    }

    /**
     * Determine whether the user can delete the FAQ.
     */
    public function delete(User $user, Faq $faq): bool
    {
        return $user->isSuperAdmin() || $user->hasPermissionTo('faqs.delete');
    }
}
