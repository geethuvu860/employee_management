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
    <title>Add Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Add Employee</h4>
                </div>

                <div class="card-body">

                    <form method="post" enctype="multipart/form-data">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Designation</label>
                                <select name="designation_id" class="form-select" required>
                                    <option value="">Select Designation</option>
                                    <?php
                                    $d = mysqli_query($conn,"SELECT * FROM designations");
                                    while($row=mysqli_fetch_assoc($d)){
                                        echo "<option value='{$row['id']}'>{$row['title']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Department</label>
                                <select name="department_id" class="form-select" required>
                                    <option value="">Select Department</option>
                                    <?php
                                    $dp = mysqli_query($conn,"SELECT * FROM departments");
                                    while($row=mysqli_fetch_assoc($dp)){
                                        echo "<option value='{$row['id']}'>{$row['name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Photo</label>
                            <input type="file" name="photo" class="form-control">
                        </div>

                        <div class="text-center">
                            <button type="submit" name="save" class="btn btn-success px-4">
                                Save Employee
                            </button>
                            <a href="list.php" class="btn btn-secondary px-4">
                                Cancel
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>

<?php
if(isset($_POST['save'])){

    $photo = $_FILES['photo']['name'];

    if($photo){
        move_uploaded_file($_FILES['photo']['tmp_name'], "../uploads/".$photo);
    }

    mysqli_query($conn,"
        INSERT INTO employees
        (name,address,phone,email,designation_id,department_id,photo)
        VALUES
        (
            '{$_POST['name']}',
            '{$_POST['address']}',
            '{$_POST['phone']}',
            '{$_POST['email']}',
            '{$_POST['designation_id']}',
            '{$_POST['department_id']}',
            '$photo'
        )
    ") or die(mysqli_error($conn));

    header("Location: list.php");
}
?>
