<?php

namespace Controllers;

use Core\View;
use Core\Database;

class Controller
{
    protected function view($view, $data = [])
    {
        return View::render($view, $data);
    }
    
    protected function db($type = 'hr')
    {
        if ($type === 'company') {
            return Database::getCompanyConnection();
        }
        return Database::getHrConnection();
    }
}
