<?php
include '../config/db.php';

// ADD BOOK
if (isset($_POST['add_book'])) {
    $stmt = mysqli_prepare($conn, "INSERT INTO books (title, author, category_id, price) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssid", $_POST['title'], $_POST['author'], $_POST['category_id'], $_POST['price']);
    mysqli_stmt_execute($stmt);
    header("Location: ../Librarian_module/index.php?book=added");
}

// DELETE BOOK
if (isset($_GET['delete'])) {
    $stmt = mysqli_prepare($conn, "DELETE FROM books WHERE book_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $_GET['delete']);
    mysqli_stmt_execute($stmt);
    header("Location: ../Librarian_module/index.php?book=deleted");
}

// REGISTER STUDENT
if (isset($_POST['add_student'])) {
    $stmt = mysqli_prepare($conn, "INSERT INTO students (name, email) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $_POST['student_name'], $_POST['student_email']);
    mysqli_stmt_execute($stmt);
    header("Location: ../Librarian_module/students.php?msg=student_added");
}

// ISSUE BOOK (Borrow)
if (isset($_POST['issue_book'])) {
    $s_id = $_POST['student_id'];
    $b_id = $_POST['book_id'];
    
    mysqli_query($conn, "INSERT INTO borrowings (student_id, book_id) VALUES ($s_id, $b_id)");
    mysqli_query($conn, "UPDATE books SET status = 'Borrowed' WHERE book_id = $b_id");
    header("Location: ../Librarian_module/borrow.php?book=issued");
}

// RETURN BOOK logic
if (isset($_GET['return_id'])) {
    $borrow_id = $_GET['return_id'];
    $book_id = $_GET['book_id'];
    $today = date('Y-m-d');

    mysqli_query($conn, "UPDATE borrowings SET return_date = '$today' WHERE borrow_id = $borrow_id");
    mysqli_query($conn, "UPDATE books SET status = 'Available' WHERE book_id = $book_id");
    header("Location: ../Librarian_module/borrow.php?book=returned");
}

// UPDATE BOOK LOGIC
if (isset($_POST['update_book'])) {
    $id = $_POST['book_id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $cat_id = $_POST['category_id'];
    $price = $_POST['price'];

    $stmt = mysqli_prepare($conn, "UPDATE books SET title=?, author=?, category_id=?, price=? WHERE book_id=?");
    mysqli_stmt_bind_param($stmt, "ssidi", $title, $author, $cat_id, $price, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: ../Librarian_module/index.php?book_info=updated");
    }
    mysqli_stmt_close($stmt);
}