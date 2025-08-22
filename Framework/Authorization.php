<?php

namespace Framework;

class Authorization
{
    /**
     * Check if the user is an admin
     *
     * @return bool True if the user is an admin, false otherwise
     */
    public static function isAdmin()
    {
        return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
    }

    /**
     * Check if the user is the owner of a resource
     *
     * @param int $resourceUserId The ID of the user who owns the resource
     * @return bool True if the user is the owner, false otherwise
     */
    public static function isOwner($resourceUserId)
    {
        return isset($_SESSION['user']) && $_SESSION['user']['id'] === $resourceUserId;
    }
}
