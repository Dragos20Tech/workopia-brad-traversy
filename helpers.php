<?php

/**
 * Get the base path of the project
 * @param string $path
 * @return string
 */
function basePath($path = '') {
    return dirname(__DIR__) . $path;
}