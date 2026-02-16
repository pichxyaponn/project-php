<?php
$sql = "SELECT 
            e.EMPLOYEE_ID, 
            CONCAT(e.FIRST_NAME, ' ', e.LAST_NAME) AS FULL_NAME,
            j.JOB_TITLE, 
            FORMAT(e.SALARY, 0) AS SALARY,
            d.DEPARTMENT_NAME
        FROM EMPLOYEES e
        JOIN JOBS j ON e.JOB_ID = j.JOB_ID
        JOIN DEPARTMENTS d ON e.DEPARTMENT_ID = d.DEPARTMENT_ID
        WHERE e.SALARY > 4500 AND d.DEPARTMENT_NAME IN ('IT', 'Sales')
        ORDER BY e.SALARY DESC";
$stmt = $conn_hr->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h4 style="max-width: 1080px;">CH6-SFWGJ - สามตาราง 2: จงแสดงคอลัมน์ รหัสพนักงาน, ชื่อ-นามสกุลพนักงาน ต่อกัน, ชื่อตำแหน่งงาน, เงินเดือน และ ชื่อแผนก ของพนักงานที่มีเงินเดือน มากกว่า 4,500 และทำงานในแผนก 'IT' หรือ 'Sales' เรียงลำดับตามเงินเดือนจากมากไปน้อย</h4>
<table border="1" cellpadding="5" cellspacing="0" style="margin: auto; text-align: center;">
    <tr>
        <th>รหัสพนักงาน</th>
        <th>ชื่อ-นามสกุลพนักงาน</th>
        <th>ชื่อตำแหน่งงาน</th>
        <th>เงินเดือน</th>
        <th>ชื่อแผนก</th>
    </tr>
    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= $row['EMPLOYEE_ID'] ?></td>
        <td><?= $row['FULL_NAME'] ?></td>
        <td><?= $row['JOB_TITLE'] ?></td>
        <td><?= $row['SALARY'] ?></td>
        <td><?= $row['DEPARTMENT_NAME'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>