<?php require __DIR__ . '/../layouts/header.php'; ?>

<div style="display:flex; justify-content:space-between; align-items:center;">
    <h2>Contacts List</h2>
    <?php if (!empty($_SESSION['admin_logged_in'])): ?>
        <a href="index.php?action=create" class="btn btn-primary">+ New Contact</a>
    <?php endif; ?>
</div>

<?php if (empty($contacts)): ?>
    <p>No contacts found.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Created At</th>
                <?php if (!empty($_SESSION['admin_logged_in'])): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $c): ?>
                <tr>
                    <td><?= (int) $c['id'] ?></td>
                    <td><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($c['email'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($c['phone'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($c['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                    <?php if (!empty($_SESSION['admin_logged_in'])): ?>
                        <td>
                            <a href="index.php?action=edit&id=<?= (int) $c['id'] ?>" class="btn btn-warning">Edit</a>
                            <form method="POST" action="index.php?action=delete" style="display:inline;" onsubmit="return confirm('Delete this contact?');">
                                <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
