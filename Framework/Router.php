<?php

namespace Framework;

use App\Controllers\ErrorController;
use Framework\Middleware\Authorize;

class Router
{
    protected $routes = [];

    /**
     * Register/add a new route
     *
     * @param string $method HTTP method, e.g. 'GET', 'POST', 'PUT', 'DELETE'
     * @param string $uri    URI for the route, e.g. '/listings'
     * @param string $action Action to be executed for the route
     * @param array  $middleware Middleware to be applied to the route
     * @return void
     */
    public function registerRoute($method, $uri, $action, array $middleware = [])
    {
        list($controller, $controllerMethod) = explode('@', $action);

        if (!isset($this->routes[$uri])) {
            $this->routes[$uri] = [];
        }
        $this->routes[$uri][$method] = [
            'method' => $method,
            'uri' => $uri,
            'controllerMethod' => $controllerMethod,
            'controller' => $controller,
            'middleware' => $middleware
        ];
    }

    /**
     * Add a GET route
     *
     * @param string $uri
     * @param string $controller
     * @return void
     */
    public function get(string $uri, string $controller, array $middleware = [])
    {
        $this->registerRoute('GET', $uri, $controller, $middleware);
    }

    /**
     * Add a POST route
     *
     * @param string $uri
     * @param string $controller
     * @return void
     */
    public function post(string $uri, string $controller, array $middleware = [])
    {
        $this->registerRoute('POST', $uri, $controller, $middleware);
    }

    /**
     * Add a PUT route
     *
     * @param string $uri
     * @param string $controller
     * @return void
     */
    public function put(string $uri, string $controller, array $middleware = [])
    {
        $this->registerRoute('PUT', $uri, $controller, $middleware);
    }

    /**
     * Add a DELETE route
     *
     * @param string $uri
     * @param string $controller
     * @return void
     */
    public function delete(string $uri, string $controller, array $middleware = [])
    {
        $this->registerRoute('DELETE', $uri, $controller, $middleware);
    }

    /**
     * Route the request
     *
     * @param string $uri
     * @return void
     */
    public function route(string $uri)
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];

        // Check for _method input
        if ($requestMethod === 'POST' && isset($_POST['_method'])) {
            // Override the request method with the value of _method
            $requestMethod = strtoupper($_POST['_method']);
        }

        foreach ($this->routes as $routeUri => $methods) {
            // Split the current URI into segments
            $uriSegments = explode('/', trim($uri, '/'));
            // Split the route URI into segments
            $routeSegments = explode('/', trim($routeUri, '/'));

            $match = true;

            // Check if the number of segments matches
            if (count($uriSegments) !== count($routeSegments)) {
                $match = false;
                continue;
            }

            // Check if all segments match (ignore method for now)
            foreach ($routeSegments as $index => $segment) {
                if ($segment !== $uriSegments[$index] && !preg_match('/^{.+?}$/', $segment)) {
                    $match = false;
                    break;
                }
            }

            if ($match) {
                // Now check for the method
                $requestMethod = $_SERVER['REQUEST_METHOD'];
                if ($requestMethod === 'POST' && isset($_POST['_method'])) {
                    $requestMethod = strtoupper($_POST['_method']);
                }

                if (!isset($methods[$requestMethod])) {
                    continue;
                }

                // Check for the param and add to $params array
                $params = [];
                foreach ($routeSegments as $index => $segment) {
                    if (preg_match('/^{(.+?)}$/', $segment, $matches)) {
                        $params[$matches[1]] = $uriSegments[$index];
                    }
                }

                $route = $methods[$requestMethod];

                // Apply middleware
                foreach ($route['middleware'] as $role) {
                    (new Authorize())->handle($role);
                }

                $controller = 'App\\Controllers\\' . $route['controller'];
                $controllerMethod = $route['controllerMethod'];

                if (class_exists($controller)) {
                    $controllerInstance = new $controller();
                    if (method_exists($controllerInstance, $controllerMethod)) {
                        $controllerInstance->$controllerMethod($params);
                    } else {
                        ErrorController::notFound();
                    }
                } else {
                    ErrorController::notFound();
                }
                return;
            }

            /// ============================ OLDER VERSION ============================

            // if ($route['uri'] === $uri && $route['method'] === $requestMethod) {
            //     // Extract controller and controller method
            //     $controller = 'App\\Controllers\\' . $route['controller'];
            //     $controllerMethod = $route['controllerMethod'];

            //     // Check if the controller class exists
            //     if (class_exists($controller)) {
            //         $controllerInstance = new $controller();
            //         if (method_exists($controllerInstance, $controllerMethod)) {
            //             $controllerInstance->$controllerMethod();
            //         } else {
            //             ErrorController::notFound();
            //         }
            //     } else {
            //         ErrorController::notFound();
            //     }
            //     return;
            // }
        }
        ErrorController::notFound();
    }
}
