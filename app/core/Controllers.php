<?php
namespace App\Core;
use App\Core\Application;



class Controllers
{
  public function render($view)
  {
    
    return Application::$app->router->renderView($view);
  }
}
?>