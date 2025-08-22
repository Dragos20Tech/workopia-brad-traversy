<?php

/**
 * Get the base path of the project
 * @param string $path
 * @return string
 */
function basePath($path = '') {
    return __DIR__ . '/' . $path;
}

/**
 * Load a view
 * @param string $name
 * @param array $data
 * @return void
 */
function loadView($name, $data = []) {
    $viewPath = basePath("App/views/{$name}.view.php");

    /// Debugging
    // inspectAndDie($viewPath);
    // inspect($name);

    // Extract data variables for use in the view
    extract($data);

    if (file_exists($viewPath)) {
        require $viewPath;
    } else {
        throw new Exception("View {$name} not found.");
    }
}

/**
 * Load a partial view
 * @param string $name
 * @return void
 */
function loadPartial($name, $data = []) {
    $partialPath = basePath("App/views/partials/{$name}.php");
    if (file_exists($partialPath)) {
        extract($data);
        require $partialPath;
    } else {
        throw new Exception("Partial {$name} not found.");
    }
}

/**
 * Inspect a value
 * 
 * @param mixed $value
 * @return void
 */
function inspect($value) {
    echo '<pre>';
    var_dump($value);
    echo '</pre>';
}

/**
 * Inspect a value and die
 * 
 * @param mixed $value
 * @return void
 */
function inspectAndDie($value) {
    inspect($value);
    die();
}

/**
 * Format salary
 *
 * @param float $amount
 * @return string
 */
function formatSalary($amount) {
    return '$' . number_format(floatval($amount), 2);
}


/**
 * 
 * Sanitize user input
 *
 * @param string $dirty
 * @return mixed
 */
function sanitize($dirty) {
    return filter_var(trim($dirty), FILTER_SANITIZE_SPECIAL_CHARS);
}


/**
 * Redirect to a new location
 *
 * @param string $url
 * @return void
 */
function redirect($url) {
    header("Location: {$url}");
    exit;
}