<?php
include('../config/db.php');

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}
?>

<h3>Salary Report</h3>

<form method="get">
    From: <input type="date" name="from">
    To: <input type="date" name="to">
    <button>Search</button>
    <a href="report_pdf.php" target="_blank">Export PDF</a>
</form>

<br>

<table border="1" cellpadding="8">
<tr>
    <th>Employee</th>
    <th>Department</th>
    <th>Month</th>
    <th>Present Days</th>
    <th>Salary</th>
</tr>

<?php
$sql = "
SELECT 
    e.name AS employee,
    d.name AS department,
    s.month,
    s.present_days,
    s.salary_amount
FROM salaries s
LEFT JOIN employees e ON s.employee_id = e.id
LEFT JOIN departments d ON e.department_id = d.id
WHERE 1
";

if(!empty($_GET['from']) && !empty($_GET['to'])){
    $sql .= " AND s.created_at BETWEEN '{$_GET['from']}' AND '{$_GET['to']}'";
}

$q = mysqli_query($conn,$sql) or die(mysqli_error($conn));

if(mysqli_num_rows($q) > 0){
    while($r = mysqli_fetch_assoc($q)){
        echo "<tr>
            <td>{$r['employee']}</td>
            <td>{$r['department']}</td>
            <td>{$r['month']}</td>
            <td>{$r['present_days']}</td>
            <td>{$r['salary_amount']}</td>
        </tr>";
    }
}else{
    echo "<tr><td colspan='5'>No salary records found</td></tr>";
}
?>
</table>
