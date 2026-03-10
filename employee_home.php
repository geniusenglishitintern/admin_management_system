<?php
include("auth.php"); 
include("add_employee.php");

// =====================
// Fetch Deductions (optional)
// =====================
$sql = mysqli_query($connection, "SELECT * FROM deductions WHERE deduction_id = 1");
$row = mysqli_fetch_assoc($sql);
$phil  = $row['philhealth'] ?? 'N/A';
$bir   = $row['bir'] ?? 'N/A';
$gsis  = $row['gsis'] ?? 'N/A';
$love  = $row['pag_ibig'] ?? 'N/A';
$loans = $row['loans'] ?? 'N/A';

// Helper function
function display($value) { return !empty($value) ? $value : 'N/A'; }

// Fetch logged-in employee info
$emp_id = (int)$_SESSION['emp_id'];
$emp_query = mysqli_query($connection, "SELECT * FROM employee WHERE emp_id = $emp_id");
$employee = mysqli_fetch_assoc($emp_query);

// Handle profile update
if(isset($_POST['update_profile'])) {
    $fname = mysqli_real_escape_string($connection, $_POST['fname']);
    $lname = mysqli_real_escape_string($connection, $_POST['lname']);
    $gender = mysqli_real_escape_string($connection, $_POST['gender']);
    $emp_type = mysqli_real_escape_string($connection, $_POST['emp_type']);
    $division = mysqli_real_escape_string($connection, $_POST['division']);
    $contact = mysqli_real_escape_string($connection, $_POST['contact']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $dob = mysqli_real_escape_string($connection, $_POST['dob']);
    $join_date = mysqli_real_escape_string($connection, $_POST['join_date']);
    $address = mysqli_real_escape_string($connection, $_POST['address']);
    $city = mysqli_real_escape_string($connection, $_POST['city']);
    $country = mysqli_real_escape_string($connection, $_POST['country']);

    // Handle profile picture upload
    if(!empty($_FILES['profile_pic']['name'])) {
        $target_dir = "uploads/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $target_file = $target_dir . basename($_FILES["profile_pic"]["name"]);
        move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file);
    } else {
        $target_file = $employee['profile_pic'] ?? 'assets/user_avatar.png';
    }

    // Update employee info (without zip)
    $update_sql = "UPDATE employee SET 
        fname='$fname', lname='$lname', gender='$gender', emp_type='$emp_type', division='$division',
        contact='$contact', email='$email', dob='$dob', join_date='$join_date',
        address='$address', city='$city', country='$country', profile_pic='$target_file'
        WHERE emp_id=$emp_id";

    mysqli_query($connection, $update_sql);

    // Redirect back to profile with success message
    header("Location: employee_profile.php?success=1");
    exit();
}

// Check if we are in edit mode
$edit_mode = isset($_GET['edit']) && $_GET['edit'] == 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Employee Profile</title>
<link href="assets/must.png" rel="shortcut icon">
<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style/employee_home.css">

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
</head>
<body>
<div class="container">

<div class="masthead">
    <h3>Employee Profile</h3>
    <a href="employee_dashboard.php" class="btn"><b>Back</b></a>
</div>

<?php if(isset($_GET['success'])): ?>
<div class="alert alert-success text-center">Profile updated successfully!</div>
<?php endif; ?>

