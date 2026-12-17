<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Edit Contact</h2>

<?php if (!empty($errors)): ?>
    <div class="alert">
        <ul style="margin:0; padding-left:18px;">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="index.php?action=edit&id=<?= (int) $contact['id'] ?>">
    <div class="form-group">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($contact['name'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($contact['email'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="phone">Phone</label>
        <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($contact['phone'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="index.php?action=index" class="btn btn-secondary">Cancel</a>
</form>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
