<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <style>
    body {
        font-family: 'Outfit', sans-serif;
        margin: 0;
        background-color: #f4f4f9;
    }

    .article-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
        padding: 20px;
        max-width: 1200px;
        margin: 40px auto;
    }

    .article-link {
        text-decoration: none;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .article-card {
        width: 100%;
        height: 100%;
        padding: 20px;
        border-radius: 15px;
        background-color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: flex-start;
    }

    .article-card.pink {
        background-color: #f8b195;
    }

    .article-card.green {
        background-color: #c8d5b9;
    }

    .article-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .topic-tag {
        background-color: #ff4081;
        color: #fff;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85em;
        font-weight: 600;
        position: absolute;
        top: 15px;
        left: 15px;
        transition: background-color 0.3s ease;
    }

    .topic-tag:hover {
        background-color: #d500f9;
    }

    .card-content {
        margin-top: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .title {
        font-size: 1.2em;
        margin: 10px 0;
        color: #27282D;
        font-weight: 700;
        transition: color 0.3s ease;
    }

    .title:hover {
        color: #ff4081;
    }

    .summary {
        font-size: 1em;
        color: #555;
        flex-grow: 1;
        line-height: 1.4;
        margin-bottom: 15px;
        transition: color 0.3s ease;
    }

    .summary:hover {
        color: #27282D;
    }

    .article-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 15px;
    }

    .engagement {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
        font-size: 0.9em;
        color: #9e9e9e;
    }

    .engagement-item {
        display: flex;
        align-items: center;
    }

    .icon {
        width: 16px;
        margin-right: 5px;
    }

    .icon-bookmark {
        width: 16px;
    }
    </style>
</head>

<body>
    <?php include 'header.view.php'; ?>
    <?php if(!empty($data['articles'])):?>
    <div class="article-grid">
        <?php foreach ($data['articles'] as $article): ?>
        <a href="<?=ROOT?>/ArticleController/fullarticle/<?=$article->id?>" class="article-link">
            <div class="article-card pink">
                <div class="topic-tag">#<?=htmlspecialchars($article->category)?></div>
                <div class="card-content">
                    <div class="title"><?=htmlspecialchars($article->title)?></div>
                    <img src="<?=ROOT . '/' . $article->cover_image?>" alt="article" class="article-image">
                    <div class="summary"><?=htmlspecialchars($article->summary)?></div>
                </div>
            </div>
        </a>
        <?php endforeach?>
    </div>
    <?php endif;?>


    <?php include 'footer.view.php'; ?>
</body>

</html>