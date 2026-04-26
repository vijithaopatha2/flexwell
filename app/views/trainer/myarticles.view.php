<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Articles</title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/myarticles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
</head>

<body>
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content" id="main-content">
        <div class="myarticle-header">
            <h1 class="heading">My Articles</h1>
            <a class="floating-btn" href="<?=ROOT?>/ArticleController/create">+ Article</a>
        </div>
        <div class="container">
            <div class="addcard">
                <div class="card-content">
                    <a href="<?=ROOT?>/ArticleController/create">
                        <i>+</i>
                        <span>Create New Article</span>
                    </a>
                </div>
            </div>

            <?php foreach ($articles as $article): ?>
            <div class="articlecard">
                <div class="card-header"
                    style="background-image: url('<?= ROOT . '/' . $article->cover_image ?>'); background-size: cover; background-position: center;">
                    <a href="<?=ROOT?>/ArticleController/edit/<?= $article->id ?>" class="edit-link" title="Edit">
                        <!-- SVG icon here -->
                        <?php if ($article->status === "draft"): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path
                                d="M3 21v-3.59L14.29 5.12a1 1 0 0 1 1.42 0l3.17 3.17a1 1 0 0 1 0 1.42L7.59 21zM21 7.41L16.59 3l2-2A1 1 0 0 1 20.41 1H23v2.59a1 1 0 0 1-.59.83z">
                            </path>
                        </svg>
                        <?php endif; ?>

                    </a>
                </div>

                <div class="card-body">
                    <div class="card-head">
                        <div class="badge"><?=htmlspecialchars($article->status)?></div>
                        <div class="category-badge"><?= ucfirst($article->category) ?></div>
                    </div>
                    <div class="card-title"><?= htmlspecialchars($article->title) ?></div>
                    <!-- Here's the part you're asking about -->
                    <div class="card-subtitle">
                        <?php
                    $created = new DateTime($article->created_at);
                    $now = new DateTime();
                    $interval = $created->diff($now);
                    echo 'Created: ' . $interval->format('%a days ago');
                    ?>
                    </div>
                    <div class="card-text">
                        <?= nl2br(substr($article->summary, 0, 300)) ?>...
                        <a href="<?=ROOT?>/ArticleController/FullArticle/<?= $article->id ?>">read more...</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </div>
</body>

</html>