<?php

namespace Src\Controllers;
// use Src\Controllers\Controller;
use Src\Models\Users\UsersAuthService;
use Src\Views\View;

class AppController extends Controller
{
    protected $user;
    protected $userRole;
    protected $layout = 'default';

    public function __construct()
    {
        //$this->authMethods = ['Bearer', 'Basic', 'Jwt', 'Token'];
        $this->view = new View($this->layout);
        $this->user = UsersAuthService::getUserByToken();
        $this->view->setVar('user', $this->user);
        //parent::__construct();

    }
}