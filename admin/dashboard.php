<?php
include('../config/db.php');
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: #fff;
            padding: 20px 30px;
            font-size: 22px;
            font-weight: 600;
        }

        /* Layout */
        .container {
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            background: #111827;
            min-height: calc(100vh - 70px);
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            padding: 14px 20px;
            color: #c7c9d3;
            text-decoration: none;
            font-size: 15px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #1f2937;
            color: #fff;
        }

        .sidebar a.logout {
            color: #f87171;
        }

        /* Main Content */
        .main {
            flex: 1;
            padding: 30px;
        }

        .main h2 {
            margin-bottom: 25px;
            color: #111827;
        }

        /* Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: #fff;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            margin: 0;
            font-size: 18px;
            color: #374151;
        }

        .card p {
            margin-top: 10px;
            font-size: 14px;
            color: #6b7280;
        }

        .card a {
            display: inline-block;
            margin-top: 15px;
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }

        .card a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="header">
        Admin Dashboard
    </div>

    
    <div class="container">

       
        <div class="sidebar">
            <a href="../employees/list.php">👥 Employees</a>
            <a href="../attendance/mark.php">🕒 Attendance</a>
            <a href="../salary/generate.php">💰 Generate salary</a>
              <a href="../salary/report.php">💰 Salary Report</a>
            <a href="../auth/logout.php" class="logout">🚪 Logout</a>
        </div>

        
        <div class="main">
            <h2>Welcome, Admin 👋</h2>

            <div class="cards">
                <div class="card">
                    <h3>Employees</h3>
                    <p>Manage employee records, add, edit, and delete employees.</p>
                    <a href="../employees/list.php">View Employees →</a>
                </div>

                <div class="card">
                    <h3>Attendance</h3>
                    <p>Track daily attendance and maintain employee presence.</p>
                    <a href="../attendance/mark.php">Mark Attendance →</a>
                </div>

                <div class="card">
                    <h3>Generate Salary</h3>
                    <p>Generate salary reports .</p>
                    <a href="../salary/generate.php">Genearte Report →</a>
                </div>
                <div class="card">
                    <h3>Salary</h3>
                    <p>Generate salary reports and payroll information.</p>
                    <a href="../salary/report.php">View Report →</a>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
