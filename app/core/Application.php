<?php
namespace App\Core;
use App\Core\Router;
use App\Core\Request;


class Application 
{
    public Router $router;
    public Request $request;
    public static Application $app;
    
    public function __construct()
    {
        self::$app = $this;
        $this->request= new Request();
        $this->router= new Router($this->request);
    }
    public function run()
    {
       echo $this->router->resolve();
    }


}















?>