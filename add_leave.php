<?php
// Start session and connect to DB
session_start();
include('db.php');

// Simulate logged-in employee (replace with real login system)
if (!isset($_SESSION['emp_id'])) {
    $_SESSION['emp_id'] = 1; // For testing only
}

$emp_id = $_SESSION['emp_id'];

// Fetch total approved leave days for this employee
$query = "SELECT SUM(days) AS total FROM leave_details WHERE status='approved' AND emp_id=$emp_id";
$result = mysqli_query($connection, $query);
$row = mysqli_fetch_assoc($result);

// Ensure $total_used and $left are always defined
$total_used = isset($row['total']) ? (int)$row['total'] : 0;

$annual_limit = 20;
$left = $annual_limit - $total_used;

// Ensure $left is never negative
if ($left < 0) {
    $left = 0;
}

// Handle leave form submission
if (isset($_POST['submit'])) {
    $type = mysqli_real_escape_string($connection, $_POST['type']);
    $from = $_POST['from_date'];
    $to = $_POST['to_date'];
    $address = isset($_POST['address']) ? mysqli_real_escape_string($connection, $_POST['address']) : '';
    $reason = isset($_POST['reason']) ? mysqli_real_escape_string($connection, $_POST['reason']) : '';

    // Calculate number of days
    $fromDate = new DateTime($from);
    $toDate = new DateTime($to);
    $days = $fromDate->diff($toDate)->days + 1;

    // Validations
    if ($days <= 0) {
        echo "<script>alert('Invalid date range.');</script>";
    } elseif ($days > $left) {
        echo "<script>alert('You only have $left leave days left.');</script>";
    } else {
        $sql = "INSERT INTO leave_details
                (emp_id, leave_type, start_date, end_date, days, status, reason)
                VALUES ('$emp_id', '$type', '$from', '$to', '$days', 'pending', '$reason')";
        if (mysqli_query($connection, $sql)) {
            echo "<script>alert('Leave applied successfully!');</script>";
            $left -= $days; // Update remaining leave after successful submission
        } else {
            echo "<script>alert('Error applying leave.');</script>";
        }
    }
}

// Fetch leave history
$history_query = "SELECT * FROM leave_details WHERE emp_id=$emp_id ORDER BY created_at DESC";
$history_result = mysqli_query($connection, $history_query);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style/add_leave.css">
    <title>Apply for Leave</title>

</head>
<body>

<div class="container">
    <div class="card">
        <h2>Apply for Leave</h2>
        <button type="button" class="back-button" onclick="window.location.href='employee_dashboard.php'">
            &larr; Back
        </button>
        <p class="remaining">Remaining leave days: <?php echo $left; ?></p>

        <form method="POST">
            <label>Leave Type</label>
            <select name="type" required>
                <option value="">-- Select --</option>
                <option value="Sick Leave">Sick Leave</option>
                <option value="Casual Leave">Casual Leave</option>
                <option value="Paid Leave">Paid Leave</option>
                <option value="Maternity/Paternity Leave">Maternity/Paternity Leave</option>
            </select>

            <div class="flex-row" style="display:flex; gap:10px; margin-top:10px;">
                <div style="flex:1;">
                    <label>From</label>
                    <input type="date" name="from_date" required>
                </div>
                <div style="flex:1;">
                    <label>To</label>
                    <input type="date" name="to_date" required>
                </div>
            </div>

            <label>Address During Leave (Optional)</label>
            <input type="text" name="address" placeholder="Your address">

            <label>Reason (Optional)</label>
            <textarea name="reason" placeholder="Enter reason for leave..." rows="3"></textarea>

            <input type="submit" name="submit" value="Apply Leave">
        </form>
    </div>

    <div class="card">
        <h2>Leave History</h2>
        <table>
            <tr>
                <th>Type</th>
                <th>From</th>
                <th>To</th>
                <th>Days</th>
                <th>Status</th>
                <th>Reason</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($history_result)) { 
                $status_class = 'status-pending'; // default
                $status = strtolower($row['status']);
                if ($status == 'approved') $status_class = 'status-approved';
                elseif ($status == 'rejected') $status_class = 'status-rejected';
            ?>
            <tr>
                <td><?php echo htmlspecialchars($row['leave_type']); ?></td>
                <td><?php echo $row['start_date']; ?></td>
                <td><?php echo $row['end_date']; ?></td>
                <td><?php echo $row['days']; ?></td>
                <td class="<?php echo $status_class; ?>"><?php echo ucfirst($row['status']); ?></td>
                <td><?php echo htmlspecialchars($row['reason']); ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

</body>
</html>
