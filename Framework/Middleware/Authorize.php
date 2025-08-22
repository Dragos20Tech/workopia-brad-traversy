<?php

namespace Framework\Middleware;

use Framework\Session;

class Authorize
{
    /**
     * Handle the authorization middleware
     *
     * If the user is logged in and $role is 'guest', redirect to the homepage
     * If the user is not logged in and $role is 'auth', redirect to the login page
     * If $role is 'any', do nothing and allow access
     *
     * @param string $role The role of the user
     * @return mixed|null
     */
    public static function handle($role)
    {
        if($role === 'guest' && self::isAuthenticated()) {
            return redirect('/');
        } elseif($role === 'auth' && !self::isAuthenticated()) {
            return redirect('/login');
        }
        // If role is 'any', do nothing and allow access
        return null;
    }

    /**
     * Check if the user is authenticated
     *
     * @return bool True if the user is authenticated, false otherwise
     */
    public static function isAuthenticated()
    {
        // Check if user is logged in
        return Session::has('user');
    }
}