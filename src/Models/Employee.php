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

    public function getEmployeesWithDeptAndLocation()
    {
        $sql = $this->db->query("SELECT 
            e.EMPLOYEE_ID, 
            CONCAT(e.FIRST_NAME, ' ', e.LAST_NAME) AS FULL_NAME,
            CONCAT(e.EMAIL, '@nawa.com') AS EMAIL,
            d.DEPARTMENT_NAME, 
            CONCAT(l.CITY, ', ', l.STATE_PROVINCE) AS LOCATION
        FROM EMPLOYEES e
        JOIN DEPARTMENTS d ON e.DEPARTMENT_ID = d.DEPARTMENT_ID
        JOIN LOCATIONS l ON d.LOCATION_ID = l.LOCATION_ID
        WHERE l.CITY IN ('Toronto', 'Oxford')
        ORDER BY d.DEPARTMENT_NAME ASC");
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEmployeesWithJobAndDept()
    {
        $sql = $this->db->query("SELECT 
            e.EMPLOYEE_ID, 
            CONCAT(e.FIRST_NAME, ' ', e.LAST_NAME) AS FULL_NAME,
            j.JOB_TITLE, 
            FORMAT(e.SALARY, 0) AS SALARY,
            d.DEPARTMENT_NAME
        FROM EMPLOYEES e
        JOIN JOBS j ON e.JOB_ID = j.JOB_ID
        JOIN DEPARTMENTS d ON e.DEPARTMENT_ID = d.DEPARTMENT_ID
        WHERE e.SALARY > 4500 AND d.DEPARTMENT_NAME IN ('IT', 'Sales')
        ORDER BY e.SALARY DESC");
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEmployeesWithDeptLocCountry()
    {
        $sql = $this->db->query("SELECT 
            e.EMPLOYEE_ID, 
            CONCAT(e.FIRST_NAME, ' ', e.LAST_NAME) AS FULL_NAME,
            d.DEPARTMENT_NAME, 
            l.CITY, 
            c.COUNTRY_NAME
        FROM EMPLOYEES e
        JOIN DEPARTMENTS d ON e.DEPARTMENT_ID = d.DEPARTMENT_ID
        JOIN LOCATIONS l ON d.LOCATION_ID = l.LOCATION_ID
        JOIN COUNTRIES c ON l.COUNTRY_ID = c.COUNTRY_ID
        WHERE c.COUNTRY_NAME IN ('United Kingdom', 'United States of America')
        ORDER BY c.COUNTRY_NAME ASC, l.CITY ASC");
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEmployeesWithJobDeptLoc()
    {
        $sql = $this->db->query("SELECT 
            e.EMPLOYEE_ID, 
            CONCAT(e.FIRST_NAME, ' ', e.LAST_NAME) AS FULL_NAME, 
            j.JOB_TITLE,
            d.DEPARTMENT_NAME, 
            l.CITY
        FROM EMPLOYEES e
        JOIN JOBS j ON e.JOB_ID = j.JOB_ID
        JOIN DEPARTMENTS d ON e.DEPARTMENT_ID = d.DEPARTMENT_ID
        JOIN LOCATIONS l ON d.LOCATION_ID = l.LOCATION_ID
        WHERE j.JOB_TITLE LIKE '%Manager%' AND l.CITY != 'Seattle'
        ORDER BY l.CITY ASC, j.JOB_TITLE ASC");
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }
}
