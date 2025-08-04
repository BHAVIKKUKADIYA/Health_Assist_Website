<?php
include 'includes/auth.php';
include 'includes/db.php';

$result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>

<?php include 'includes/header.php'; ?>

<!-- DataTables Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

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
        overflow-x: auto;
    }
    .table th {
        background-color: #f8f9fa;
        text-align: left;
        padding: 14px;
        font-size: 0.95rem;
        border-bottom: 2px solid #dee2e6;
        color: #c2185b;
        white-space: nowrap;
    }
    .table td {
        padding: 12px;
        text-align: left;
        font-size: 0.92rem;
        border-bottom: 1px solid #e0e0e0;
        color: #333;
        white-space: nowrap;
    }
    .table tr:hover td {
        background-color: #beb0b51e;
    }
    .btn-delete {
        background-color: #dc3545;
        color: #fff;
        border: none;
        padding: 4px 10px;
        font-size: 0.8rem;
        border-radius: 4px;
        cursor: pointer;
    }

    @media (max-width: 576px) {
        .table th, .table td {
            font-size: 0.75rem;
            padding: 6px;
        }
        .modal-dialog {
            max-width: 95%;
            margin: auto;
        }
    }
</style>

<div class="container py-4">
    <h4 class="page-title">All Registered Users</h4>

    <div class="table-container">
        <div class="table-responsive">
            <table id="usersTable" class="table table-bordered table-hover align-middle nowrap" style="width:100%">
                <thead class="text-center">
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Registered</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= date('d M Y, h:i A', strtotime($row['created_at'])) ?></td>
                            <td class="text-center">
                                <form method="POST" action="delete_user.php" onsubmit="return confirm('Delete this user?')">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <button class="btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#usersTable').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50, 100],
            responsive: true
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
