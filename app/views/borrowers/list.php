<?php include "../app/views/layouts/header.php"; ?>

<h2>Borrowers</h2>

<a href="/borrowers/create">+ Add Borrower</a>

<table border="1" width="100%" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php foreach ($borrowers as $b): ?>
    <tr>
        <td><?= $b['id'] ?></td>
        <td><?= $b['name'] ?></td>
        <td><?= $b['phone'] ?></td>
        <td><?= $b['email'] ?></td>
        <td><?= $b['status'] ?></td>
        <td>
            <a href="/borrowers/edit?id=<?= $b['id'] ?>">Edit</a> |
            <a href="/borrowers/delete?id=<?= $b['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

<?php include "../app/views/layouts/footer.php"; ?>