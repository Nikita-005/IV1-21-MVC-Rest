<?php

namespace Src\Controllers\Api;

use Src\Models\Users\User;
use Src\Models\Users\UsersAuthService;
use Src\Exceptions\InvalidArgumentException;

class UsersApiController extends ApiController
{
    public function user()
    {
        $user = UsersAuthService::getUser($this->authMethods);
        $this->view->displayJson(['user' => $user ? $user->getNickname() : 'No authenticated' ]);
    }
    public function login()
    {
        $input = $this->getInputData();

        try {
            $user = User::login($_POST);

        }catch (InvalidArgumentException $e) {
            $this->view->displayJson(['user' => '', 'error' => $e->getMessage()]);
            return;
        }

        if(UsersAuthService::$loginMethod == 'token'){
            UsersAuthService::createToken($user);
            $this->view->displayJson(['user' => $user->getNickname(), 'token' => $user->getId().':'.$user->getAuthToken()]);
        }

        if(UsersAuthService::$loginMethod == 'jwt'){
            $jwtToken = UsersAuthService::createJwtToken($user);
            $this->view->displayJson(['user' => $user->getNickname(), 'token' => $jwtToken]);
        }

        if(UsersAuthService::$loginMethod == 'jwt-refresh'){
            UsersAuthService::createToken($user);
            $jwtToken = UsersAuthService::createJwtToken($user);
            $this->view->displayJson(['user' => $user->getNickname(), 'token' => $jwtToken]);
        }


    }
    public function loginFree(){
        if(isset($_GET['login'])){
            $this->view->displayJson(['free' => User::nicknameFree($_GET['login'])]);
        }
    }
}