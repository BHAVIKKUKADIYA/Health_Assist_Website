<?php
include 'includes/auth.php';
include 'includes/db.php';

// Summary counts
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$totalAppointments = $conn->query("SELECT COUNT(*) FROM appointments")->fetch_row()[0];
$totalFeedback = $conn->query("SELECT COUNT(*) FROM feedback")->fetch_row()[0];


// Appointment status counts
$approved = $conn->query("SELECT COUNT(*) FROM appointments WHERE status='Approved'")->fetch_row()[0];
$pending = $conn->query("SELECT COUNT(*) FROM appointments WHERE status='Pending'")->fetch_row()[0];
$rejected = $conn->query("SELECT COUNT(*) FROM appointments WHERE status='Rejected'")->fetch_row()[0];

// Appointments per doctor (for chart)
$doctorData = $conn->query("SELECT doctor_name, COUNT(*) AS count FROM appointments GROUP BY doctor_name");
$doctorLabels = [];
$doctorCounts = [];
while ($row = $doctorData->fetch_assoc()) {
    $doctorLabels[] = $row['doctor_name'];
    $doctorCounts[] = $row['count'];
}

// Full appointment data for export table
$appointmentRows = $conn->query("SELECT doctor_name, appointment_date, status FROM appointments ORDER BY appointment_date DESC");
?>

<?php include 'includes/header.php'; ?>

<!-- DataTables Export -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

<style>
    .dashboard-card {
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: transform 0.2s ease;
    }
    .dashboard-card:hover {
        transform: scale(1.02);
    }
    .dashboard-title {
        font-weight: 600;
        color: #c2185b;
        text-align: center;
        margin-bottom: 30px;
    }
    .chart-container {
        background: #fff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 40px;
    }

/* ✅ Search bar styling */
.dataTables_filter {
    margin-bottom: 15px;
    padding: 10px;
    background-color: #f8f9fa;
    
    border-radius: 8px;
}
.dataTables_filter label {
    font-weight: 500;
    color: #333;
}
.dataTables_filter input {
    border-radius: 6px;
    border: 1px solid #ccc;
    padding: 6px 12px;
    margin-left: 10px;
    outline: none;
    transition: border-color 0.2s ease;
}
.dataTables_filter input:focus {
    border-color: #c2185b;
}

/* ✅ Dropdown styling */
.dataTables_length label {
    font-weight: 500;
    color: #333;
}
.dataTables_length select {
    border-radius: 6px;
    border: 1px solid #ccc;
    padding: 6px 12px;
    outline: none;
    margin-left: 10px;
    transition: border-color 0.2s ease;
}
.dataTables_length select:focus {
    border-color: #c2185b;
}

/* ✅ Pagination styling */
.dataTables_paginate .pagination {
    justify-content: center;
    margin-top: 20px;
}
.dataTables_paginate .page-item .page-link {
    border-radius: 6px;
    margin: 0 3px;
    color: #c2185b;
    border: 1px solid #c2185b;
    transition: all 0.2s ease;
    padding: 6px 12px;
}
.dataTables_paginate .page-item .page-link:hover {
    background-color: #ffe6f0;
    color: #c2185b;
}
.dataTables_paginate .page-item.active .page-link {
    background-color: #c2185b;
    color: #fff;
    border-color: #c2185b;
}


/* ✅ Table row hover effect */
table.dataTable tbody tr:hover {
    background-color: #f9f9f9;
}

</style>

<div class="container py-4">
    <h4 class="dashboard-title">Admin Dashboard</h4>

    <!-- Summary Cards -->
    <div class="row g-4 justify-content-center">
        <div class="col-6 col-md-3">
            <div class="card dashboard-card text-center border-pink">
                <div class="card-body">
                    <div class="text-muted small">Total Users</div>
                    <h5 class="text-pink"><?= $totalUsers ?></h5>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card dashboard-card text-center border-success">
                <div class="card-body">
                    <div class="text-muted small">Appointments</div>
                    <h5 class="text-success"><?= $totalAppointments ?></h5>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
    <div class="card dashboard-card text-center border-warning">
        <div class="card-body">
            <div class="text-muted small">Feedback</div>
            <h5 class="text-warning"><?= $totalFeedback ?></h5>
        </div>
    </div>
</div>

    </div>

    <!-- Charts -->
    <div class="row mt-5 g-4">
        <div class="col-md-6">
            <div class="chart-container">
                <h6 class="text-center text-muted mb-3">Appointment Status</h6>
                <canvas id="statusChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-container">
                <h6 class="text-center text-muted mb-3">Appointments per Doctor</h6>
                <canvas id="doctorChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Export Table -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="chart-container">
                <h6 class="text-center text-muted mb-3">Export Appointment Data</h6>

                <!-- Export Buttons -->
                <div class="d-flex justify-content-end mb-3" id="exportButtons"></div>

                <div class="table-responsive">
                    <table id="appointmentTable" class="table table-bordered table-hover align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Doctor Name</th>
                                <th>Appointment Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $appointmentRows->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                                    <td><?= date('d M Y, h:i A', strtotime($row['appointment_date'])) ?></td>
                                    <td><?= htmlspecialchars($row['status']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Approved', 'Pending', 'Rejected'],
        datasets: [{
            data: [<?= $approved ?>, <?= $pending ?>, <?= $rejected ?>],
            backgroundColor: ['#28a745', '#ffc107', '#dc3545']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});

new Chart(document.getElementById('doctorChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($doctorLabels) ?>,
        datasets: [{
            label: 'Appointments',
            data: <?= json_encode($doctorCounts) ?>,
            backgroundColor: '#c2185b'
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});

$(document).ready(function () {
    const table = $('#appointmentTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Export to Excel',
                className: 'btn btn-success me-2'
            },
            {
                extend: 'pdfHtml5',
                text: 'Export to PDF',
                className: 'btn btn-danger'
            }
        ],
        paging: true,
        searching: true,
        info: true,
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50, 100]
    });

    table.buttons().container().appendTo('#exportButtons');
});
</script>

