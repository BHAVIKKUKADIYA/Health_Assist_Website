<?php
include 'includes/auth.php';
include 'includes/db.php';

$result = $conn->query("SELECT * FROM feedback ORDER BY submission_date DESC");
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
        overflow-x: auto;
    }
    .table th {
        background-color: #f8f9fa;
        color: #c2185b;
        font-size: 0.9rem;
        white-space: nowrap;
    }
    .table td {
        font-size: 0.88rem;
        white-space: nowrap;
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
    .reply-box {
        margin-top: 8px;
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
    <h4 class="page-title">User Feedback</h4>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="text-center">
                    <tr>
                        <th>ID</th>
                        <th>User ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Replied At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['user_id'] ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['message']) ?></td>
                            <td class="text-center">
                                <?php if (!empty($row['reply'])): ?>
                                    <span class="badge bg-success" data-bs-toggle="tooltip" title="<?= htmlspecialchars($row['reply']) ?>">
                                        Replied
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($row['reply_timestamp'])): ?>
                                    <?= date('d M Y, h:i A', strtotime($row['reply_timestamp'])) ?>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if (empty($row['reply'])): ?>
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#replyModal<?= $row['id'] ?>">
                                        Reply
                                    </button>
                                <?php else: ?>
                                    <form method="POST" action="delete_feedback.php" onsubmit="return confirm('Delete this feedback?')">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <button class="btn-delete">Delete</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Modal for reply -->
                        <div class="modal fade" id="replyModal<?= $row['id'] ?>" tabindex="-1">
                          <div class="modal-dialog">
                            <form method="POST" action="reply_feedback.php">
                              <input type="hidden" name="id" value="<?= $row['id'] ?>">
                              <input type="hidden" name="email" value="<?= htmlspecialchars($row['email']) ?>">
                              <input type="hidden" name="username" value="<?= htmlspecialchars($row['username']) ?>">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title">Reply to <?= htmlspecialchars($row['username']) ?></h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                  <textarea name="reply" class="form-control" rows="4" required></textarea>
                                </div>
                                <div class="modal-footer">
                                  <button type="submit" class="btn btn-success">Send Reply</button>
                                </div>
                              </div>
                            </form>
                          </div>
                        </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl);
    });
</script>

<?php include 'includes/footer.php'; ?>
