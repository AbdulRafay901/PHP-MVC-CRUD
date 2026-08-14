<h1>Products List</h1>
<a href="/products/create/Rafay/rafay@gmail.com/12345">Add Sample Product</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Number</th>
        <th>Actions</th>
    </tr>

    <?php if(!empty($products)): ?>
        <?php foreach($products as $product): ?>
            <tr>
                <td><?= $product['id'] ?></td>
                <td><?= $product['Name'] ?></td>
                <td><?= $product['Email'] ?></td>
                <td><?= $product['Number'] ?></td>
                <td>
                    <a href="/products/update/<?= $product['id'] ?>/UpdatedName/updated@gmail.com/98765">Update</a> |
                    <a href="/products/delete/<?= $product['id'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">No products found.</td>
        </tr>
    <?php endif; ?>
</table>
