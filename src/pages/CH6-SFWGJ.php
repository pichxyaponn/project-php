<?php
$sql = "SELECT 
            d.DEPARTMENT_NAME, 
            e.LAST_NAME, 
            ROUND(DATEDIFF(CURDATE(), e.HIRE_DATE) / 7) AS `Weeks_Worked`
        FROM EMPLOYEES e
        JOIN DEPARTMENTS d ON e.DEPARTMENT_ID = d.DEPARTMENT_ID
        ORDER BY `Weeks_Worked` DESC, d.DEPARTMENT_NAME ASC, e.LAST_NAME ASC;";
$stmt = $conn_hr->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h4 style="max-width: 1080px;">CH6-SFWGJ - 5.จงแสดงคอลัมน์ ชื่อแผนก นามสกุลพนักงาน และจำนวนสัปดาห์ที่ทำงานมาจนถึง วันปัจจุบัน และเรียงลำดับตามจำนวนสัปดาห์ จากมากไปหาน้อย ต่อด้วยชื่อแผนกและนามสกุลพนักงาน</h4>
<table border="1" cellpadding="5" cellspacing="0" style="margin: auto; text-align: center;">
    <tr>
        <th>ชื่อแผนก</th>
        <th>นามสกุลพนักงาน</th>
        <th>จำนวนสัปดาห์ที่ทำงาน</th>
    </tr>
    <?php
        $row_count = count($rows);
        if ($row_count <= 0) {
            echo "<tr><td colspan='3'>ไม่มีข้อมูล</td></tr>";
        } else {
            foreach ($rows as $row) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['DEPARTMENT_NAME']) . "</td>";
                echo "<td>" . htmlspecialchars($row['LAST_NAME']) . "</td>";
                echo "<td>" . htmlspecialchars($row["Weeks_Worked"]) . "</td>";
                echo "</tr>";
            }
        }
    ?>
</table>