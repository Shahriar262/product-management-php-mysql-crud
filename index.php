<?php
require_once("./config/database.php");

// Count total products
$countSql = "SELECT COUNT(*) FROM products";
$totalProducts = (int) $pdo->query($countSql)->fetchColumn();

// Pagination settings
$perPage = 4;
$totalPages = (int) ceil($totalProducts / $perPage);

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$page = max(1, min($page, max(1, $totalPages)));

$offset = ($page - 1) * $perPage;

// Fetch products with category names
$sql = "SELECT
            products.id,
            products.name AS product_name,
            products.price AS product_price,
            products.stock,
            categories.name AS category_name
        FROM products
        INNER JOIN categories
            ON products.category_id = categories.id
        ORDER BY products.id ASC
        LIMIT $perPage OFFSET $offset";

$res = $pdo->query($sql);
$hasProducts = false;

// Pagination range
$startPage = max(1, $page - 2);
$endPage = min($totalPages, $page + 2);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Product Management</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 min-h-screen px-3 py-5 sm:px-5 sm:py-8 lg:px-8 lg:py-10">

    <main class="max-w-6xl mx-auto bg-white rounded-xl shadow-sm p-4 sm:p-6 lg:p-8">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4 mb-5 sm:mb-7">

            <div>
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800">
                    Product Management
                </h1>

                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Manage your products and inventory
                </p>
            </div>

            <a href="create.php"
                class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-3 sm:px-4 py-2 sm:py-2.5 rounded-lg text-xs sm:text-sm font-medium transition-colors">
                <span class="text-base">+</span>
                Add Product
            </a>

        </div>

        <!-- Product Table -->
        <div class="overflow-x-auto rounded-lg border border-gray-200">

            <table class="w-full min-w-[650px] text-left text-xs sm:text-sm">

                <thead class="bg-gray-50  uppercase text-[10px] sm:text-xs">

                    <tr>
                        <th class="px-3 sm:px-5 py-3 sm:py-4 font-bold">ID</th>

                        <th class="px-3 sm:px-5 py-3 sm:py-4 font-bold">
                            Product Name
                        </th>

                        <th class="px-3 sm:px-5 py-3 sm:py-4 font-bold">
                            Category
                        </th>

                        <th class="px-3 sm:px-5 py-3 sm:py-4 font-bold">
                            Price
                        </th>

                        <th class="px-3 sm:px-5 py-3 sm:py-4 font-bold">
                            Stock
                        </th>

                        <th class="px-3 sm:px-5 py-3 sm:py-4 font-bold">
                            Actions
                        </th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    <?php while ($row = $res->fetch(PDO::FETCH_ASSOC)): ?>

                        <?php $hasProducts = true; ?>

                        <tr class="hover:bg-gray-50 transition-colors">

                            <td class="px-3 sm:px-5 py-3 sm:py-4 text-gray-500">
                                <?= htmlspecialchars($row['id']) ?>
                            </td>

                            <td class="px-3 sm:px-5 py-3 sm:py-4 text-gray-900">
                                <?= htmlspecialchars($row['product_name']) ?>
                            </td>

                            <td class="px-3 sm:px-5 py-3 sm:py-4 text-gray-600">
                                <?= htmlspecialchars($row['category_name']) ?>
                            </td>

                            <td class="px-3 sm:px-5 py-3 sm:py-4 text-gray-700 whitespace-nowrap">
                                ৳<?= htmlspecialchars($row['product_price']) ?>
                            </td>

                            <td class="px-3 sm:px-5 py-3 sm:py-4 text-gray-700">
                                <?= htmlspecialchars($row['stock']) ?>
                            </td>

                            <td class="px-3 sm:px-5 py-3 sm:py-4">
                                <div class="flex items-center gap-1.5 sm:gap-2">

                                    <a href="edit.php?id=<?= (int) $row['id'] ?>"
                                        class="bg-green-100 text-green-700 hover:bg-green-200 px-2 sm:px-3 py-1.5 rounded-md text-[11px] sm:text-xs font-medium transition-colors">
                                        Edit
                                    </a>

                                    <form action="delete.php" method="POST" class="inline">
                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">

                                        <button
                                            type="submit"
                                            class="bg-red-100 text-red-700 hover:bg-red-200 px-2 sm:px-3 py-1.5 rounded-md text-[11px] sm:text-xs font-medium transition-colors">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                    <!-- Empty State -->
                    <?php if (!$hasProducts): ?>

                        <tr>
                            <td colspan="6" class="text-center px-4 py-10">

                                <p class="text-sm sm:text-base font-medium text-gray-700">
                                    No products found
                                </p>

                                <p class="text-xs sm:text-sm text-gray-400 mt-1">
                                    Add your first product to get started.
                                </p>

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>

            <div class="flex flex-col sm:flex-row justify-between items-center gap-3 sm:gap-4 mt-5 sm:mt-6">

                <!-- Page Information -->
                <p class="text-xs sm:text-sm text-gray-500 text-center sm:text-left">
                    Page <?= $page ?> of <?= $totalPages ?>
                    <span class="mx-1">·</span>
                    Total <?= $totalProducts ?> products
                </p>

                <!-- Pagination Navigation -->

                <nav aria-label="Product pagination"
                    class="flex items-center justify-center gap-1 flex-wrap">

                    <?php if ($startPage > 1): ?>

                        <a href="?page=1"
                            class="min-w-8 px-2.5 py-2 rounded-lg border border-gray-300 text-xs sm:text-sm text-gray-700 hover:bg-gray-100 text-center">
                            1
                        </a>

                        <?php if ($startPage > 2): ?>
                            <span class="px-1 text-gray-400 text-xs">...</span>
                        <?php endif; ?>

                    <?php endif; ?>

                    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>

                        <a href="?page=<?= $i ?>"
                            aria-current="<?= $page == $i ? 'page' : 'false' ?>"
                            class="min-w-8 px-2.5 py-2 rounded-lg border text-xs sm:text-sm text-center transition-colors
                            <?= $page == $i
                                ? 'bg-blue-600 text-white border-blue-600'
                                : 'border-gray-300 text-gray-700 hover:bg-gray-100' ?>">
                            <?= $i ?>
                        </a>

                    <?php endfor; ?>

                    <?php if ($endPage < $totalPages): ?>

                        <?php if ($endPage < $totalPages - 1): ?>
                            <span class="px-1 text-gray-400 text-xs">...</span>
                        <?php endif; ?>

                        <a href="?page=<?= $totalPages ?>"
                            class="min-w-8 px-2.5 py-2 rounded-lg border border-gray-300 text-xs sm:text-sm text-gray-700 hover:bg-gray-100 text-center">
                            <?= $totalPages ?>
                        </a>

                    <?php endif; ?>

                </nav>


            </div>

        <?php endif; ?>

    </main>

</body>

</html>