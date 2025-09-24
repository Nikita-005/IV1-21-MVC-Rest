<?php

namespace Src\Controllers\Api;

use Src\Controllers\Controller;
use Src\Models\Users\UsersAuthService;
use Src\Views\View;

class ApiController extends Controller
{
    protected $authMethods = ['Token'];

    public function __construct()
    {
        $this->authMethods = ['Bearer', 'Basic', 'Jwt', 'Token'];
        if($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->user = UsersAuthService::getUser($this->authMethods);
        }
        $this->view = new View();
        //parent::__construct();

    }
}