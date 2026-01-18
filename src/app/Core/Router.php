<?php
namespace App\Core;

class Router {

    public function dispatcher(){

        $uri = $_SERVER['REQUEST_URI'];

        
        $response = $this->resolveURI($uri);
        $this->execute($response);
    }

    public function resolveURI($uri){
         $arrayuri = explode('/', $uri);
        $controller = $arrayuri[1];
        $method = $arrayuri[2] ?? 'index';

        $controller = ucfirst($controller) . 'Controller';
        // var_dump($controller);
        // var_dump($method);

        return [
            'controller' => $controller,
            'method'  => $method
        ];
    }

    public function execute($response){
        $controller = '\App\Controllers\\'.$response['controller'];
        
        $controller = new $controller();

        return call_user_func(array($controller, $response['method']));
    }
}