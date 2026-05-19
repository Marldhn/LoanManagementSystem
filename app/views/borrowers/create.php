<?php include "../app/views/layouts/header.php"; ?>

<h2>Add Borrower</h2>

<form method="POST" action="/borrowers/store">

    <input type="text" name="name" placeholder="Full Name" required><br><br>

    <input type="text" name="phone" placeholder="Phone" required><br><br>

    <input type="email" name="email" placeholder="Email"><br><br>

    <textarea name="address" placeholder="Address"></textarea><br><br>

    <select name="status">
        <option value="active">Active</option>
        <option value="blocked">Blocked</option>
    </select><br><br>

    <button type="submit">Save</button>

</form>

<?php include "../app/views/layouts/footer.php"; ?>