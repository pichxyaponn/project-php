<?php

namespace Controllers;

use Models\Employee;

class PageController extends Controller
{
    private $employeeModel;

    public function __construct()
    {
        $this->employeeModel = new Employee();
    }

    public function ch4sfw()
    {
        $rows = $this->employeeModel->getEmployeesByJobDate();
        return $this->view('ch4-sfw', ['rows' => $rows]);
    }

    public function ch5sfwg()
    {
        $rows = $this->employeeModel->getManagersWithSubordinates();
        return $this->view('ch5-sfwg', ['rows' => $rows]);
    }

     public function ch6sfwgj()
    {
        $rows = $this->employeeModel->getEmployeeWorkWeeks();
        return $this->view('ch6-sfwgj', ['rows' => $rows]);
    }

    public function ch6sfwgj3t1()
    {
        $rows = $this->employeeModel->getEmployeesWithDeptAndLocation();
         return $this->view('ch6-sfwgj-three-table-1', ['rows' => $rows]);
    }

    public function ch6sfwgj3t2()
    {
        $rows = $this->employeeModel->getEmployeesWithJobAndDept();
         return $this->view('ch6-sfwgj-three-table-2', ['rows' => $rows]);
    }

    public function ch6sfwgj4t1()
    {
        $rows = $this->employeeModel->getEmployeesWithDeptLocCountry();
         return $this->view('ch6-sfwgj-four-table-1', ['rows' => $rows]);
    }

    public function ch6sfwgj4t2()
    {
        $rows = $this->employeeModel->getEmployeesWithJobDeptLoc();
         return $this->view('ch6-sfwgj-four-table-2', ['rows' => $rows]);
    }
}
