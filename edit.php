<?php
include "config.php";
try {
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']); // security

        // Fetch existing row
        $sql = "SELECT * FROM `login` WHERE id=$id";
        $result = mysqli_query($con, $sql);
        $row = mysqli_fetch_assoc($result);

        if (isset($_POST['edit'])) {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $confirmpassword = $_POST['confirmpassword'];
            $rule = $_POST['rule'];
            if ($password !== $confirmpassword) {
                echo "Passwords do not match.";
            } else {
                // If password empty → keep old one
                if (empty($password)) {
                    $hashed_password = $row['password'];
                } else {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                }

                $sql = "UPDATE `login` 
                        SET name='$name', email='$email', password='$hashed_password',rule='$rule'
                        WHERE id=$id";

                $update = mysqli_query($con, $sql);

                if ($update) {
                    header("Location: list.php");
                    exit();
                } else {
                    echo "Update query error: " . mysqli_error($con);
                }
            }
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container px-5">
    <div class="form-register mt-5 d-flex justify-content-center">
        <form action="edit.php?id=<?= $id ?>" method="post" class="form-group border px-5 w-50">
            <div class="my-3 d-flex justify-content-center">
                <img width="100" height="100" src="monkey.jpg" style="border-radius: 50%;" alt="">
            </div>
            <input class="form-control rounded-0 my-3" 
                   placeholder="Enter name" 
                   value="<?= htmlspecialchars($row['name']) ?>" 
                   type="text" name="name">

            <input class="form-control rounded-0 my-3" 
                   placeholder="Enter email" 
                   value="<?= htmlspecialchars($row['email']) ?>" 
                   type="email" name="email">

            <input class="form-control rounded-0 my-3" 
                   placeholder="Enter new password (leave blank to keep old)" 
                   type="password" name="password">

            <input class="form-control rounded-0 my-3" 
                   placeholder="Confirm new password" 
                   type="password" name="confirmpassword">
            <select class="form-control rounded-0 my-3" name="rule">
                <option value="user" <?= ($row['rule'] == 'user') ? 'selected' : '' ?>>User</option>
                <option value="admin" <?= ($row['rule'] == 'admin') ? 'selected' : '' ?>>Admin</option>
            </select>

            <div class="d-flex justify-content-between">
                <a href="list.php" class="btn btn-danger">Cancel</a>
                <button class="btn btn-warning" name="edit" type="submit">Update</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
