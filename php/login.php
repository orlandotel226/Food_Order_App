<?php
    include('connection.php');

    header('Content-Type: application/json');

    $user_id = $_POST['userID'] ?? null;
    $password = $_POST['passwordID'] ?? null;

    // Validation
    if(empty($user_id) || empty($password)){

        echo json_encode([
            "status" => "error",
            "message" => "Some fields are incorrect"
        ]);
        exit;
    }

    //Consulta
    $sql = "SELECT * FROM Employees WHERE User = ? AND Password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $user_id, $password);
    $stmt->execute();

    $result = $stmt->get_result();

    
    if($result->num_rows > 0){
        echo json_encode([
            "status" => "success",
            "message" => "All fields correct"
        ]);
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Invalid credentials"
        ]);
    }

    $stmt->close();
    $conn->close();

?>