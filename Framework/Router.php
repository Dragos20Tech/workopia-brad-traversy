<?php

namespace Framework;

use App\Controllers\ErrorController;

class Router
{
    protected $routes = [];

    /**
     * Register/add a new route
     *
     * @param string $method HTTP method, e.g. 'GET', 'POST', 'PUT', 'DELETE'
     * @param string $uri    URI for the route, e.g. '/listings'
     * @param string $action Action to be executed for the route
     * @return void
     */
    public function registerRoute($method, $uri, $action)
    {
        list($controller, $controllerMethod) = explode('@', $action);

        $this->routes[$uri] = [
            'method' => $method,
            'uri' => $uri,
            'controllerMethod' => $controllerMethod,
            'controller' => $controller
        ];
    }

    /**
     * Add a GET route
     *
     * @param string $uri
     * @param string $controller
     * @return void
     */
    public function get(string $uri, string $controller)
    {
        $this->registerRoute('GET', $uri, $controller);
    }

    /**
     * Add a POST route
     *
     * @param string $uri
     * @param string $controller
     * @return void
     */
    public function post(string $uri, string $controller)
    {
        $this->registerRoute('POST', $uri, $controller);
    }

    /**
     * Add a PUT route
     *
     * @param string $uri
     * @param string $controller
     * @return void
     */
    public function put(string $uri, string $controller)
    {
        $this->registerRoute('PUT', $uri, $controller);
    }

    /**
     * Add a DELETE route
     *
     * @param string $uri
     * @param string $controller
     * @return void
     */
    public function delete(string $uri, string $controller)
    {
        $this->registerRoute('DELETE', $uri, $controller);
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
        
        foreach ($this->routes as $route) {

            // Split the current URI into segments
            $uriSegments = explode('/', trim($uri, '/'));
            // Split the route URI into segments
            $routeSegments = explode('/', trim($route['uri'], '/'));

            $match = true;

            // Check if the number of segments matches
            if (count($uriSegments) !== count($routeSegments)) {
                $match = false;
                continue;
            }

            // Check if the request method matches
            if (strtoupper($requestMethod) !== strtoupper($route['method'])) {
                $match = false;
                continue;
            }

            // Check if all segments match
            foreach ($routeSegments as $index => $segment) {
                if ($segment !== $uriSegments[$index] && !preg_match('/^{.+?}$/', $segment)) {
                    $match = false;
                    break;
                }
            }

            // Check for the param and add to $params array
            if ($match) {
                $params = [];
                foreach ($routeSegments as $index => $segment) {
                    if (preg_match('/^{(.+?)}$/', $segment, $matches)) {
                        $params[$matches[1]] = $uriSegments[$index];
                    }
                }
            }

            if ($match) {
                // If we have a match, we can call the controller method
                $controller = 'App\\Controllers\\' . $route['controller'];
                $controllerMethod = $route['controllerMethod']; // It can be index, create, update, show, etc.

                // Check if the controller class exists
                if (class_exists($controller)) {
                    $controllerInstance = new $controller();
                    if (method_exists($controllerInstance, $controllerMethod)) {
                        // Since some methods require parameters, we pass them here
                        // E.g : $controllerInstance->show($params) or $controllerInstance->update($params) where $params
                        // array stores the ID of a certain listing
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
