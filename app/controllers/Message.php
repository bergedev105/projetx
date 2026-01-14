<?php
namespace App\Controllers;
use App\Core\Controllers;
use App\Core\Application;


class Message extends Controllers
{
    public function conversation()
    {
       return $this->render('conversation');
    }

    public function handlingconversation()
    {
        $messges= Application::$app->request->getBody();
        return $messges['message'];
    }

}
?>