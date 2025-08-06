<?php if (!empty($posts)): ?>
    <?php foreach ($posts as $post): ?>
        <div class="container my-3 card bg-light">
            <div class="py-2">
                <h1 class="display-6 mb-3"><?= htmlspecialchars($post['title']) ?></h1>
                <div class="d-flex justify-content-between small text-muted mb-2 mx-4">
                    <p><?= \App\Model\User::getUsernameById($post['author_id']) ?></p>
                    <p><?= htmlspecialchars($post['created_at']) ?></p>
                </div>
                <?php if (!empty($post['image'])): ?>
                    <div>
                        <img src="data:<?= $post['image_type'] ?>;base64,<?= base64_encode($post['image']) ?>"
                             class="img-fluid rounded mb-4 w-100" alt="Obrazek wpisu">
                    </div>
                <?php endif; ?>
                <p class="lead text-justify pt-2 mt-3">
                    <?= nl2br(htmlspecialchars($post['content'])) ?>
                </p>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="container mt-5">
        <div class="alert alert-info text-center">
            Brak postów w bazie. Dodaj pierwszy post aby zacząć!
        </div>
    </div>
<?php endif; ?>
