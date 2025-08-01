<?php include("includes/header.php");

// Query counts
$totalAppointments = $conn->query("SELECT COUNT(*) AS total FROM appointments")->fetch_assoc()['total'];
$approved = $conn->query("SELECT COUNT(*) AS total FROM appointments WHERE status='Approved'")->fetch_assoc()['total'];
$pending = $conn->query("SELECT COUNT(*) AS total FROM appointments WHERE status='Pending'")->fetch_assoc()['total'];
$rejected = $conn->query("SELECT COUNT(*) AS total FROM appointments WHERE status='Rejected'")->fetch_assoc()['total'];

// Query status chart data
$statusLabels = $statusData = [];
$result1 = $conn->query("SELECT status, COUNT(*) as cnt FROM appointments GROUP BY status");
while ($row = $result1->fetch_assoc()) {
    $statusLabels[] = $row['status'];
    $statusData[] = (int)$row['cnt'];
}

// Query type chart data
$typeLabels = $typeData = [];
$result2 = $conn->query("SELECT type, COUNT(*) as cnt FROM appointments GROUP BY type");
while ($row = $result2->fetch_assoc()) {
    $typeLabels[] = $row['type'];
    $typeData[] = (int)$row['cnt'];
}
?>

<div class="row g-4 text-white">
    <div class="col-md-3">
        <div class="card bg-primary text-center">
            <div class="card-body">
                <h6 class="mb-1">Total Appointments</h6>
                <h2 class="mb-0"><?= $totalAppointments ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-center">
            <div class="card-body">
                <h6 class="mb-1">Approved</h6>
                <h2 class="mb-0"><?= $approved ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-center text-dark">
            <div class="card-body">
                <h6 class="mb-1">Pending</h6>
                <h2 class="mb-0"><?= $pending ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-center">
            <div class="card-body">
                <h6 class="mb-1">Rejected</h6>
                <h2 class="mb-0"><?= $rejected ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Chart Section -->
<div class="row mt-5">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header"><strong>Appointment Status Distribution</strong></div>
            <div class="card-body">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header"><strong>Appointment Type Distribution</strong></div>
            <div class="card-body">
                <canvas id="typeChart"></canvas>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>
