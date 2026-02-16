<h4 style="max-width: 1080px;">CH6-SFWGJ - สามตาราง 1: จงแสดงคอลัมน์ รหัสพนักงาน, ชื่อ-นามสกุลพนักงาน ต่อกัน, อีเมล ตามด้วย "@nawa.com", ชื่อแผนก และชื่อเมืองกับรัฐต่อกัน คั่นด้วย ', ' ของพนักงานที่ทำงานอยู่ในเมือง 'Toronto' หรือ 'Oxford' และเรียงลำดับตามชื่อแผนกจาก A-Z</h4>
<table border="1" cellpadding="5" cellspacing="0" style="margin: auto; text-align: center;">
    <tr>
        <th>รหัสพนักงาน</th>
        <th>ชื่อ-นามสกุลพนักงาน</th>
        <th>อีเมล</th>
        <th>ชื่อแผนก</th>
        <th>ชื่อเมือง</th>
    </tr>
    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= $row['EMPLOYEE_ID'] ?></td>
        <td><?= $row['FULL_NAME'] ?></td>
        <td><?= $row['EMAIL'] ?></td>
        <td><?= $row['DEPARTMENT_NAME'] ?></td>
        <td><?= $row['LOCATION'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
