<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Edit Page</title>
</head>
<body>
	    <?php 
	    require __DIR__ . '/edit.php';
	    if ($errors): ?>
        <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>

<form method="post">
    <label for="title">Title</label>
    <input type="text" id="title" name="title"
           value="<?= htmlspecialchars($title) ?>">
    <button type="submit">Add</button>
</form>
</body>
</html>