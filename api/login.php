<?php 
session_start(); 
include("connect.php");


$mobile = $_POST['mobile'];
$password = $_POST['password'];
$role = $_POST['role'];

$stmt = $connect->prepare("SELECT * FROM user WHERE mobile = ? AND password = ? AND role = ?");
$stmt->bind_param("ssi", $mobile, $password, $role);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $userdata = $result->fetch_assoc();

    
    $groupsStmt = $connect->prepare("SELECT * FROM user WHERE role = ?");
    $roleGroup = 2;
    $groupsStmt->bind_param("i", $roleGroup);
    $groupsStmt->execute();
    $groupsResult = $groupsStmt->get_result();
    $groupsdata = $groupsResult->fetch_all(MYSQLI_ASSOC);

    
    $_SESSION['userdata'] = $userdata;
    $_SESSION['groupsdata'] = $groupsdata;

    echo '
    <script>
         window.location = "../routes/dashboard.php";
    </script>
    ';
} else {
    echo '
    <script>
        alert("Invalid Credentials or User not found!");
        window.location = "../";
    </script>
    ';
}
?>