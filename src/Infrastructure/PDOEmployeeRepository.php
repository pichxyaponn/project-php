<?php
namespace App\Infrastructure;

use App\Domain\Employee;
use App\Domain\EmployeeRepositoryInterface;
use PDO;

class PDOEmployeeRepository implements EmployeeRepositoryInterface {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findEmployeesHiredAfter(\DateTime $date) {
        $sql = "SELECT EMPLOYEE_ID, JOB_ID, HIRE_DATE 
                FROM EMPLOYEES 
                WHERE HIRE_DATE > :date 
                ORDER BY HIRE_DATE ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $dateStr = $date->format('Y-m-d');
        $stmt->bindParam(':date', $dateStr);
        $stmt->execute();

        $employees = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $employees[] = new Employee(
                $row['EMPLOYEE_ID'], 
                $row['JOB_ID'], 
                $row['HIRE_DATE']
            );
        }
        return $employees;
    }
}
?>
