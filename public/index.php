<?php
require_once '../vendor/autoload.php';
use App\Core\Application;
use App\Controllers\Message;
use App\Controllers\User;



$app = new Application();

$app->router->get('/','home');
$app->router->get('/conversation',  [Message::class,'conversation']);
$app->router->post('/conversation',  [Message::class,'handlingconversation']);
// ______________________________________________________________________________________________________
$app->router->get('/register',  [User::class,'register']);
$app->router->post('/register',  [User::class,'handlingRegister']);


$app->run();






















?>