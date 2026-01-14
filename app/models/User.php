<?php
class User extends Models
{
public string $fristname;
public string $lastname;
public string $username;
public string $email;
public string $password;



public function register()
{
    return "User successfully register";
}



public function login()
{
    echo 'login';


}

}
?>