<?php 
include __DIR__. '../../config/db.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<!--NAVBAR-->
<?php include '../includes/navbar.php'; ?>

<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5>Register Student</h5>
                <form action="../action/process.php" method="POST">
                    <input type="text" name="student_name" class="form-control mb-2" placeholder="Full Name" required>
                    <input type="email" name="student_email" class="form-control mb-2" placeholder="Email Address" required>
                    <button type="submit" name="add_student" class="btn btn-success w-100">Register</button>
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <div class="bg-white p-3 rounded shadow-sm">
                <h5>Student List</h5>
                <table class="table">
                    <thead><tr><th>ID</th><th>Name</th><th>Email</th></tr></thead>
                    <tbody>
                        <?php
                        $res = mysqli_query($conn, "SELECT * FROM students");
                        while($row = mysqli_fetch_assoc($res)) {
                            echo "<tr><td>{$row['student_id']}</td><td>{$row['name']}</td><td>{$row['email']}</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>