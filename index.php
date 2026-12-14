<?php
/**
 * index.php - READ: fetch every saved book and display it in a responsive table.
 * Each row also has an Edit link (edit.php) and a Delete link (delete.php).
 */
session_start();
require_once 'db.php';
require_once 'helpers.php';

// One-time messages set by create.php, edit.php and delete.php.
$success = $_SESSION['flash_success'] ?? null;
$error   = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$books = [];

try {
    $stmt  = $pdo->query('SELECT id, title, genre, language, year_of_release, created_at
                          FROM books
                          ORDER BY id ASC');   // oldest first
    $books = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = 'Unable to load book records right now.';
}

$pageTitle   = 'Book Records';
$activePage  = 'records';
$bannerLabel = 'Shelf Catalog';
$bannerTitle = 'Book Records';
$bannerText  = 'Browse the shelf, add new books, and keep every record up to date.';
require 'header.php';
?>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h4 mb-0">All Books
            <span class="count-badge"><?= count($books) ?></span>
        </h2>
        <a href="create.php" class="btn btn-primary">+ Add Book</a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= e($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= e($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Title</th>
                        <th scope="col">Genre</th>
                        <th scope="col" class="d-none d-md-table-cell">Language</th>
                        <th scope="col">Year of Release</th>
                        <th scope="col" class="d-none d-md-table-cell">Date Added</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($books)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No records found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?= (int) $book['id'] ?></td>
                            <td class="book-title"><?= e($book['title']) ?></td>
                            <td><span class="tag"><?= e($book['genre']) ?></span></td>
                            <td class="d-none d-md-table-cell"><?= e($book['language']) ?></td>
                            <td><?= (int) $book['year_of_release'] ?></td>
                            <td class="d-none d-md-table-cell"><?= e(date('M d, Y h:i A', strtotime($book['created_at']))) ?></td>
                            <td class="actions-cell">
                                <a href="edit.php?id=<?= (int) $book['id'] ?>" class="btn btn-sm btn-outline-success">Edit</a>
                                <a href="delete.php?id=<?= (int) $book['id'] ?>" class="btn btn-sm btn-outline-danger">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php require 'footer.php'; ?>