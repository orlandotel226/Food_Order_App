<?php
    include('connection.php');

    header('Content-Type: application/json');

    $name_of_product = $_POST['foodRestaurant'] ?? null;
    $price_product = $_POST['priceFood'] ?? null;
    $photo_product = $_POST['photoFood'] ?? null;

    //Validation
    if(empty($name_of_product) || empty($price_product)){

        echo json_encode([
            "status" => "error",
            "message" => "Invalid data"
        ]);
        exit;
    }

    $sql = "INSERT INTO Products (Name_of_product, Price, Category, Photo) 
            VALUES (?, ?, 'Fast Food', ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("sds", $name_of_product, $price_product, $photo_product);

    if($stmt->execute()){

        echo json_encode([
            "status" => "success",
            "product" => $name_of_product,
            "price" => $price_product,
            "photo" => $photo_product
        ]);
        
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Insert failed"
        ]);
    }

    $stmt->close();
    $conn->close();
?>