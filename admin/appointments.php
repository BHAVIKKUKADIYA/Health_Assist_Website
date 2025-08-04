<?php
include 'includes/auth.php';
include 'includes/db.php';

// Join appointments with users to get Gmail dynamically
$result = $conn->query("
    SELECT a.*, u.email AS gmail
    FROM appointments a
    LEFT JOIN users u ON a.user_id = u.id
    ORDER BY a.appointment_date DESC
");
?>

<?php include 'includes/header.php'; ?>
<style>
    .page-title {
        font-weight: 600;
        color: #c2185b;
        text-align: center;
        margin-bottom: 30px;
    }
    .table-container {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .table th {
        background-color: #f8f9fa;
        color: #c2185b;
    }
    .badge-Approved {
        background-color: #28a745;
    }
    .badge-Pending {
        background-color: #ffc107;
        color: #212529;
    }
    .badge-Rejected {
        background-color: #dc3545;
    }
    .status-form select {
        padding: 4px 6px;
        font-size: 0.9rem;
        border-radius: 4px;
        border: 1px solid #ccc;
    }
</style>

<div class="container py-4">
    <h4 class="page-title">All Appointments</h4>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="text-center">
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Gmail</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['patient_name']) ?></td>
                            <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                            <td><?= date('d M Y', strtotime($row['appointment_date'])) ?></td>
                            <td><?= htmlspecialchars($row['appointment_time']) ?></td>
                            <td><?= htmlspecialchars($row['gmail']) ?></td>
                            <td class="text-center">
                                <form method="POST" action="update_status.php" class="status-form">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="Pending" <?= $row['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="Approved" <?= $row['status'] === 'Approved' ? 'selected' : '' ?>>Approved</option>
                                        <option value="Rejected" <?= $row['status'] === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
