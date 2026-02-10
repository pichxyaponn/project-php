<?php
namespace App\Domain;

class Employee {
    private $id;
    private $jobId;
    private $hireDate;

    public function __construct($id, $jobId, $hireDate) {
        $this->id = $id;
        $this->jobId = $jobId;
        $this->hireDate = $hireDate;
    }

    public function getId() { return $this->id; }
    public function getJobId() { return $this->jobId; }
    public function getHireDate() { return $this->hireDate; }
    
    public function getFormattedHireDate() {
        // Reproducing the SQL format '%d-%M-%Y' (e.g., 01-January-2000)
        // PHP format equivalent: d-F-Y
        $date = new \DateTime($this->hireDate);
        return $date->format('d-F-Y');
    }
}
?>
