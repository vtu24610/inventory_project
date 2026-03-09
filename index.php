<?php
include 'db.php';
$result = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
<title>Inventory System</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Inventory Control & Stock Tracking System</h1>

<div class="container">
<form action="add_product.php" method="post">
<input type="text" name="product_name" placeholder="Product Name" required>
<input type="number" name="quantity" placeholder="Quantity" required>
<input type="number" name="price" placeholder="Price" required>
<button type="submit">Add Product</button>
</form>
</div>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Quantity</th>
<th>Price</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['product_name']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td><?php echo $row['price']; ?></td>
<td>
<a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>