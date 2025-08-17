<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
</head>
<body>
    <h2>Here is your users:</h2>
    <!-- <ul>
        <?php foreach($users as $user): ?>
            <li><?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['email']) ?>)</li>
        <?php endforeach; ?>
    </ul> -->

    <hr>

    <h2>Add New User</h2>
    <form action="/user/store" method="POST">
        <input type="text" name="name" required placeholder="Enter name"><br><br>
        <input type="email" name="email" required placeholder="Enter email"><br><br>
        <button type="submit">Register</button>
    </form>
</body>
</html>
