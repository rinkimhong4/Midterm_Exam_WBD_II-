<?php
include './CONFIG/connectdb.php';


// chagne data to insert here
$proname = "Samsung S24";
$proqty = 10;
$proprice = 1200.99;
$prodescription = "Model 2026";


$check = $connection->prepare(
    "SELECT ProductID FROM tblproducts WHERE ProductName = ?"
);

$check->bind_param('s', $proname);
$check->execute();

$duplicate = $check->get_result();

if ($duplicate->num_rows > 0) {

    echo "<p class='text-red-600 font-semibold mb-4'>
            Product name already exists!
          </p>";

} else {


    $stmt = $connection->prepare(
        'CALL pro_insertProduct(?,?,?,?)'
    );

    $stmt->bind_param(
        'sids',
        $proname,
        $proqty,
        $proprice,
        $prodescription
    );

    if ($stmt->execute()) {

        echo "<p class='text-green-600 font-semibold mb-4'>
                Product inserted successfully!
              </p>";

    } else {

        echo "<p class='text-red-600 font-semibold mb-4'>
                Insert failed: " . htmlspecialchars($stmt->error) . "
              </p>";
    }

    $stmt->close();


    while ($connection->more_results() && $connection->next_result()) {
        if ($result = $connection->store_result()) {
            $result->free();
        }
    }
}

$check->close();

include './VIEWS/productlist.php';

$connection->close();
?>