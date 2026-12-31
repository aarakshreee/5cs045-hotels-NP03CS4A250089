<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hotel_name = $_POST['hotel_name'];
    $price = $_POST['price'];
    $city_id = $_POST['city_id'];

    $stmt = $pdo->prepare("INSERT INTO exam_hotels (hotel_name, price, city_id) VALUES (:hotel_name, :price, :city_id)");
    $stmt->execute(['hotel_name' => $hotel_name, 'price' => $price, 'city_id' => $city_id]);

    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hotel Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Hotel</h1>
    <form method="post" action="">
        <label for="hotel_name">Hotel Name:</label>
        <input type="text" id="hotel_name" name="hotel_name" required><br><br>
        <label for="price">Price:</label>
        <input type="number" id="price" name="price" required><br><br>
        <label for="city_id">City ID:</label>
        <input type="number" id="city_id" name="city_id" required><br><br>
        <button type="submit">Submit</button>
    </form>

    <h2>Hotels</h2>
    <table border="1">
        <tr>
            <th>Hotel Name</th>
            <th>Price</th>
            <th>City Name</th>
        </tr>
        <?php
        $stmt = $pdo->prepare("SELECT h.hotel_name, h.price, c.city_name FROM exam_hotels h JOIN exam_cities c ON h.city_id = c.city_id");
        $stmt->execute();
        while ($row = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['hotel_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['price']) . "</td>";
            echo "<td>" . htmlspecialchars($row['city_name']) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>


