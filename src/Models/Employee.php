<?php

namespace Models;

use Core\Model;
use PDO;

class Employee extends Model
{
    public function getEmployeesByJobDate()
    {
        $sql = $this->db->query("SELECT EMPLOYEES.EMPLOYEE_ID, EMPLOYEES.JOB_ID, date_format(EMPLOYEES.HIRE_DATE, '%d-%M-%Y') AS FORMATTED_HIRE_DATE FROM EMPLOYEES WHERE EMPLOYEES.HIRE_DATE > date('2000-01-01') ORDER BY EMPLOYEES.HIRE_DATE ASC;");
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getManagersWithSubordinates()
    {
        $sql = $this->db->query("SELECT MANAGER_ID, COUNT(*) AS COUNTED FROM EMPLOYEES WHERE MANAGER_ID IS NOT NULL GROUP BY MANAGER_ID HAVING COUNT(*) > 3 ORDER BY 2 DESC, 1 ASC;");
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEmployeeWorkWeeks()
    {
        $sql = $this->db->query("SELECT 
            d.DEPARTMENT_NAME, 
            e.LAST_NAME, 
            ROUND(DATEDIFF(CURDATE(), e.HIRE_DATE) / 7) AS `Weeks_Worked`
        FROM EMPLOYEES e
        JOIN DEPARTMENTS d ON e.DEPARTMENT_ID = d.DEPARTMENT_ID
        ORDER BY `Weeks_Worked` DESC, d.DEPARTMENT_NAME ASC, e.LAST_NAME ASC;");
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }
}
