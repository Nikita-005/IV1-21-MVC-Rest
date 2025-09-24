<?php

use Src\Controllers\Controller;
use Src\Views\View;
use Src\Models\Users\UsersAuthService;

class WebController extends Controller
{
     
     public function __construct()
     {
        
        $this->user = UsersAuthService::getUserByToken();
     }
}