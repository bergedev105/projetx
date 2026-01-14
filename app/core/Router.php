<?php

namespace App\Core;
use App\Core\Request;



/*
@package 
*/
class Router
{
    public array $routes= [];
    public Request $request;
    public function __construct(Request $request)
    {
        $this->request= new Request();
        $request = $this->request;

    }
    public function get($path,$callback)
    {
        $this->routes['get'][$path]=$callback;
    }
        public function post($path,$callback)
    {
        $this->routes['post'][$path]=$callback;
    }
    public function resolve()
    {
        $path= $this->request->getPath();
        $method = $this->request->getMethod();
        
        $callback = $this->routes[$method][$path] ?? false;
        
        if ($callback===false)
        {
            return 'Page introuvable!';
            exit();
        }
      
        if (is_string($callback))
        {
            return $this->renderView($callback);
        }
        if(is_array($callback))
        {
            $callback[0]= new $callback[0]();
        }
       return call_user_func($callback);      
    }


    public function renderView($view)
    {
        include_once'../app/views/'.$view.'.php';
    }

}


?>