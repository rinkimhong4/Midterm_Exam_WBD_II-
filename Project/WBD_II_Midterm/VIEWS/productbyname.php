<?php
include './CONFIG/connectdb.php';


$stmt = $connection->prepare('CALL pro_getProductByName(?)');
$stmt->bind_param('s', $proname);
// change this name for new filter
$proname = 'iPhone 16';
$stmt->execute();
$res = $stmt->get_result();
?>

<div class="overflow-x-auto rounded-lg border border-gray-200">

    <table class="min-w-full divide-y-2 divide-gray-200">

        <thead class="bg-gray-100">
            <tr class="*:font-semibold *:text-gray-900">
                <th class="px-4 py-3 text-left">Product ID</th>
                <th class="px-4 py-3 text-left">Product Name</th>
                <th class="px-4 py-3 text-left">Quantity</th>
                <th class="px-4 py-3 text-left">Price</th>
                <th class="px-4 py-3 text-left">Amount</th>
                <th class="px-4 py-3 text-left">Description</th>
                <th class="px-4 py-3 text-left">Create Date</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-200">

            <?php if ($res && $res->num_rows > 0): ?>

                <?php while ($rows = $res->fetch_assoc()): ?>

                    <tr class="hover:bg-gray-50 *:text-gray-700">

                        <td class="px-4 py-3">
                            <?= $rows['ProductID'] ?>
                        </td>

                        <td class="px-4 py-3 font-medium text-gray-900">
                            <?= $rows['ProductName'] ?>
                        </td>

                        <td class="px-4 py-3">
                            <?= $rows['Qty'] ?>
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            <?= number_format((float) $rows['Price'], 2) ?>$
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            <?= number_format((float) $rows['Amount'], 2) ?>$
                        </td>

                        <td class="px-4 py-3">
                            <?= $rows['Description'] ?? '' ?>
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            <?= date('d-m-Y', strtotime($rows['Create_Date'])) ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7" class="px-4 py-5 text-center text-gray-500">
                        Product Not Found!
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>
</div>

<?php
$res?->free();
$stmt->close();

while ($connection->more_results() && $connection->next_result()) {
    if ($result = $connection->store_result()) {
        $result->free();
    }
}

$connection->close();
?>