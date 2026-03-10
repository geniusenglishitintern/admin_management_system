<?php
// session_start();
// include("auth.php");
// include("db_connection.php"); // your DB connection

// $emp_id = (int)$_SESSION['emp_id'];

// if(isset($_FILES['profile_pic'])){
//     $file = $_FILES['profile_pic'];
//     $upload_dir = 'uploads/';
//     if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
//     $filename = 'profile_' . $emp_id . '.png';
//     $target = $upload_dir . $filename;

//     if(move_uploaded_file($file['tmp_name'], $target)){
//         // Update DB
//         $sql = "UPDATE employee SET profile_pic='$target' WHERE emp_id=$emp_id";
//         mysqli_query($connection, $sql);
//         echo json_encode(['status'=>'success', 'url'=>$target]);
//     } else {
//         echo json_encode(['status'=>'error']);
//     }
// } else {
//     echo json_encode(['status'=>'error']);
// }
