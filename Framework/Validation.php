<?php

/**
 * A namespace is an abstract container or environment that holds a logical grouping 
 * of unique identifiers, such as names for variables, functions, classes, or other entities, 
 * to prevent naming conflicts.
 *
 * It acts as a way to organize code or data by creating distinct scopes, ensuring 
 * that names within one namespace do not clash with names in another, even if they are identical.
 */
namespace Framework;

class Validation
{

    /**
     * Validate a string
     * 
     * @param string $value The string to validate
     * @param int $min
     * @param int $max
     * @return bool True if the string is valid, false otherwise
     */
    public static function validateString($value, $min = 1, $max = INF)
    {
        if (!is_string($value))
            return false;

        $value = trim($value);
        $length = strlen($value);
        return $length >= $min && $length <= $max;
    }

    /**
     * Match a value against another
     *
     * @param mixed $value The value to match
     * @param mixed $against The value to match against
     * @return bool True if the values match, false otherwise
     */
    public static function match($value, $against)
    {
        return trim($value) === trim($against);
    }

    /**
     * Validates an email address against a regular expression
     * @param string $email Email address to validate
     * @return bool True if the email is valid, false otherwise
     */
    public static function validateEmail($email)
    {
        $email = trim($email);
        if (!is_string($email)) {
            return false;
        }
        // Filter var comes in handy when you want to validate and sanitize user input
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validates a phone number against a regular expression
     * @param string $phone Phone number to validate
     * @return bool True if the phone number is valid, false otherwise
     */
    public static function validatePhone($phone)
    {
        return preg_match('/^\+?[1-9]\d{1,14}$/', $phone);
    }
}