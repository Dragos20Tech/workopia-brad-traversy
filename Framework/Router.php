<?php

namespace Framework;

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
     * Load error page
     *
     * @param int $httpCode
     * @return void
     */
    public function loadErrorPage(int $httpCode = 404)
    {
        // If no route matched, load the appropriate error controller
        http_response_code($httpCode);
        loadView("error/{$httpCode}");
        exit;
    }

    /**
     * Route the request
     *
     * @param string $method
     * @param string $uri
     * @return void
     */
    public function route(string $method, string $uri)
    {
        foreach ($this->routes as $route) {
            if ($route['uri'] === $uri && $route['method'] === $method) {
                // Extract controller and controller method
                $controller = 'App\\Controllers\\' . $route['controller'];
                $controllerMethod = $route['controllerMethod'];

                // Check if the controller class exists
                if (class_exists($controller)) {
                    $controllerInstance = new $controller();
                    if (method_exists($controllerInstance, $controllerMethod)) {
                        $controllerInstance->$controllerMethod();
                    } else {
                        $this->loadErrorPage(404);
                    }
                } else {
                    $this->loadErrorPage(404);
                }
                return;
            }
        }
        $this->loadErrorPage();
    }
}
