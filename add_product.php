<?php

require_once "config/db.php";

$message = "";

if (isset($_POST['add_product'])) {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $category = $_POST['category'];

    $sql = "INSERT INTO products 
            (name, description, price, image, category)
            VALUES 
            ('$name', '$description', '$price', '$image', '$category')";

    if (mysqli_query($conn, $sql)) {
        $message = "Product Added Successfully";
    } else {
        $message = "Product Add Failed";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>

<body>

<h2>Add Product</h2>

<p><?php echo $message; ?></p>

<form method="POST">

    <label>Product Name:</label><br>
    <input type="text" name="name" required>
    <br><br>

    <label>Description:</label><br>
    <textarea name="description" required></textarea>
    <br><br>

    <label>Price:</label><br>
    <input type="number" name="price" step="0.01" required>
    <br><br>

    <label>Image:</label><br>
    <input type="text" name="image" required>
    <br><br>

    <label>Category:</label><br>
    <input type="text" name="category" required>
    <br><br>

    <button type="submit" name="add_product">
        Add Product
    </button>

</form>

</body>
</html>