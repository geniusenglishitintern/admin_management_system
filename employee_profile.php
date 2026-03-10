<?php
include("employee_auth.php");
include("db.php");

$emp_id = $_SESSION['emp_id'];
$message = '';
$message_type = '';

// Fetch employee
$stmt = $connection->prepare("SELECT * FROM employee WHERE emp_id = ?");
$stmt->bind_param("i", $emp_id);
$stmt->execute();
$employee = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {

    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $zip = trim($_POST['zip'] ?? '');
    $country = trim($_POST['country'] ?? '');

    if (empty($fname) || empty($lname) || empty($email)) {
        $message = 'Please fill all required fields.';
        $message_type = 'danger';
    } else {

        // Handle profile picture upload
        $profile_pic = $employee['profile_pic'] ?? 'assets/user_avatar.png';
        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['profile_pic']['tmp_name'];
            $file_name = basename($_FILES['profile_pic']['name']);
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif'];

            if (in_array($file_ext, $allowed)) {
                $upload_dir = "uploads/";
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
                $new_file_name = "emp_".$emp_id."_".time().".".$file_ext;
                $target_file = $upload_dir . $new_file_name;

                if (move_uploaded_file($file_tmp, $target_file)) {
                    $profile_pic = $target_file;
                } else {
                    $message = 'Failed to upload profile picture.';
                    $message_type = 'danger';
                }
            } else {
                $message = 'Invalid file type. Only JPG, PNG, GIF allowed.';
                $message_type = 'danger';
            }
        }

        if ($message_type !== 'danger') {
            $update_stmt = $connection->prepare(
                "UPDATE employee SET fname=?, lname=?, email=?, contact=?, address=?, city=?, zip=?, country=?, profile_pic=? WHERE emp_id=?"
            );
            $update_stmt->bind_param(
                "sssssssssi",
                $fname, $lname, $email, $contact, $address, $city, $zip, $country, $profile_pic, $emp_id
            );

            if ($update_stmt->execute()) {
                $message = 'Profile updated successfully!';
                $message_type = 'success';


                $stmt = $connection->prepare("SELECT * FROM employee WHERE emp_id = ?");
                $stmt->bind_param("i", $emp_id);
                $stmt->execute();
                $employee = $stmt->get_result()->fetch_assoc();
                $stmt->close();
            } else {
                $message = 'Error updating profile.';
                $message_type = 'danger';
            }

            $update_stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Profile - Employee Portal</title>
    <link href="assets/must.png" rel="shortcut icon">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="style/employee_profile.css">


</head>
<body>

<div class="masthead">
    <h3><i class="fa fa-briefcase"></i> Employee Portal - Edit Profile</h3>
</div>

<div class="container">

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="form-box">
        <h2><i class="fa fa-user"></i> Edit Your Profile</h2>
        <form method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label for="fname">First Name *</label>
                <input type="text" class="form-control" id="fname" name="fname" 
                       value="<?php echo htmlspecialchars($employee['fname'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="lname">Last Name *</label>
                <input type="text" class="form-control" id="lname" name="lname" 
                       value="<?php echo htmlspecialchars($employee['lname'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" class="form-control" id="email" name="email" 
                       value="<?php echo htmlspecialchars($employee['email'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="contact">Contact Number</label>
                <input type="text" class="form-control" id="contact" name="contact" 
                       value="<?php echo htmlspecialchars($employee['contact'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" class="form-control" id="address" name="address" 
                       value="<?php echo htmlspecialchars($employee['address'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="city">City</label>
                <input type="text" class="form-control" id="city" name="city" 
                       value="<?php echo htmlspecialchars($employee['city'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="zip">Zip Code</label>
                <input type="text" class="form-control" id="zip" name="zip" 
                       value="<?php echo htmlspecialchars($employee['zip'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="country">Country</label>
                <input type="text" class="form-control" id="country" name="country" 
                       value="<?php echo htmlspecialchars($employee['country'] ?? ''); ?>">
            </div>

            <!-- Profile Picture -->
            <div class="form-group">
                <label>Profile Picture</label>
                <?php if(!empty($employee['profile_pic'])): ?>
                    <br>
                    <img src="<?php echo htmlspecialchars($employee['profile_pic']); ?>" class="profile-pic">
                <?php endif; ?>
                <input type="file" name="profile_pic" accept="image/*" class="form-control">
            </div>

            <div style="margin-top: 30px;">
                <button type="submit" name="update_profile" class="btn btn-save">
                    <i class="fa fa-save"></i> Save Changes
                </button>
                <a href="employee_home.php" class="btn btn-back">
                    <i class="fa fa-arrow-left"></i> Back
                </a>
            </div>
        </form>
    </div>
</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
</body>
</html>
