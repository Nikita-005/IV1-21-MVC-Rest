<?php

namespace Src\Controllers;

class Controller
{

    protected $view;
    protected $user;


    protected function getInputData(){
        $a = file_get_contents('php://input');
        return json_decode(file_get_contents('php://input'), true);
    }
}