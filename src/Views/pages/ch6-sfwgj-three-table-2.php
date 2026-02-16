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
