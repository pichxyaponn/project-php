<?php
namespace App\Domain;

class SupervisorReport {
    private $supervisorSsn;
    private $subordinateCount;

    public function __construct($supervisorSsn, $subordinateCount) {
        $this->supervisorSsn = $supervisorSsn;
        $this->subordinateCount = $subordinateCount;
    }

    public function getSupervisorSsn() { return $this->supervisorSsn; }
    public function getSubordinateCount() { return $this->subordinateCount; }
}
?>
