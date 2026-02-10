<?php
namespace App\Domain;

interface CompanyEmployeeRepositoryInterface {
    /**
     * @return SupervisorReport[]
     */
    public function findSupervisorsWithMoreThanSubordinates(int $minSubordinates);
}
?>
