<?php
session_start();
include("includes/header.php");
include("includes/db.php");

// 🔐 Check login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in or register to book an appointment.'); window.location.href='login.php';</script>";
    exit;
}

if (isset($_POST['submit'])) {
    $name = trim($_POST['patient_name']);
    $contact = trim($_POST['contact_info']);
    $doctor = $_POST['doctor_name'];
    $date = $_POST['appointment_date'];
    $time = $_POST['appointment_time'];
    $user_id = $_SESSION['user_id'];

    // ✅ Validate: Name (letters only), contact (10 digits), future date
    if (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        echo "<script>alert('Name must contain only letters.');</script>";
    } elseif (!preg_match("/^[0-9]{10}$/", $contact)) {
        echo "<script>alert('Contact must be exactly 10 digits.');</script>";
    } elseif (strtotime($date) < strtotime(date("Y-m-d"))) {
        echo "<script>alert('Appointment date cannot be in the past.');</script>";
    } elseif ((int)date('Y', strtotime($date)) >= 3000) {
        echo "<script>alert('Appointment year must be before the year 3000.');</script>";
    } else {
        // Check if slot booked
        $check = "SELECT * FROM appointments WHERE doctor_name=? AND appointment_date=? AND appointment_time=?";
        $stmt = $conn->prepare($check);
        $stmt->bind_param("sss", $doctor, $date, $time);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "<script>alert('This time slot is already booked. Please choose another.');</script>";
        } else {
            $insert = "INSERT INTO appointments (patient_name, contact_info, doctor_name, appointment_date, appointment_time, user_id, status)
                       VALUES (?, ?, ?, ?, ?, ?, 'Pending')";
            $stmt = $conn->prepare($insert);
            $stmt->bind_param("sssssi", $name, $contact, $doctor, $date, $time, $user_id);
            $stmt->execute();
            echo "<script>alert('Appointment booked successfully!');</script>";
        }
    }
}

// ✅ Fetch user's own appointments
$myAppointments = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT * FROM appointments WHERE user_id = ? ORDER BY appointment_date DESC, appointment_time DESC");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $myAppointments = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff0f5;
        }
        .appointment-form {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .appointment-form h2 {
            color: #c2185b;
            margin-bottom: 30px;
        }
        .appointment-form .btn {
            background-color: #c2185b;
            color: #fff;
        }
        .appointment-form .btn:hover {
            background-color: #a3154b;
        }
        table {
            margin-top: 40px;
        }
    </style>
</head>
<body>

<div class="appointment-form">
    <h2 class="text-center">Book an Appointment</h2>
    <form action="appointment.php" method="POST">
        <div class="mb-3">
            <label for="patient_name" class="form-label">Your Name</label>
            <input type="text" class="form-control" id="patient_name" name="patient_name" required>
        </div>
        <div class="mb-3">
            <label for="contact_info" class="form-label">Contact Info</label>
            <input type="text" class="form-control" id="contact_info" name="contact_info" required>
        </div>
        <div class="mb-3">
            <label for="doctor_name" class="form-label">Doctor</label>
            <select class="form-select" id="doctor_name" name="doctor_name" required>
                <option selected disabled value="">Choose...</option>
                <option>Dr. A. Mehta - Cardiologist</option>
                <option>Dr. R. Patel - Dermatologist</option>
                <option>Dr. S. Desai - General Physician</option>
                <option>Dr. N. Shah - Pediatrician</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="appointment_date" class="form-label">Date</label>
            <input type="date" class="form-control" id="appointment_date" name="appointment_date" min="<?= date('Y-m-d'); ?>" required>
        </div>
        <div class="mb-3">
            <label for="appointment_time" class="form-label">Time</label>
            <input type="time" class="form-control" id="appointment_time" name="appointment_time" required>
        </div>
        <button type="submit" name="submit" class="btn w-100">Book Appointment</button>
    </form>
</div>

<?php if ($myAppointments && $myAppointments->num_rows > 0): ?>
    <div class="container mt-4">
        <h4>Your Appointments</h4>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $myAppointments->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                        <td><?= htmlspecialchars($row['appointment_date']) ?></td>
                        <td><?= htmlspecialchars($row['appointment_time']) ?></td>
                        <td>
                            <span class="badge 
                                <?= $row['status'] == 'Approved' ? 'bg-success' : 
                                    ($row['status'] == 'Rejected' ? 'bg-danger' : 'bg-warning') ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include("includes/footer.php"); ?>
</body>
</html>
