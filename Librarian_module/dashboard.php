<?php 
include __DIR__. '../../config/db.php'; 

// 1. DATA AGGREGATION (PHP Logic)
$total_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM books"))['total'] ?? 0;
$active_loans = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM borrowings WHERE return_date IS NULL"))['total'] ?? 0;
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students"))['total'] ?? 0;
$total_value = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(price) as total FROM books"))['total'] ?? 0;

// 2. PIE CHART DATA (Category Distribution)
$pie_query = mysqli_query($conn, "SELECT c.category_name, COUNT(b.book_id) as total 
                                 FROM categories c 
                                 LEFT JOIN books b ON c.category_id = b.category_id 
                                 GROUP BY c.category_name");
$pie_data = [["Category", "Count"]];
while($row = mysqli_fetch_assoc($pie_query)) {
    $pie_data[] = [$row['category_name'], (int)$row['total']];
}

// 3. LINE GRAPH DATA (Borrowing Trends - Last 7 Days)
$line_query = mysqli_query($conn, "SELECT DATE(borrow_date) as day, COUNT(*) as total 
                                  FROM borrowings 
                                  WHERE borrow_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                                  GROUP BY DATE(borrow_date) 
                                  ORDER BY day ASC");
$line_data = [["Day", "Borrows"]];
while($row = mysqli_fetch_assoc($line_query)) {
    $line_data[] = [date('M d', strtotime($row['day'])), (int)$row['total']];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Librarian Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    
    <style>
        :root {
            --uc-blue: #0d6efd;
            --uc-yellow: #ffc107;
            --uc-green: #198754;
            --uc-dark: #212529;
        }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        /* Card Hover & Entry Animations */
        .stat-card {
            transition: all 0.3s cubic-bezier(.25,.8,.25,1);
            border-radius: 15px;
            border: none;
            background: #fff;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        }

        /* Border Accents */
        .border-blue { border-left: 5px solid var(--uc-blue) !important; }
        .border-yellow { border-left: 5px solid var(--uc-yellow) !important; }
        .border-green { border-left: 5px solid var(--uc-green) !important; }
        .border-dark { border-left: 5px solid var(--uc-dark) !important; }

        .dashboard-container {
            animation: fadeInPage 0.8s ease-out;
        }

        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .chart-card { min-height: 450px; }
    </style>

    <script type="text/javascript">
      google.charts.load('current', {'packages':['corechart']});
      google.charts.setOnLoadCallback(drawCharts);

      function drawCharts() {
        // PIE CHART
        var pieData = google.visualization.arrayToDataTable(<?php echo json_encode($pie_data); ?>);
        var pieOptions = {
          pieHole: 0.4,
          colors: ['#0d6efd', '#6610f2', '#6f42c1', '#d63384', '#dc3545', '#fd7e14'],
          chartArea: {width: '90%', height: '80%'},
          legend: {position: 'bottom', textStyle: {fontSize: 12}},
          animation: { startup: true, duration: 1000, easing: 'out' }
        };
        var pieChart = new google.visualization.PieChart(document.getElementById('pie_chart_div'));
        pieChart.draw(pieData, pieOptions);

        // LINE GRAPH
        var lineData = google.visualization.arrayToDataTable(<?php echo json_encode($line_data); ?>);
        var lineOptions = {
          curveType: 'function',
          legend: { position: 'bottom' },
          hAxis: { gridlines: {color: 'transparent'} },
          vAxis: { minValue: 0, gridlines: {count: 5} },
          colors: ['#198754'],
          chartArea: {width: '85%', height: '70%'},
          animation: { startup: true, duration: 1500, easing: 'out' }
        };
        var lineChart = new google.visualization.LineChart(document.getElementById('line_chart_div'));
        lineChart.draw(lineData, lineOptions);
      }
    </script>
</head>
<body class="bg-light">
<!--NAVBAR-->
<?php include '../includes/navbar.php'; ?>

<div class="container dashboard-container pb-5">
    <div class="mb-4">
        <h3 class="fw-bold text-dark">Welcome to Librarian Dashboard</h3>
        <p class="text-muted">Track status of Books, students, and current borrows</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card shadow-sm p-4 border-blue">
                <small class="text-muted text-uppercase fw-bold ls-1">Total Books</small>
                <h2 class="fw-bold mb-0 mt-2 counter" data-target="<?php echo (int)$total_books; ?>">0</h2>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card shadow-sm p-4 border-yellow">
                <small class="text-muted text-uppercase fw-bold ls-1">Active Loans</small>
                <h2 class="fw-bold mb-0 mt-2 text-warning counter" data-target="<?php echo (int)$active_loans; ?>">0</h2>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card shadow-sm p-4 border-green">
                <small class="text-muted text-uppercase fw-bold ls-1">Students</small>
                <h2 class="fw-bold mb-0 mt-2 text-success counter" data-target="<?php echo (int)$total_students; ?>">0</h2>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card shadow-sm p-4 border-dark">
                <small class="text-muted text-uppercase fw-bold ls-1">Net Value</small>
                <h2 class="fw-bold mb-0 mt-2">₱<span class="counter" data-is-currency="true" data-target="<?php echo (float)$total_value; ?>">0</span></h2>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-5 mb-4">
            <div class="card stat-card chart-card shadow-sm">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="fw-bold mb-0">Inventory Distribution</h6>
                </div>
                <div class="card-body">
                    <div id="pie_chart_div" style="width: 100%; height: 350px;"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-7 mb-4">
            <div class="card stat-card chart-card shadow-sm">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="fw-bold mb-0">Borrowing Trends (Last 7 Days)</h6>
                </div>
                <div class="card-body">
                    <div id="line_chart_div" style="width: 100%; height: 350px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll('.counter');
    
    counters.forEach(counter => {
        const target = parseFloat(counter.getAttribute('data-target')) || 0;
        const isCurrency = counter.getAttribute('data-is-currency') === 'true';
        const duration = 2000; // 2 seconds
        const startTime = performance.now();

        const animate = (currentTime) => {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);

            // EaseOut Power 4
            const easeProgress = 1 - Math.pow(1 - progress, 4);
            const currentCount = easeProgress * target;

            if (isCurrency) {
                counter.innerText = currentCount.toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            } else {
                counter.innerText = Math.floor(currentCount).toLocaleString();
            }

            if (progress < 1) {
                requestAnimationFrame(animate);
            } else {
                // Final hard-set to ensure accuracy
                counter.innerText = isCurrency ? 
                    target.toLocaleString(undefined, {minimumFractionDigits: 2}) : 
                    target.toLocaleString();
            }
        };

        requestAnimationFrame(animate);
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>