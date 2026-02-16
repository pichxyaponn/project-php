<?php

namespace Core;

use PDO;

class Model
{
    protected $db;

    public function __construct($dbType = 'hr')
    {
        if ($dbType === 'company') {
            $this->db = Database::getCompanyConnection();
        } else {
            $this->db = Database::getHrConnection();
        }
    }
}
