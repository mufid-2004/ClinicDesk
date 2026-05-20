<?php
/*
  Users list page - admin only
     Mufid Shehada  120220424
 */
Auth::requireRole('admin');
?>
<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Manage Users</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="<?= BASE_URL ?>/index.php?page=users&action=create"
                       class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add User
                    </a>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

            <div class="card">
                <!-- filter by role -->
                <div class="card-header">
                    <form method="GET"
                          action="<?= BASE_URL ?>/index.php"
                          class="form-inline">
                        <input type="hidden" name="page" value="users">
                        <label class="mr-2">Filter by Role:</label>
                        <select name="role" class="form-control mr-2">
                            <option value="">All</option>
                            <option value="admin"
                                <?php if (($_GET['role'] ?? '') === 'admin') echo 'selected'; ?>>
                                Admin
                            </option>
                            <option value="doctor"
                                <?php if (($_GET['role'] ?? '') === 'doctor') echo 'selected'; ?>>
                                Doctor
                            </option>
                            <option value="patient"
                                <?php if (($_GET['role'] ?? '') === 'patient') echo 'selected'; ?>>
                                Patient
                            </option>
                        </select>
                        <button type="submit" class="btn btn-default">Filter</button>
                    </form>
                </div>

                <div class="card-body p-0">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="7" class="text-center">
                                    No users found.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= sanitize($user['id']) ?></td>
                                <td><?= sanitize($user['name']) ?></td>
                                <td><?= sanitize($user['email']) ?></td>
                                <td>
                                    <?php
                                    if ($user['role'] === 'admin') {
                                        $badgeColor = 'danger';
                                    } elseif ($user['role'] === 'doctor') {
                                        $badgeColor = 'info';
                                    } else {
                                        $badgeColor = 'success';
                                    }
                                    ?>
                                    <span class="badge badge-<?= $badgeColor ?>">
                                        <?= sanitize($user['role']) ?>
                                    </span>
                                </td>
                                <td><?= sanitize($user['phone'] ?? '-') ?></td>
                                <td>
                                    <?php if ($user['is_active']): ?>
                                        <span class="badge badge-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <!-- edit button -->
                                    <a href="<?= BASE_URL ?>/index.php?page=users&action=edit&id=<?= $user['id'] ?>"
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <!-- toggle active/inactive -->
                                    <form method="POST"
                                          action="<?= BASE_URL ?>/index.php?page=users&action=toggle_active"
                                          style="display:inline;">
                                        <input type="hidden" name="csrf_token"
                                               value="<?= CSRF::generateToken() ?>">
                                        <input type="hidden" name="id"
                                               value="<?= $user['id'] ?>">
                                        <button type="submit"
                                                class="btn btn-sm <?= $user['is_active'] ? 'btn-warning' : 'btn-success' ?>"
                                                onclick="return confirm('Are you sure?')">
                                            <?= $user['is_active'] ? 'Deactivate' : 'Activate' ?>
                                        </button>
                                    </form>
                                    <!-- delete user -->
                                    <form method="POST"
                                          action="<?= BASE_URL ?>/index.php?page=users&action=delete"
                                          style="display:inline;">
                                        <input type="hidden" name="csrf_token"
                                               value="<?= CSRF::generateToken() ?>">
                                        <input type="hidden" name="id"
                                               value="<?= $user['id'] ?>">
                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this user? This cannot be undone.')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- pagination -->
                <?php if ($paginator->totalPages() > 1): ?>
                <div class="card-footer">
                    <ul class="pagination pagination-sm m-0 float-right">
                        <?php if ($paginator->hasPrev()): ?>
                        <li class="page-item">
                            <a class="page-link"
                               href="?page=users&p=<?= $paginator->currentPage() - 1 ?>">
                                &laquo;
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $paginator->totalPages(); $i++): ?>
                        <li class="page-item <?= $i === $paginator->currentPage() ? 'active' : '' ?>">
                            <a class="page-link" href="?page=users&p=<?= $i ?>">
                                <?= $i ?>
                            </a>
                        </li>
                        <?php endfor; ?>

                        <?php if ($paginator->hasNext()): ?>
                        <li class="page-item">
                            <a class="page-link"
                               href="?page=users&p=<?= $paginator->currentPage() + 1 ?>">
                                &raquo;
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>