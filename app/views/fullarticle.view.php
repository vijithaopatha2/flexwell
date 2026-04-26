<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metro Cash & Carry Restaurant</title>
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/fullarticle.css">
</head>

<body>
    <button onclick="window.history.back()" class="back-btn">
        ← Back
    </button>
    <header class="hero"
        style="background-image: url('<?= ROOT . '/' . $data['article'][0]->cover_image ?>'); background-size: cover; background-position: center;">
        <div class="overlay">
            <h1><?= htmlspecialchars($data['article'][0]->category) ?></h1>
        </div>
    </header>

    <section class="testimonial">
        <div class="testimonial-content">
            <!--<img src="profile-placeholder.jpg" alt="Person's profile picture" class="profile-pic">-->
            <blockquote>
                <?= htmlspecialchars($data['article'][0]->title) ?>
            </blockquote>
            <p class="author"><?= htmlspecialchars($data['article'][0]->summary) ?></p>
        </div>
    </section>

    <main class="article">
        <p>
            <?= nl2br(htmlspecialchars($data['article'][0]->content)) ?>
        </p>
    </main>
</body>

</html>