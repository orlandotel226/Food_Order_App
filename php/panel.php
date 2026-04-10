<?php
include('connection.php');

header('Content-Type: application/json');

$sql = "SELECT o.Id_order_people, o.Client_name, o.Type_order,
         o.Status, p.Name_of_product, p.Price FROM Detail_order d 
         INNER JOIN Orders o ON d.Id_order_people = o.Id_order_people 
         INNER JOIN Products p ON d.Id_product = p.Id_product";

$stmt = $conn->prepare($sql);

if(!$stmt){
    echo json_encode([
        "status" => "error",
        "message" => "Query preparation failed"
    ]);
}

if(!$stmt->execute()){
    echo json_encode([
        "status" => "error",
        "message" => "Execution failed"
    ]);
}

$result = $stmt->get_result();

$clients = [];

while($row = $result->fetch_assoc()){

    $clients[] = [
        "order_number" => $row['Id_order_people'],
        "client_name" => $row['Client_name'],
        "type_order" => $row['Type_order'],
        "status" => $row['Status'],
        "name_product" => $row['Name_of_product'],
        "price" => $row['Price']
    ];
}

echo json_encode([
    "status" => "success",
    "data" => $clients
]);

$stmt->close();
$conn->close();

?>