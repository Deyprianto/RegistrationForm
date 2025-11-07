<?php
include 'db.php';

if(isset($_POST['name'], $_POST['email'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $age = $_POST['age'] ?? null;
    $gender = $_POST['gender'] ?? 'Male';
    $occupation = $_POST['occupation'] ?? '';

    $stmt = $conn->prepare("INSERT INTO users (name,email,phone,address,age,gender,occupation) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssiss",$name,$email,$phone,$address,$age,$gender,$occupation);
    $stmt->execute();
}

header("Location: index.php");
exit;
?>
