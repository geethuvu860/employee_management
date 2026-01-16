<?php
include('../config/db.php');

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];
$emp = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM employees WHERE id=$id"));
?>

<form method="post" enctype="multipart/form-data">
    <h3>Edit Employee</h3>

    Name: <input type="text" name="name" value="<?= $emp['name'] ?>" required><br><br>
    Address: <textarea name="address"><?= $emp['address'] ?></textarea><br><br>
    Phone: <input type="text" name="phone" value="<?= $emp['phone'] ?>"><br><br>
    Email: <input type="email" name="email" value="<?= $emp['email'] ?>"><br><br>

    Designation:
    <select name="designation_id">
        <?php
        $d=mysqli_query($conn,"SELECT * FROM designations");
        while($r=mysqli_fetch_assoc($d)){
            $sel = ($r['id']==$emp['designation_id'])?'selected':'';
            echo "<option value='{$r['id']}' $sel>{$r['title']}</option>";
        }
        ?>
    </select><br><br>

    Department:
    <select name="department_id">
        <?php
        $dp=mysqli_query($conn,"SELECT * FROM departments");
        while($r=mysqli_fetch_assoc($dp)){
            $sel = ($r['id']==$emp['department_id'])?'selected':'';
            echo "<option value='{$r['id']}' $sel>{$r['name']}</option>";
        }
        ?>
    </select><br><br>

    Photo: <input type="file" name="photo"><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){
    $photo = $emp['photo'];

    if($_FILES['photo']['name']){
        $photo = $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], "../uploads/".$photo);
    }

    mysqli_query($conn,"
    UPDATE employees SET
        name='$_POST[name]',
        address='$_POST[address]',
        phone='$_POST[phone]',
        email='$_POST[email]',
        designation_id='$_POST[designation_id]',
        department_id='$_POST[department_id]',
        photo='$photo'
    WHERE id=$id
    ") or die(mysqli_error($conn));

    header("Location: list.php");
}
?>
