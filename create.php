<?php
require_once('./config/database.php');

$sql = "SELECT * FROM categories";
$res = $pdo->query($sql);
$result = $res->fetchAll();
// var_dump($result);

foreach ($result as $rt) {
    // echo "category id: " . $rt['id'] . "<br>";
    // echo "category name: " . $rt['name'] . "<br><br>";
}

try {
    $sql = "INSERT INTO products (category_id, name, price, stock) VALUES (?, ?, ?, ?)";
    // Prepare the SQL query template
    $stmt = $pdo->prepare($sql);
    // Execute with values
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $stmt->execute([
            $_POST['category_id'],
            $_POST['name'],
            $_POST['price'],
            $_POST['stock']
        ]);

        header("Location: index.php");
        exit;
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Product</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 min-h-screen px-3 py-5 sm:px-5 sm:py-8 lg:px-8 lg:py-10">

    <main class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm p-4 sm:p-6 lg:p-8">

        <!-- Header -->
        <div class="mb-5 sm:mb-7">

            <a href="index.php" class="text-xs sm:text-sm text-blue-600 hover:underline">
                &larr; Back to Products
            </a>

            <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800 mt-3">
                Add New Product
            </h1>

            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                Enter the product information below.
            </p>

        </div>

        <!-- Product Form -->
        <form action="" method="POST" class="space-y-4 sm:space-y-5">

            <div>
                <label for="name" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                    Product Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter product name"
                    class="w-full border border-gray-300 rounded-lg px-3 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="category_id" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                    Category
                </label>

                <select
                    name="category_id"
                    id="category_id"
                    class="w-full border border-gray-300 rounded-lg px-3 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <option value="">Select Category</option>
                    <option value="1">Electronics</option>
                    <option value="2">Accessories</option>
                    <option value="3">Furniture</option>
                    <option value="4">Office Supplies</option>

                </select>
            </div>

            <div>
                <label for="price" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                    Price
                </label>

                <input
                    type="number"
                    id="price"
                    name="price"
                    step="0.01"
                    placeholder="Enter product price"
                    class="w-full border border-gray-300 rounded-lg px-3 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="stock" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                    Stock
                </label>

                <input
                    type="number"
                    id="stock"
                    name="stock"
                    placeholder="Enter stock quantity"
                    class="w-full border border-gray-300 rounded-lg px-3 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2 sm:gap-3 pt-2">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 sm:px-5 py-2 sm:py-2.5 rounded-lg text-xs sm:text-sm font-medium transition-colors">
                    Add Product
                </button>

                <a
                    href="index.php"
                    class="text-gray-600 border border-gray-300 hover:bg-gray-50 px-3 sm:px-5 py-2 sm:py-2.5 rounded-lg text-xs sm:text-sm font-medium transition-colors">
                    Cancel
                </a>

            </div>

        </form>

    </main>

</body>

</html>