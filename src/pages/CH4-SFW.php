<?php
$sql = $conn_hr->query("SELECT EMPLOYEES.EMPLOYEE_ID, EMPLOYEES.JOB_ID, date_format(EMPLOYEES.HIRE_DATE, '%d-%M-%Y') AS FORMATTED_HIRE_DATE FROM EMPLOYEES WHERE EMPLOYEES.HIRE_DATE > date('2000-01-01') ORDER BY EMPLOYEES.HIRE_DATE ASC;");
?>

<h4 style="max-width: 1080px;">CH4-SFW - 15. จงแสดงคอลัมภ์ รหัสพนักงาน รหัส Job และวันเริ่มทำงานของพนักงานในแต่ละ Job และเรียงลำดับตาม วันเริ่มทำงานของพนักงานในแต่ละ Job จากน้อยไปหามาก เฉพาะพนักงานที่มีวันเริ่มทำงานในแต่ละ Job หลังวันที่ 1 มกราคม 2000</h4>
<table border="1" cellpadding="5" cellspacing="0" style="margin: auto; text-align: center;">
    <tr>
        <th>รหัสพนักงาน</th>
        <th>รหัส Job</th>
        <th>วันเริ่มทำงาน</th>
    </tr>
    <?php
        $rows = $sql->fetchAll(PDO::FETCH_ASSOC);  
        $row_count = count($rows);
        if ($row_count <= 0) {
            echo "<tr><td colspan='3'>ไม่มีข้อมูล</td></tr>";
        } else {
            foreach ($rows as $row) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['EMPLOYEE_ID']) . "</td>";
                echo "<td>" . htmlspecialchars($row['JOB_ID']) . "</td>";
                echo "<td>" . htmlspecialchars($row["FORMATTED_HIRE_DATE"]) . "</td>";
                echo "</tr>";
            }
        }
    ?>
</table>