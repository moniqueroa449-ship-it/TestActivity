<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Activity</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
    <script>
        function toggleTable() {
            const tableContainer = document.getElementById('tableContainer');
            if (tableContainer.style.display === 'none' || tableContainer.style.display === '') {
                tableContainer.style.display = 'block';
            } else {
                tableContainer.style.display = 'none';
            }
        }


        function editProduct(id, product, category, price, stock, supplier, description) {
            document.querySelector('input[name="product"]').value = product;
            document.querySelector('select[name="category"]').value = category;
            document.querySelector('input[name="price"]').value = price;
            document.querySelector('input[name="stock"]').value = stock;
            document.querySelector('input[name="supplier"]').value = supplier;
            document.querySelector('input[name="description"]').value = description;
            document.querySelector('input[name="id"]').value = id;
            document.querySelector('input[name="mode"]').value = 'update';
            document.querySelector('button[name="submit"]').textContent = 'Update Product';
        }


        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this product?")) {
                const form = document.createElement('form');
                form.method = 'post';
                form.innerHTML = '<input type="hidden" name="delete" value="1"><input type="hidden" name="id" value="' + id + '">';
                document.body.appendChild(form);
                form.submit();
            }
        }


        function confirmUpdate() {
            const mode = document.querySelector('input[name="mode"]').value;
            if (mode === 'update') {
                return confirm("Are you sure you want to update this product?");
            }
            return true;
        }
    </script>
</head>
<body>
    <div class="form-container">
        <h2>Products List</h2>
        <form method="post" onsubmit="return confirmUpdate()">
            <input type="hidden" name="id" value="">
            <input type="hidden" name="mode" value="add">
           
            <label>Product Name:</label>
            <input type="text" name="product"><br/><br/>


            <label>Category:</label>
            <select name="category">
                <option value="">-- Select Category --</option>
                <option value="electronics">Electronics</option>
                <option value="clothing">Clothing</option>
                <option value="sports">Sports</option>
                <option value="books">Books</option>
            </select><br/><br/>


            <label>Price:</label>
            <input type="text" name="price"><br/><br/>


            <label>Stock:</label>
            <input type="text" name="stock"><br/><br/>


            <label>Supplier:</label>
            <input type="text" name="supplier"><br/><br/>


            <label>Description:</label>
            <input type="text" name="description"><br/><br/>


            <button type="submit" name="submit">Add Product</button>
            <button type="button" onclick="toggleTable()">Display Products</button>
        </form>
    </div>


    <div id="tableContainer">
        <?php
        include 'db_connect.php';


        if (isset($_POST['delete'])) {
            $id = $_POST['id'];
            try {
                $sql = "DELETE FROM users WHERE id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->execute([':id' => $id]);
                echo "<p style='color:green;'>Product deleted successfully!</p>";
            } catch (PDOException $e) {
                echo "<p style='color:red;'>Error deleting product: " . $e->getMessage() . "</p>";
            }
        }


        if (isset($_POST['submit'])) {
            $id = $_POST['id'] ?? null;
            $product = $_POST['product'];
            $category = $_POST['category'];
            $price = $_POST['price'];
            $stock = $_POST['stock'];
            $supplier = $_POST['supplier'];
            $description = $_POST['description'];
            $mode = $_POST['mode'];


            if (empty($product) || empty($category) || empty($price) || empty($stock) || empty($supplier) || empty($description)) {
                echo "<p style='color:red;'>Error: All fields are required.</p>";
            } elseif (!is_numeric($price) || !is_numeric($stock)) {
                echo "<p style='color:red;'>Error: Invalid input. Please enter numbers only.</p>";
            } else {
                try {
                    if ($mode === 'update' && $id) {
                        $sql = "UPDATE users SET product_name = :product_name, category = :category, price = :price, stock = :stock, supplier = :supplier, description = :description WHERE id = :id";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute([
                            ':product_name' => $product,
                            ':category' => $category,
                            ':price' => $price,
                            ':stock' => $stock,
                            ':supplier' => $supplier,
                            ':description' => $description,
                            ':id' => $id
                        ]);
                        echo "<p style='color:green;'>Product updated successfully!</p>";
                    } else {
                        $sql = "INSERT INTO users (product_name, category, price, stock, supplier, description) VALUES (:product_name, :category, :price, :stock, :supplier, :description)";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute([
                            ':product_name' => $product,
                            ':category' => $category,
                            ':price' => $price,
                            ':stock' => $stock,
                            ':supplier' => $supplier,
                            ':description' => $description
                        ]);
                        echo "<p style='color:green;'>Product added successfully!</p>";
                    }
                } catch (PDOException $e) {
                    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
                }
            }
        }


        try {
            $sql = "SELECT * FROM users";
            $stmt = $conn->query($sql);


            if ($stmt->rowCount() > 0) {
                echo "<table border='1' cellpadding='5'>";
                echo "<tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Supplier</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>";


                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['product_name']}</td>
                            <td>{$row['category']}</td>
                            <td>{$row['price']}</td>
                            <td>{$row['stock']}</td>
                            <td>{$row['supplier']}</td>
                            <td>{$row['description']}</td>
                            <td>{$row['created_at']}</td>
                            <td>
                                <button type='button' onclick=\"editProduct('{$row['id']}', '{$row['product_name']}', '{$row['category']}', '{$row['price']}', '{$row['stock']}', '{$row['supplier']}', '{$row['description']}')\">Edit</button>
                                <button type='button' onclick=\"confirmDelete('{$row['id']}')\">Delete</button>
                            </td>
                        </tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No records found.</p>";
            }
        } catch (PDOException $e) {
            echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
        }


        $conn = null;
        ?>
    </div>
</body>
</html>