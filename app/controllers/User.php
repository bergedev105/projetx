<?php
namespace App\Controllers;
use App\Core\Controllers;
use App\Core\Application;


class User extends Controllers
{
    public function register()
    {
       return $this->render('register');
    }

    public function handlingRegister()
    {
        $handlingRegister= Application::$app->request->getBody();
        return $handlingRegister['firstname'];
    }

}
?>