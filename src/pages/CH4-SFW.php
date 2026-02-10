<?php
// Manual Requires for DDD Refactor
require_once __DIR__ . '/../Domain/Employee.php';
require_once __DIR__ . '/../Domain/EmployeeRepositoryInterface.php';
require_once __DIR__ . '/../Infrastructure/DatabaseConnection.php';
require_once __DIR__ . '/../Infrastructure/PDOEmployeeRepository.php';
require_once __DIR__ . '/../Application/GetEmployeeHiringReportService.php';

use App\Infrastructure\DatabaseConnection;
use App\Infrastructure\PDOEmployeeRepository;
use App\Application\GetEmployeeHiringReportService;

// Bootstrap
$pdo = DatabaseConnection::getHRConnection();
$repo = new PDOEmployeeRepository($pdo);
$service = new GetEmployeeHiringReportService($repo);

// Execution
$employees = $service->execute(new DateTime('2000-01-01'));
?>

<h4 style="max-width: 1080px;">CH4-SFW - 15. จงแสดงคอลัมภ์ รหัสพนักงาน รหัส Job และวันเริ่มทำงานของพนักงานในแต่ละ Job และเรียงลำดับตาม วันเริ่มทำงานของพนักงานในแต่ละ Job จากน้อยไปหามาก เฉพาะพนักงานที่มีวันเริ่มทำงานในแต่ละ Job หลังวันที่ 1 มกราคม 2000</h4>
<table border="1" cellpadding="5" cellspacing="0" style="margin: auto; text-align: center;">
    <tr>
        <th>รหัสพนักงาน</th>
        <th>รหัส Job</th>
        <th>วันเริ่มทำงาน</th>
    </tr>
    <?php
        if (empty($employees)) {
            echo "<tr><td colspan='3'>ไม่มีข้อมูล</td></tr>";
        } else {
            foreach ($employees as $emp) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($emp->getId()) . "</td>";
                echo "<td>" . htmlspecialchars($emp->getJobId()) . "</td>";
                echo "<td>" . htmlspecialchars($emp->getFormattedHireDate()) . "</td>";
                echo "</tr>";
            }
        }
    ?>
</table>
