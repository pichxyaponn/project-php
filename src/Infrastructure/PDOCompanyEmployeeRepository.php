<?php
namespace App\Infrastructure;

use App\Domain\SupervisorReport;
use App\Domain\CompanyEmployeeRepositoryInterface;
use PDO;

class PDOCompanyEmployeeRepository implements CompanyEmployeeRepositoryInterface {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findSupervisorsWithMoreThanSubordinates(int $minSubordinates) {
        $sql = "SELECT Super_ssn, COUNT(*) AS COUNTED 
                FROM EMPLOYEE 
                WHERE Super_ssn IS NOT NULL 
                GROUP BY Super_ssn 
                HAVING COUNT(*) > :minSubordinates 
                ORDER BY 2 DESC, 1 ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':minSubordinates', $minSubordinates, PDO::PARAM_INT);
        $stmt->execute();

        $reports = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $reports[] = new SupervisorReport(
                $row['Super_ssn'], 
                $row['COUNTED']
            );
        }
        return $reports;
    }
}
?>
