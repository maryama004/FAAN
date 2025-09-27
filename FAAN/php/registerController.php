<?php

include("connect.php");
if (isset($_POST["firstName"])) {
    $firstName = $_POST["firstName"];
    $lastName = $_POST["lastName"];
    $email = $_POST["email"];
    $staffId = $_POST["staffId"];
    $department = $_POST["department"];
    $location= $_POST["location"];
    $password= $_POST["password"];


    

    $stmt = $conn->prepare("INSERT INTO user_profile(first_name, last_name, email_address, staff_id, select_department, select_airport,password) VALUES (?, ?, ?, ?, ?, ?,?)");
    $stmt->bind_param("sssssss", $firstName, $lastName, $email, $staffId, $department, $location,$password);

    if ($stmt->execute()) {
        echo "SUCESS";
    } else {
        echo "FAILED";
    }

    $stmt->close();
}
?>


