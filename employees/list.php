<?php include('../config/db.php'); ?>

<style>
.page-container{
    padding:30px;
    font-family:'Segoe UI', Tahoma, sans-serif;
    background:#f4f6f9;
    min-height:100vh;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.header h2{
    margin:0;
    color:#111827;
}

.add-btn{
    background:#4f46e5;
    color:#fff;
    padding:10px 18px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.add-btn:hover{
    background:#4338ca;
}

.table-card{
    background:#fff;
    border-radius:14px;
    box-shadow:0 15px 30px rgba(0,0,0,0.1);
    overflow:hidden;
}

table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:#111827;
    color:#fff;
}

th, td{
    padding:14px 16px;
    text-align:left;
}

tbody tr:nth-child(even){
    background:#f9fafb;
}

tbody tr:hover{
    background:#eef2ff;
}

.action a{
    text-decoration:none;
    font-weight:600;
    margin-right:10px;
}

.edit{
    color:#4f46e5;
}

.delete{
    color:#ef4444;
}
</style>

<div class="page-container">

    <div class="header">
        <h2>Employees</h2>
        <a href="add.php" class="add-btn">+ Add Employee</a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $q = mysqli_query($conn, "
            SELECT 
                e.id,
                e.name,
                d.name AS dept
            FROM employees e
            LEFT JOIN departments d ON e.department_id = d.id
            ");

            if(mysqli_num_rows($q) > 0){
                while($r = mysqli_fetch_assoc($q)){
                    echo "<tr>
                        <td>{$r['name']}</td>
                        <td>".($r['dept'] ?? 'Not Assigned')."</td>
                        <td class='action'>
                            <a href='edit.php?id={$r['id']}' class='edit'>Edit</a>
                            <a href='delete.php?id={$r['id']}' class='delete'
                               onclick=\"return confirm('Are you sure?')\">Delete</a>
                        </td>
                    </tr>";
                }
            }else{
                echo "<tr>
                        <td colspan='3' style='text-align:center;padding:20px;'>
                            No employees found
                        </td>
                      </tr>";
            }
            ?>

            </tbody>
        </table>
    </div>

</div>
