<?php
    include('connection.php');

    header('Content-Type: application/json');

    $order_name = trim($_POST['orderName'] ?? '');
    $phone_number = trim($_POST['phoneNumber'] ?? '');
    $order_type = $_POST['orderType'] ?? '';
    $address = trim($_POST['locationAddress'] ?? '');

    //Basic validation
    if(empty($order_name) || empty($phone_number)){
        echo json_encode([
            "status" => "error",
            "message" => "Missing required fields"
        ]);
        exit;
    }

    //Phone validation
    if(!preg_match('/^[0-9]{10}$/', $phone_number)){
        echo json_encode([
            "status" => "error",
            "message" => "Invalid phone number"
        ]);
        exit;
    }

    //Address validation
    if($order_type === "Home Delivery" && empty($address)){
        echo json_encode([
            "status" => "error",
            "message" => "Address required for delivery"
        ]);
        exit;
    }


    $sql = "INSERT INTO Orders(Client_name, Telephone, Address, Type_order) VALUES (?,?,?,?)";

    $stmt = $conn->prepare($sql);

    if(!$stmt){
        echo json_encode([
            "status" => "error",
            "message" => "Query preparation failed"
        ]);
    }

    $stmt->bind_param("ssss", $order_name, $phone_number, $address, $order_type);

    if($stmt->execute()){

    $order_id = $conn->insert_id;

    $sql_3 = "SELECT Id_product, Price FROM Products";
    $stmt_3 = $conn->prepare($sql_3);
    $stmt_3->execute();
    $result_3 = $stmt_3->get_result();

    $sql_insert_detail = "INSERT INTO Detail_Order(Id_order_people, Id_product, Quantity, Price) VALUES(?, ?, ?, ?)";
    $stmt_detail = $conn->prepare($sql_insert_detail);

    while($row = $result_3->fetch_assoc()){

            $product_id = $row['Id_product'];
            $price = $row['Price'];
            $quantity = 1;

            $stmt_detail->bind_param("iiid", $order_id, $product_id, $quantity, $price);
            $stmt_detail->execute();
        }

        echo json_encode([
        "status" => "success",
        "message" => "Order Created"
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