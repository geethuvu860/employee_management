<?php include('../config/db.php'); ?>
<form method="post">
<select name="employee_id">
<?php
$r=mysqli_query($conn,"SELECT * FROM employees");
while($e=mysqli_fetch_assoc($r)){
 echo "<option value='{$e['id']}'>{$e['name']}</option>";
}
?>
</select>
<input type="date" name="date">
<select name="status">
<option>Present</option>
<option>Absent</option>
</select>
<button name="mark">Save</button>
</form>

<?php
if(isset($_POST['mark'])){
 mysqli_query($conn,"INSERT INTO attendance
 (employee_id,date,status)
 VALUES
 ('$_POST[employee_id]','$_POST[date]','$_POST[status]')");
}
?>
