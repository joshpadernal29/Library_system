<?php 
include __DIR__. '../../config/db.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Transactions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<!--NAVBAR-->
<?php include '../includes/navbar.php'; ?>

<div class="container">
    <div class="card p-3 shadow-sm mb-4 border-0">
        <h5>Issue Book</h5>
        <form action="../action/process.php" method="POST" class="row g-2">
            <div class="col-md-5">
                <select name="student_id" class="form-select" required>
                    <option value="">Select Student...</option>
                    <?php $s = mysqli_query($conn, "SELECT * FROM students"); while($r = mysqli_fetch_assoc($s)) echo "<option value='{$r['student_id']}'>{$r['name']}</option>"; ?>
                </select>
            </div>
            <div class="col-md-5">
                <select name="book_id" class="form-select" required>
                    <option value="">Select Available Book...</option>
                    <?php $b = mysqli_query($conn, "SELECT * FROM books WHERE status='Available'"); while($r = mysqli_fetch_assoc($b)) echo "<option value='{$r['book_id']}'>{$r['title']}</option>"; ?>
                </select>
            </div>
            <div class="col-md-2"><button type="submit" name="issue_book" class="btn btn-success w-100">Issue</button></div>
        </form>
    </div>

    <h4>Active Loans & History</h4>
    <div class="bg-white p-3 rounded shadow-sm">
        <table class="table">
            <thead><tr><th>Borrower</th><th>Book</th><th>Borrowed On</th><th>Returned On</th><th>Action</th></tr></thead>
            <tbody>
                <?php
                $sql = "SELECT br.*, s.name, b.title FROM borrowings br 
                JOIN students s ON br.student_id = s.student_id 
                JOIN books b ON br.book_id = b.book_id 
                ORDER BY br.borrow_id DESC";
                $res = mysqli_query($conn, $sql);
                while($row = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['borrow_date']; ?></td>
                    <td><?php echo $row['return_date'] ?? '<span class="text-danger">Pending</span>'; ?></td>
                    <td>
                        <?php if(!$row['return_date']): ?>
                            <a href="../action/process.php?return_id=<?php echo $row['borrow_id']; ?>&book_id=<?php echo $row['book_id']; ?>" class="btn btn-success btn-sm">Mark Returned</a>
                        <?php else: ?>
                            <button class="btn btn-sm btn-secondary" disabled>Returned</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>