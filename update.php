<?php
include 'db.php';

if(isset($_POST['id'], $_POST['name'], $_POST['email'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $age = $_POST['age'] ?? null;
    $gender = $_POST['gender'] ?? 'Male';
    $occupation = $_POST['occupation'] ?? '';

    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=?, address=?, age=?, gender=?, occupation=? WHERE id=?");
    $stmt->bind_param("ssssissi",$name,$email,$phone,$address,$age,$gender,$occupation,$id);
    $stmt->execute();
}

header("Location: index.php");
exit;
?>
