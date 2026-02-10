<?php
namespace App\Domain;

interface EmployeeRepositoryInterface {
    /**
     * @return Employee[]
     */
    public function findEmployeesHiredAfter(\DateTime $date);
}
?>
