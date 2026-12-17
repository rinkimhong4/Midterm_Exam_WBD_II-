<?php
include './CONFIG/connectdb.php';

// $sql = "SELECT * FROM tblproducts";
$sql = "SELECT * from view_list_product;";
$res = $connection->query($sql);
?>

<div role="region" aria-label="Scrollable product table" tabindex="0"
    class="overflow-x-auto rounded-lg border border-gray-200">
    <table class="min-w-full divide-y-2 divide-gray-200">

        <!-- Table Header -->
        <thead class="bg-gray-100">
            <tr class="*:font-semibold *:text-gray-900">
                <th class="px-4 py-3 text-left whitespace-nowrap">Product ID</th>
                <th class="px-4 py-3 text-left whitespace-nowrap">Product Name</th>
                <th class="px-4 py-3 text-left whitespace-nowrap">Quantity</th>
                <th class="px-4 py-3 text-left whitespace-nowrap">Price</th>
                <th class="px-4 py-3 text-left whitespace-nowrap">Amount</th>
                <th class="px-4 py-3 text-left whitespace-nowrap">Amount Riel</th>
                <th class="px-4 py-3 text-left whitespace-nowrap">Description</th>
                <th class="px-4 py-3 text-left whitespace-nowrap">Create Date</th>
            </tr>
        </thead>

        <!-- Table Body -->
        <tbody class="divide-y divide-gray-200">

            <?php if ($res && $res->num_rows > 0): ?>

                <?php while ($rows = $res->fetch_assoc()): ?>

                    <?php
                    $fprice = number_format((float) $rows["Price"], 2) . "$";
                    $fcreatedate = date('d-m-Y', strtotime($rows["Create_Date"]));
                    ?>

                    <tr class="*:text-gray-700 hover:bg-gray-50">

                        <td class="px-4 py-3 whitespace-nowrap">
                            <?= $rows["ProductID"] ?>
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">
                            <?= $rows["ProductName"] ?>
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            <?= $rows["Qty"] ?>
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            <?= $fprice ?>
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            <?= $rows["Amount"] ?>
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            <?= $rows["Amount_Riel"] ?>
                        </td>
                        <td class="px-4 py-3">
                            <?= $rows["Description"] ?? '' ?>
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            <?= $fcreatedate ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                        No Records Found!
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>
</div>

<?php
$res?->free();
?>