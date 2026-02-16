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
