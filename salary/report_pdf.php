<?php
include('../config/db.php');
require('../pdf/tcpdf.php');

$pdf=new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica','',10);

$html="<h3>Salary Report</h3><table border='1'>
<tr><th>Name</th><th>Month</th><th>Salary</th></tr>";

$q=mysqli_query($conn,"SELECT e.name,s.month,s.salary_amount FROM salaries s
JOIN employees e ON s.employee_id=e.id");

while($r=mysqli_fetch_assoc($q)){
$html.="<tr>
<td>{$r['name']}</td>
<td>{$r['month']}</td>
<td>{$r['salary_amount']}</td>
</tr>";
}
$html.="</table>";

$pdf->writeHTML($html);
$pdf->Output("salary.pdf","D");
