<?php
require_once('./config/database.php');

$getId = (int) $_GET['id'];

try {
    $sql = "SELECT * from products where id = ?";
    // Prepare the SQL query template
    $stmt = $pdo->prepare($sql);
    // Execute with values
    $stmt->execute([$getId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    // echo $row['id'];
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 min-h-screen px-3 py-5 sm:px-5 sm:py-8 lg:px-8 lg:py-10">

    <main class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm p-4 sm:p-6 lg:p-8">

        <div class="mb-5 sm:mb-7">
            <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800">
                Edit Product
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-2">
                Update your product information.
            </p>
        </div>

        <form action="update.php" method="POST" class="space-y-4 sm:space-y-5">

            <input type="hidden" name="id"
                value="<?= (int) $row['id'] ?>">

            <div>
                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                    Product Name
                </label>
                <input
                    type="text"
                    name="name"
                    value="<?= htmlspecialchars($row['name']) ?>"
                    required
                    class="w-full border border-gray-300 rounded-lg px-3 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                    Category
                </label>
                <select
                    name="category_id"
                    required
                    class="w-full border border-gray-300 rounded-lg px-3 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="1" <?= $row['category_id'] == 1 ? 'selected' : '' ?>>Electronics</option>
                    <option value="2" <?= $row['category_id'] == 2 ? 'selected' : '' ?>>Accessories</option>
                    <option value="3" <?= $row['category_id'] == 3 ? 'selected' : '' ?>>Furniture</option>
                    <option value="4" <?= $row['category_id'] == 4 ? 'selected' : '' ?>>Office Supplies</option>
                </select>
            </div>

            <div>
                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                    Price
                </label>
                <input
                    type="number"
                    name="price"
                    step="0.01"
                    value="<?= htmlspecialchars($row['price']) ?>"
                    required
                    class="w-full border border-gray-300 rounded-lg px-3 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                    Stock
                </label>
                <input
                    type="number"
                    name="stock"
                    value="<?= (int) $row['stock'] ?>"
                    required
                    class="w-full border border-gray-300 rounded-lg px-3 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-medium px-4 sm:px-5 py-2.5 rounded-lg">
                    Update Product
                </button>

                <a
                    href="index.php"
                    class="text-center bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs sm:text-sm font-medium px-4 sm:px-5 py-2.5 rounded-lg">
                    Cancel
                </a>
            </div>

        </form>
    </main>

</body>

</html>