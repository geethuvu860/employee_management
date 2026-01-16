<?php
// session_start();
include('../config/db.php');

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Generate Salary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-lg">
                <div class="card-header bg-success text-white text-center">
                    <h4>Generate Salary</h4>
                </div>

                <div class="card-body">

                    <form method="post">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Employee</label>
                            <select name="employee_id" class="form-select" required>
                                <option value="">Select Employee</option>
                                <?php
                                $emp = mysqli_query($conn,"SELECT id,name FROM employees");
                                while($e = mysqli_fetch_assoc($emp)){
                                    echo "<option value='{$e['id']}'>{$e['name']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Month</label>
                            <input type="month" name="month" class="form-control" required>
                        </div>

                        <div class="text-center">
                            <button type="submit" name="generate" class="btn btn-success px-4">
                                Generate Salary
                            </button>
                            <a href="../dashboard.php" class="btn btn-secondary px-4">
                                Back
                            </a>
                        </div>

                    </form>

                    <?php
                    if(isset($_POST['generate'])){

                        $employee_id = $_POST['employee_id'];
                        $month       = $_POST['month'];
                        $total_days  = 30;

                       
                        $att = mysqli_query($conn,"
                            SELECT COUNT(*) AS present_days 
                            FROM attendance 
                            WHERE employee_id = $employee_id 
                            AND status = 'Present'
                        ");
                        $attendance = mysqli_fetch_assoc($att);
                        $present_days = $attendance['present_days'];

                        $sal = mysqli_query($conn,"
                            SELECT d.basic_salary 
                            FROM employees e 
                            JOIN designations d ON e.designation_id = d.id 
                            WHERE e.id = $employee_id
                        ");
                        $salary = mysqli_fetch_assoc($sal);

                        if(!$salary){
                            echo "<div class='alert alert-danger mt-3'>
                                    Designation salary not found
                                  </div>";
                        } else {

                            $per_day_salary = $salary['basic_salary'] / $total_days;
                            $final_salary   = $present_days * $per_day_salary;

                            $insert = mysqli_query($conn,"
                                INSERT INTO salaries
                                (employee_id, month, total_days, present_days, salary_amount)
                                VALUES
                                ($employee_id, '$month', $total_days, $present_days, $final_salary)
                            ");

                            if($insert){
                                echo "<div class='alert alert-success mt-3 text-center'>
                                        Salary generated successfully
                                      </div>";
                            } else {
                                echo "<div class='alert alert-danger mt-3'>
                                        Error: ".mysqli_error($conn)."
                                      </div>";
                            }
                        }
                    }
                    ?>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
