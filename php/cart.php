<?php

include('connection.php');

header('Content-Type: application/json');

$sql = "SELECT Id_product, Name_of_product, Price, Category, Photo FROM Products ORDER BY Id_product DESC";

$stmt = $conn->prepare($sql);
if(!$stmt){
    echo json_encode([
        "status" => "error",
        "message" => "Query preparation failed"
    ]);
    exit;
}

if(!$stmt->execute()){
    echo json_encode([
        "status" => "error",
        "message" => "Execution failed"
    ]);
    exit;
}
$result = $stmt->get_result();

$products = [];

while($row = $result->fetch_assoc()){

    $products[] = [
        "product_id" => $row['Id_product'],
        "photo" => $row['Photo'] ?? "",
        "name_product" => $row['Name_of_product'] ?? "",
        "price" => $row['Price'] ?? 0,
        "category" => $row['Category'] ?? ""
    ];

}

echo json_encode([
    "status" => "success",
    "data" => $products
]);

$stmt->close();
$conn->close();

?>