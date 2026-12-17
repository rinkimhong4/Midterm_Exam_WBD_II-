<?php


// Get current page
$page = $_GET['page'] ?? 'home';

// Available pages
$pages = [
    'home' => './VIEWS/home.php',
    'list' => './VIEWS/productlist.php',
    'id' => './VIEWS/productbyid.php',
    'name' => './VIEWS/productbyname.php',
    'insert' => './VIEWS/insertproduct.php',
];

// Validate page
if (!array_key_exists($page, $pages)) {
    $page = 'home';
}

// Navigation items
$tabs = [
    'home' => 'Home',
    'list' => 'List View',
    'id' => 'Product By ID',
    'name' => 'Product By Name',
    'insert' => 'Insert Product',
];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Web Base II Midterm - Product Management</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-gray-100">

    <!-- Header -->
    <header class="bg-white shadow-sm">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="flex h-16 items-center justify-between">

                <img src="./IMAGES/logo.png" alt="Website Logo" class="h-[40px] w-auto object-contain">

                <h1 class="flex-1 text-center text-base font-semibold text-gray-900">
                    Midterm Exam WBD II
                </h1>
            </div>

        </div>

    </header>


    <!-- Main Content -->
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">


        <!-- Navigation Tabs -->
        <nav class="flex flex-row gap-1 overflow-x-auto rounded-lg bg-white p-2 shadow-sm">

            <?php foreach ($tabs as $key => $label): ?>

                <a href="index.php?page=<?= htmlspecialchars($key) ?>" class="
                        whitespace-nowrap rounded-md px-4 py-2
                        text-sm font-medium transition-colors
                        <?= $page === $key
                            ? 'bg-teal-600 text-white shadow-sm'
                            : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'
                            ?>
                    ">
                    <?= htmlspecialchars($label) ?>
                </a>

            <?php endforeach; ?>

        </nav>


        <!-- Page Content -->
        <section class="mt-6 rounded-lg bg-white p-6 shadow-sm">

            <?php include $pages[$page]; ?>

        </section>

    </main>

</body>

</html>