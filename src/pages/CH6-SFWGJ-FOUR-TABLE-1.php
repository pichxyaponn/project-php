<?php
$sql = "SELECT 
            e.EMPLOYEE_ID, 
            CONCAT(e.FIRST_NAME, ' ', e.LAST_NAME) AS FULL_NAME,
            d.DEPARTMENT_NAME, 
            l.CITY, 
            c.COUNTRY_NAME
        FROM EMPLOYEES e
        JOIN DEPARTMENTS d ON e.DEPARTMENT_ID = d.DEPARTMENT_ID
        JOIN LOCATIONS l ON d.LOCATION_ID = l.LOCATION_ID
        JOIN COUNTRIES c ON l.COUNTRY_ID = c.COUNTRY_ID
        WHERE c.COUNTRY_NAME IN ('United Kingdom', 'United States of America')
        ORDER BY c.COUNTRY_NAME ASC, l.CITY ASC";
$stmt = $conn_hr->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h4 style="max-width: 1080px;">CH6-SFWGJ - สี่ตาราง 1: จงแสดงคอลัมน์ รหัสพนักงาน, ชื่อ-นามสกุลพนักงาน ต่อกัน, ชื่อแผนก, ชื่อเมือง และ ชื่อประเทศ ของพนักงานที่ทำงานในประเทศ 'United Kingdom' หรือ 'United States of America' โดยเรียงลำดับตามชื่อประเทศ และต่อด้วยชื่อเมือง</h4>
<table border="1" cellpadding="5" cellspacing="0" style="margin: auto; text-align: center;">
    <tr>
        <th>รหัสพนักงาน</th>
        <th>ชื่อ-นามสกุลพนักงาน</th>
        <th>ชื่อแผนก</th>
        <th>ชื่อเมือง</th>
        <th>ชื่อประเทศ</th>
    </tr>
    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= $row['EMPLOYEE_ID'] ?></td>
        <td><?= $row['FULL_NAME'] ?></td>
        <td><?= $row['DEPARTMENT_NAME'] ?></td>
        <td><?= $row['CITY'] ?></td>
        <td><?= $row['COUNTRY_NAME'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>