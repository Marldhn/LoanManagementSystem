<?php include "../app/views/layouts/header.php"; ?>

<h2>Edit Borrower</h2>

<form method="POST" action="/borrowers/update?id=<?= $borrower['id'] ?>">

    <input type="text" name="name" value="<?= $borrower['name'] ?>"><br><br>

    <input type="text" name="phone" value="<?= $borrower['phone'] ?>"><br><br>

    <input type="email" name="email" value="<?= $borrower['email'] ?>"><br><br>

    <textarea name="address"><?= $borrower['address'] ?></textarea><br><br>

    <select name="status">
        <option value="active" <?= $borrower['status']=='active'?'selected':'' ?>>Active</option>
        <option value="blocked" <?= $borrower['status']=='blocked'?'selected':'' ?>>Blocked</option>
    </select><br><br>

    <button type="submit">Update</button>

</form>

<?php include "../app/views/layouts/footer.php"; ?>