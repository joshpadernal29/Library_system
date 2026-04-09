<?php $activePage = basename($_SERVER['PHP_SELF']); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php text-warning">LIBRARY SYSTEM</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($activePage == 'dashboard.php') ? 'active border-bottom border-warning' : ''; ?>" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($activePage == 'index.php') ? 'active border-bottom border-warning' : ''; ?>" href="index.php">Inventory</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($activePage == 'students.php') ? 'active border-bottom border-warning' : ''; ?>" href="students.php">Students</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($activePage == 'borrow.php') ? 'active border-bottom border-warning' : ''; ?>" href="borrow.php">Transactions</a>
                </li>
            </ul>
        </div>
    </div>
</nav>