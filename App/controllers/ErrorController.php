<?php

namespace App\Controllers;

class ErrorController
{
    /**
     * Handles 404 errors.
     *
     * @return void
     */
    public static function notFound($message = 'Page not found')
    {
        http_response_code(404);
        // Load the 404 error view
        loadView('error', [
            'status' => 404,
            'message' => $message
        ]);
    }

    /**
     * Handles 403 errors.
     *
     * @return void
     */
    public static function notAuthorized($message = 'You are not authorized to access this page')
    {
        http_response_code(403);
        // Load the 403 error view
        loadView('error', [
            'status' => 403,
            'message' => $message
        ]);
    }

}
