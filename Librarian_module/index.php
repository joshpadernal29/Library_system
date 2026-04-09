<?php 
include __DIR__. '../../config/db.php'; 

// --- Pagination Logic ---
$limit = 5; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$total_res = mysqli_query($conn, "SELECT COUNT(*) as id FROM books");
$total_books = mysqli_fetch_assoc($total_res)['id'];
$total_pages = ceil($total_books / $limit);

$query = "SELECT b.*, c.category_name FROM books b 
          JOIN categories c ON b.category_id = c.category_id 
          ORDER BY b.book_id DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .btn-xs { padding: 0.25rem 0.5rem; font-size: 0.75rem; }
        .table-card { min-height: 460px; display: flex; flex-direction: column; justify-content: space-between; }
        .pagination { margin-bottom: 0; }
    </style>
</head>
<body class="bg-light">
<!--NAVBAR-->
<?php include '../includes/navbar.php'; ?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Library Inventory</h3>
            <small class="text-muted">Page <?php echo $page; ?> of <?php echo $total_pages; ?> (Total: <?php echo $total_books; ?>)</small>
        </div>
        <button type="button" class="btn btn-primary btn-sm shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#addBookModal">
            + Add New Book
        </button>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 table-card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-dark text-white">
                                <tr class="small">
                                    <th class="ps-3">Title & Author</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold mb-0" style="font-size: 0.9rem;"><?php echo $row['title']; ?></div>
                                        <small class="text-muted"><?php echo $row['author']; ?></small>
                                    </td>
                                    <td><span class="badge bg-light text-dark border fw-normal"><?php echo $row['category_name']; ?></span></td>
                                    <td>
                                        <span class="badge <?php echo ($row['status'] == 'Available') ? 'bg-success' : 'bg-warning text-dark'; ?> rounded-pill" style="font-size: 0.7rem;">
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm" role="group">
                                            <button class="btn btn-outline-primary btn-xs edit-btn" 
                                                    data-id="<?php echo $row['book_id']; ?>"
                                                    data-title="<?php echo $row['title']; ?>"
                                                    data-author="<?php echo $row['author']; ?>"
                                                    data-cat="<?php echo $row['category_id']; ?>"
                                                    data-price="<?php echo $row['price']; ?>"
                                                    data-bs-toggle="modal" data-bs-target="#editBookModal">
                                                Edit
                                            </button>
                                            
                                            <a href="../action/process.php?delete=<?php echo $row['book_id']; ?>" 
                                            class="btn btn-outline-danger btn-xs" 
                                            onclick="return confirm('Delete this Book?')">
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-3">
                    <nav>
                        <ul class="pagination pagination-sm justify-content-center">
                            <?php for($i=1; $i<=$total_pages; $i++): ?>
                                <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                    <a class="page-link" href="index.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <!--DISTRIBUTION CARD-->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 border-0"><h6 class="mb-0 fw-bold">Distribution</h6></div>
                <div class="card-body pt-0">
                    <div class="list-group list-group-flush">
                        <?php
                        $rep_res = mysqli_query($conn, "SELECT c.category_name, COUNT(b.book_id) as total FROM categories c LEFT JOIN books b ON c.category_id = b.category_id GROUP BY c.category_name ORDER BY total DESC");
                        while($rep = mysqli_fetch_assoc($rep_res)):
                        ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 small">
                            <span><?php echo $rep['category_name']; ?></span>
                            <span class="badge bg-secondary rounded-pill"><?php echo $rep['total']; ?></span>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--ADD BOOK MODAL-->
<div class="modal fade" id="addBookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="../action/process.php" method="POST" class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add New Book</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Title</label>
                    <input type="text" name="title" class="form-control form-control-sm" placeholder="Book title" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Author</label>
                    <input type="text" name="author" class="form-control form-control-sm" placeholder="Author name" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label small fw-bold">Category</label>
                        <select name="category_id" class="form-select form-select-sm">
                            <?php 
                            $cats = mysqli_query($conn, "SELECT * FROM categories"); 
                            while($c = mysqli_fetch_assoc($cats)) echo "<option value='{$c['category_id']}'>{$c['category_name']}</option>"; 
                            ?>
                        </select>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label small fw-bold">Price</label>
                        <input type="number" name="price" class="form-control form-control-sm" step="0.01" placeholder="0.00">
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="submit" name="add_book" class="btn btn-primary btn-sm px-4">Save Book</button>
            </div>
        </form>
    </div>
</div>
<!--EDIT BOOK MODAL-->
<div class="modal fade" id="editBookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="../action/process.php" method="POST" class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Edit Book Info</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="book_id" id="edit_id">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Title</label>
                    <input type="text" name="title" id="edit_title" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Author</label>
                    <input type="text" name="author" id="edit_author" class="form-control form-control-sm" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label small fw-bold">Category</label>
                        <select name="category_id" id="edit_cat" class="form-select form-select-sm">
                            <?php 
                            mysqli_data_seek($cats, 0); // Reset category pointer
                            while($c = mysqli_fetch_assoc($cats)) echo "<option value='{$c['category_id']}'>{$c['category_name']}</option>"; 
                            ?>
                        </select>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label small fw-bold">Price</label>
                        <input type="number" name="price" id="edit_price" class="form-control form-control-sm" step="0.01">
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="submit" name="update_book" class="btn btn-primary btn-sm px-4">Update Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
// JS for handling Edit data transfer
document.querySelectorAll('.edit-btn').forEach(button => {
    button.onclick = function() {
        document.getElementById('edit_id').value = this.dataset.id;
        document.getElementById('edit_title').value = this.dataset.title;
        document.getElementById('edit_author').value = this.dataset.author;
        document.getElementById('edit_cat').value = this.dataset.cat;
        document.getElementById('edit_price').value = this.dataset.price;
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>