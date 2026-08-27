<?php
// A simple router. Controllers register routes, Router matches the
// incoming request to one of them and calls the right method.

class Router {
    private $routes = [];
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function get($path, $handler, $protected = false) {
        $this->add('GET', $path, $handler, $protected);
    }

    public function post($path, $handler, $protected = false) {
        $this->add('POST', $path, $handler, $protected);
    }

    public function put($path, $handler, $protected = false) {
        $this->add('PUT', $path, $handler, $protected);
    }

    public function delete($path, $handler, $protected = false) {
        $this->add('DELETE', $path, $handler, $protected);
    }

    private function add($method, $path, $handler, $protected) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'protected' => $protected
        ];
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $this->getApiPath();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

       
            $pattern = preg_replace('#\{id\}#', '([0-9]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // remove full match, keep captured params

                // Protected routes must pass JWT check before the controller runs
                if ($route['protected']) {
                    AuthMiddleware::handle($this->db);
                }

                call_user_func_array($route['handler'], $matches);
                return;
            }
        }

        Response::send(404, false, "Route not found");
    }


    private function getApiPath() {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $pos = strpos($uri, '/api/');
        return $pos !== false ? substr($uri, $pos) : $uri;
    }
}










// [
//     [
//         'method'    => 'POST',
//         'path'      => '/api/register',
//         'handler'   => [$authController, 'register'],
//         'protected' => false
//     ],

//     [
//         'method'    => 'POST',
//         'path'      => '/api/login',
//         'handler'   => [$authController, 'login'],
//         'protected' => false
//     ],

//     [
//         'method'    => 'GET',
//         'path'      => '/api/patients',
//         'handler'   => [$patientController, 'index'],
//         'protected' => true
//     ],

//     [
//         'method'    => 'GET',
//         'path'      => '/api/patients/{id}',
//         'handler'   => [$patientController, 'show'],
//         'protected' => true
//     ],

//     [
//         'method'    => 'POST',
//         'path'      => '/api/patients',
//         'handler'   => [$patientController, 'store'],
//         'protected' => true
//     ],

//     [
//         'method'    => 'PUT',
//         'path'      => '/api/patients/{id}',
//         'handler'   => [$patientController, 'update'],
//         'protected' => true
//     ],

//     [
//         'method'    => 'DELETE',
//         'path'      => '/api/patients/{id}',
//         'handler'   => [$patientController, 'destroy'],
//         'protected' => true
//     ]
// ]