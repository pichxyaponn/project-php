<?php

namespace Controllers;

class HomeController extends Controller
{
    public function index()
    {
        return $this->view('home');
    }
}