<div class="profile-card">
    <?php if($edit_mode): ?>
        <!-- Edit Form -->
        <form method="post" enctype="multipart/form-data">

            <!-- Personal Information -->
            <h4>Personal Information</h4>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>First Name</label>
                    <input type="text" class="form-control" name="fname" value="<?php echo display($employee['fname']); ?>" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Last Name</label>
                    <input type="text" class="form-control" name="lname" value="<?php echo display($employee['lname']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Gender</label>
                    <select class="form-control" name="gender">
                        <option <?php if($employee['gender']=="Male") echo "selected"; ?>>Male</option>
                        <option <?php if($employee['gender']=="Female") echo "selected"; ?>>Female</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label>Date of Birth</label>
                    <input type="date" class="form-control" name="dob" value="<?php echo display($employee['dob']); ?>">
                </div>
            </div>

            <!-- Employment Information -->
            <h4>Employment Information</h4>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Employee Type</label>
                    <input type="text" class="form-control" name="emp_type" value="<?php echo display($employee['emp_type']); ?>" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Division</label>
                    <input type="text" class="form-control" name="division" value="<?php echo display($employee['division']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Joining Date</label>
                    <input type="date" class="form-control" name="join_date" value="<?php echo display($employee['join_date']); ?>">
                </div>
                <div class="form-group col-md-6">
                    <label>Employee ID</label>
                    <input type="text" class="form-control" value="<?php echo display($employee['emp_id']); ?>" readonly>
                </div>
            </div>

            <!-- Contact Information -->
            <h4>Contact Information</h4>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Contact</label>
                    <input type="text" class="form-control" name="contact" value="<?php echo display($employee['contact']); ?>" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" value="<?php echo display($employee['email']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Address</label>
                    <input type="text" class="form-control" name="address" value="<?php echo display($employee['address']); ?>">
                </div>
                <div class="form-group col-md-3">
                    <label>City</label>
                    <input type="text" class="form-control" name="city" value="<?php echo display($employee['city']); ?>">
                </div>
                <div class="form-group col-md-3">
                    <label>Country</label>
                    <input type="text" class="form-control" name="country" value="<?php echo display($employee['country']); ?>">
                </div>
            </div>

            <!-- Profile Picture -->
            <h4>Profile Picture</h4>
            <div class="form-group">
                <input type="file" class="form-control" name="profile_pic" accept="image/*">
            </div>

            <!-- Buttons -->
            <div class="form-group text-center">
                <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
                <a href="employee_profile.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>

    <?php else: ?>
        <!-- Display Profile Info -->
        <div class="profile-header">
            <img src="<?php echo display($employee['profile_pic'] ?? 'assets/user_avatar.png'); ?>" alt="Profile Picture">
            <div>
                <h2><?php echo display($employee['fname'] . " " . $employee['lname']); ?></h2>
                <p><?php echo display($employee['emp_type']); ?> | <?php echo display($employee['division']); ?></p>
            </div>
        </div>

        <div class="profile-info">
            <!-- Personal Information -->
            <div class="info-item"><label>Employee ID</label><span><?php echo display($employee['emp_id']); ?></span></div>
            <div class="info-item"><label>Gender</label><span><?php echo display($employee['gender']); ?></span></div>
            <div class="info-item"><label>Date of Birth</label><span><?php echo display($employee['dob']); ?></span></div>

            <!-- Employment Information -->
            <div class="info-item"><label>Employee Type</label><span><?php echo display($employee['emp_type']); ?></span></div>
            <div class="info-item"><label>Division</label><span><?php echo display($employee['division']); ?></span></div>
            <div class="info-item"><label>Joining Date</label><span><?php echo display($employee['join_date']); ?></span></div>

            <!-- Contact Information -->
            <div class="info-item"><label>Contact</label><span><?php echo display($employee['contact']); ?></span></div>
            <div class="info-item"><label>Email</label><span><?php echo display($employee['email']); ?></span></div>
            <div class="info-item"><label>Address</label><span><?php echo display($employee['address']); ?></span></div>
            <div class="info-item"><label>City</label><span><?php echo display($employee['city']); ?></span></div>
            <div class="info-item"><label>Country</label><span><?php echo display($employee['country']); ?></span></div>
        </div>

        <div class="edit-btn">
            <a href="employee_profile.php?edit=1" class="btn btn-block">Edit Profile</a>
        </div>
        <div class="logout-btn">
            <a href="logout.php" class="btn btn-block">Logout</a>
        </div>
    <?php endif; ?>
</div>

</div>
</body>
</html>
