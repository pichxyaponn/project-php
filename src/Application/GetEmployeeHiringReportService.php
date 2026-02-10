<?php
namespace App\Application;

use App\Domain\EmployeeRepositoryInterface;

class GetEmployeeHiringReportService {
    private $repository;

    public function __construct(EmployeeRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function execute(\DateTime $afterDate) {
        return $this->repository->findEmployeesHiredAfter($afterDate);
    }
}
?>
