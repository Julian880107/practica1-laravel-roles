<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Ver cualquier post.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Ver un post específico.
     */
    public function view(User $user, Post $post): bool
    {
        return true;
    }

    /**
     * Crear posts.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('editor');
    }

    /**
     * Actualizar post.
     */
    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->user_id
            || $user->hasRole('admin');
    }

    /**
     * Eliminar post.
     */
    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id
            || $user->hasRole('admin');
    }

    /**
     * Restaurar post.
     */
    public function restore(User $user, Post $post): bool
    {
        return false;
    }

    /**
     * Eliminar permanentemente.
     */
    public function forceDelete(User $user, Post $post): bool
    {
        return false;
    }
}