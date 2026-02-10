<?php
$sql = $conn_company->query("SELECT Super_ssn, COUNT(*) AS COUNTED FROM EMPLOYEE WHERE Super_ssn IS NOT NULL GROUP BY Super_ssn HAVING COUNT(*) > 3 ORDER BY 2 DESC, 1 ASC;");
?>

<h4 style="max-width: 1080px;">CH5-SFWG - 4. จงแสดงคอลัมน์ รหัสหัวหน้าพนักงาน และ จำนวนลูกน้อง เฉพาะรหัสหัวหน้าพนักงานที่มีจำนวนลูกน้องมากกว่า 3 คน พร้อมทั้งให้เรียงลำดับตามจำนวนลูกน้องจากมากไปหาน้อย ต่อด้วยรหัสหัวหน้าพนักงานจาก น้อยไปหามาก</h4>
<table border="1" cellpadding="5" cellspacing="0" style="margin: auto; text-align: center;">
    <tr>
        <th>รหัสหัวหน้าพนักงาน</th>
        <th>จำนวนลูกน้อง</th>
    </tr>
    <?php
        $rows = $sql->fetchAll(PDO::FETCH_ASSOC);  
        $row_count = count($rows);
        if ($row_count <= 0) {
            echo "<tr><td colspan='2'>ไม่มีข้อมูล</td></tr>";
        } else {
            foreach ($rows as $row) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['Super_ssn']) . "</td>";
                echo "<td>" . htmlspecialchars($row['COUNTED']) . "</td>";
                echo "</tr>";
            }
        }
    ?>
</table>