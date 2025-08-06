<section class="container mt-5 card bg-light py-2">
        <h1 class="display-6 mb-3">Dodaj wpis</h1>
        <div class="py-2">
            <div class="">
                <form action="index.php?action=store" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Tytuł wpisu</label>
                        <input type="text" class="form-control" id="title" name="title">
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label">Treść wpisu</label>
                        <textarea class="form-control" id="content" name="content" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Obrazek wpisu</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>
                    <div class="text-center">
                        <input type="submit" class="btn btn-primary w-50" value="Opublikuj wpis" />
                    </div>
                </form>
            </div>
            
        </div>

    </section>
    <section class="container mt-5 card bg-light">
        <h1 class="display-6 mb-3">Usuń wpis</h1>
        <div class="py-2 mb-2">
        <form action="index.php?action=delete" method="post" enctype="multipart/form-data">
            <label for="posts" class="py-2">Wybierz post:</label>

            <select class="form-select mb-3" id="posts" name="deleteId">
                <?php foreach ($posts as $post) { ?>
                    <option value="<?php echo $post['id'] ?>">
                        <?php echo htmlspecialchars($post['title'] . ' - ' . $post['created_at']); ?>
                    </option>
                <?php } ?>
            </select>

            <div class="text-center">
                <input type="submit" class="btn btn-primary w-50" value="Usuń wpis" name="deletePost"/>
            </div>
        </form>
        
        </div>

    </section>

     <?php if (!empty($message)): ?>
                <div class="alert alert-success text-center mt-2">
                    <?= htmlspecialchars($message) ?>
                </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
                <div class="alert alert-danger text-center">
                    <?= htmlspecialchars($error) ?>
                </div>
        <?php endif; ?>