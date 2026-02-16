<?php

namespace Controllers;

use PDO;

class PageController extends Controller
{
    public function ch4sfw()
    {
        $conn = $this->db('hr');
        $sql = $conn->query("SELECT EMPLOYEES.EMPLOYEE_ID, EMPLOYEES.JOB_ID, date_format(EMPLOYEES.HIRE_DATE, '%d-%M-%Y') AS FORMATTED_HIRE_DATE FROM EMPLOYEES WHERE EMPLOYEES.HIRE_DATE > date('2000-01-01') ORDER BY EMPLOYEES.HIRE_DATE ASC;");
        $rows = $sql->fetchAll(PDO::FETCH_ASSOC);

        return $this->view('ch4-sfw', ['rows' => $rows]);
    }

    public function ch5sfwg()
    {
        $conn = $this->db('hr');
        $sql = $conn->query("SELECT MANAGER_ID, COUNT(*) AS COUNTED FROM EMPLOYEES WHERE MANAGER_ID IS NOT NULL GROUP BY MANAGER_ID HAVING COUNT(*) > 3 ORDER BY 2 DESC, 1 ASC;");
        $rows = $sql->fetchAll(PDO::FETCH_ASSOC);
        
        return $this->view('ch5-sfwg', ['rows' => $rows]);
    }

     public function ch6sfwgj()
    {
        $conn = $this->db('hr');
        $sql = $conn->query("SELECT 
            d.DEPARTMENT_NAME, 
            e.LAST_NAME, 
            ROUND(DATEDIFF(CURDATE(), e.HIRE_DATE) / 7) AS `Weeks_Worked`
        FROM EMPLOYEES e
        JOIN DEPARTMENTS d ON e.DEPARTMENT_ID = d.DEPARTMENT_ID
        ORDER BY `Weeks_Worked` DESC, d.DEPARTMENT_NAME ASC, e.LAST_NAME ASC;");
        $rows = $sql->fetchAll(PDO::FETCH_ASSOC);

        return $this->view('ch6-sfwgj', ['rows' => $rows]);
    }

    public function ch6sfwgj3t1()
    {
        // Placeholder
         return $this->view('ch6-sfwgj-three-table-1');
    }

    public function ch6sfwgj3t2()
    {
        // Placeholder
         return $this->view('ch6-sfwgj-three-table-2');
    }

    public function ch6sfwgj4t1()
    {
        // Placeholder
         return $this->view('ch6-sfwgj-four-table-1');
    }

    public function ch6sfwgj4t2()
    {
        // Placeholder
         return $this->view('ch6-sfwgj-four-table-2');
    }
}
