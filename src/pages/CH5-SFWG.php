<?php
// Manual Requires for DDD Refactor
require_once __DIR__ . '/../Domain/SupervisorReport.php';
require_once __DIR__ . '/../Domain/CompanyEmployeeRepositoryInterface.php';
require_once __DIR__ . '/../Infrastructure/DatabaseConnection.php';
require_once __DIR__ . '/../Infrastructure/PDOCompanyEmployeeRepository.php';
require_once __DIR__ . '/../Application/GetSupervisorReportService.php';

use App\Infrastructure\DatabaseConnection;
use App\Infrastructure\PDOCompanyEmployeeRepository;
use App\Application\GetSupervisorReportService;

// Bootstrap
$pdo = DatabaseConnection::getCompanyConnection();
$repo = new PDOCompanyEmployeeRepository($pdo);
$service = new GetSupervisorReportService($repo);

// Execution
$reports = $service->execute(3);
?>

<h4 style="max-width: 1080px;">CH5-SFWG - 4. จงแสดงคอลัมน์ รหัสหัวหน้าพนักงาน และ จำนวนลูกน้อง เฉพาะรหัสหัวหน้าพนักงานที่มีจำนวนลูกน้องมากกว่า 3 คน พร้อมทั้งให้เรียงลำดับตามจำนวนลูกน้องจากมากไปหาน้อย ต่อด้วยรหัสหัวหน้าพนักงานจาก น้อยไปหามาก</h4>
<table border="1" cellpadding="5" cellspacing="0" style="margin: auto; text-align: center;">
    <tr>
        <th>รหัสหัวหน้าพนักงาน</th>
        <th>จำนวนลูกน้อง</th>
    </tr>
    <?php
        if (empty($reports)) {
            echo "<tr><td colspan='2'>ไม่มีข้อมูล</td></tr>";
        } else {
            foreach ($reports as $report) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($report->getSupervisorSsn()) . "</td>";
                echo "<td>" . htmlspecialchars($report->getSubordinateCount()) . "</td>";
                echo "</tr>";
            }
        }
    ?>
</table>
