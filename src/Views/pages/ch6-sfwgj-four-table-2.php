<h4 style="max-width: 1080px;">CH6-SFWGJ - สี่ตาราง 2: จงแสดงคอลัมน์ รหัสพนักงาน, ชื่อ-นามสกุลพนักงาน ต่อกัน, ชื่อตำแหน่งงาน, ชื่อแผนก และ ชื่อเมือง ของพนักงานที่มีตำแหน่งงานที่มีคำว่า 'Manager' และไม่ได้ประจำอยู่ที่เมือง 'Seattle' เรียงลำดับตามชื่อเมือง และต่อด้วยชื่อตำแหน่งงาน</h4>
<table border="1" cellpadding="5" cellspacing="0" style="margin: auto; text-align: center;">
    <tr>
        <th>รหัสพนักงาน</th>
        <th>ชื่อ-นามสกุลพนักงาน</th>
        <th>ชื่อตำแหน่งงาน</th>
        <th>ชื่อแผนก</th>
        <th>ชื่อเมือง</th>
    </tr>
    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= $row['EMPLOYEE_ID'] ?></td>
        <td><?= $row['FULL_NAME'] ?></td>
        <td><?= $row['JOB_TITLE'] ?></td>
        <td><?= $row['DEPARTMENT_NAME'] ?></td>
        <td><?= $row['CITY'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
