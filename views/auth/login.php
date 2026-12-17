<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Admin Login</h2>

<?php if (!empty($error)): ?>
    <div class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<form method="POST" action="index.php?action=login">
    <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>
    <button type="submit" class="btn btn-primary">Login</button>
    <a href="index.php?action=index" class="btn btn-secondary">Back</a>
</form>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
