<?php
namespace App\Application;

use App\Domain\CompanyEmployeeRepositoryInterface;

class GetSupervisorReportService {
    private $repository;

    public function __construct(CompanyEmployeeRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function execute(int $minSubordinates) {
        return $this->repository->findSupervisorsWithMoreThanSubordinates($minSubordinates);
    }
}
?>
