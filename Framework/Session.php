<?php

namespace Framework;

class Session
{
    /**
     * Start a session if it has not been started yet.
     *
     * Checks if a session is active, and if not, starts one.
     *
     * @return void
     */
    public static function start()
    {
        // Session_status can have either of these values : 0 -> Session disabled, 1 -> No session, 2 -> Active session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Sets a session variable with the given key and value.
     *
     * @param string $key   The key for the session variable.
     * @param mixed  $value The value for the session variable.
     *
     * @return void
     */
    public static function set($key, $value)
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    /**
     * Get the value of the session variable with the given key.
     *
     * Returns null if the key does not exist.
     *
     * @param string $key The key for the session variable.
     *
     * @return mixed|null The value of the session variable or null.
     */
    public static function get($key, $default = null)
    {
        self::start();
        return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
    }

    /**
     * Checks if the session variable with the given key exists.
     *
     * @param string $key The key for the session variable.
     *
     * @return bool True if the session variable exists, false otherwise.
     */
    public static function has($key)
    {
        self::start();
        return isset($_SESSION[$key]);
    }

    /**
     * Clears the session variable with the given key.
     *
     * @param string $key The key for the session variable.
     *
     * @return void
     */
    public static function clear($key)
    {
        if (self::has($key)) {
            unset($_SESSION[$key]);
        }
    }

    /**
     * Destroy the current session and all of its data.
     *
     * @return void
     */
    public static function destroy()
    {
        self::start();
        session_unset();
        session_destroy();
    }

    /**
     * Set a flash message
     *
     * @param string $key The key for the flash message.
     * @param string $message The message to set.
     *
     * @return void
     */
    public static function setFlashMessage($key, $message)
    {
        self::set('flash_' . $key, $message);
    }

    /**
     * Get a flash message
     *
     * @param string $key The key for the flash message.
     *
     * @return string|null The flash message or null if not set.
     */
    public static function getFlashMessage($key, $default = null)
    {
        $message = self::get('flash_' . $key, $default);
        self::clear('flash_' . $key);
        return $message;
    }

    /**
     * Clear a flash message
     *
     * @param string $key The key for the flash message.
     *
     * @return void
     */
    public static function clearFlashMessage($key)
    {
        self::clear('flash_' . $key);
    }
}
