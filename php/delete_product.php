<?php
    include('connection.php');

    header('Content-Type: application/json');

    $id_product = $_POST['id_product'] ?? null;

    if(!isset($id_product) || !is_numeric($id_product)){
        echo json_encode([
            "status" => "error",
            "message" => "ID not received"
        ]);
        exit;
    }

    $sql = "DELETE FROM Detail_Order WHERE Id_product = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_product);

    if($stmt->execute()){
        $sql2 = "DELETE FROM Products WHERE Id_product = ?";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->bind_param("i", $id_product);

        if($stmt2->execute()){
            echo json_encode([
                "status" => "success",
                "message" => "Product fully deleted"
            ]);
        }else{
            echo json_encode([
                "status" => "error",
                "message" => "Delete from cart but not from product"
            ]);
        }
        $stmt2->close();    
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Delete failed"
        ]);
    }

    $stmt->close();
    $conn->close();
?>