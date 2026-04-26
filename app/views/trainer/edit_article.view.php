<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Exercise</title>
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/createeditarticle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>

<body>
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content">
        <h1>Edit Exercise</h1>
        <form action="<?=ROOT?>/ArticleController/edit/<?=$data['article'][0]->id?>" method="POST"
            enctype="multipart/form-data" class="article-form">

            <div class="form-group">
                <label for="title">Article Title:</label>
                <input type="text" id="title" name="title" required class="form-input"
                    value="<?=htmlspecialchars($data['article'][0]->title)?>">
            </div>

            <div class="form-group">
                <label for="summary">Summary:</label>
                <textarea id="summary" name="summary" rows="3" required
                    class="form-input"><?=htmlspecialchars($data['article'][0]->summary)?></textarea>
            </div>

            <div class="form-group">
                <label for="content">Article Content:</label>
                <textarea id="content" name="content" rows="10" required
                    class="form-input rich-editor"><?=htmlspecialchars($data['article'][0]->content)?></textarea>
            </div>


            <div class="form-group">
                <label for="cover_image">Cover Image:</label>
                <?php if(!empty($data['article'][0]->cover_image)):?>
                <?php 
                    $filename = basename($data['article'][0]->cover_image);
                    error_log("Image path debug: " . print_r([
                        'full_path' => $data['article'][0]->cover_image,
                        'filename' => $filename,
                        'constructed_url' => ROOT . '/public/uploads/articles/' . $filename
                    ], true));
                    ?>
                <div class="current-image">
                    <img src="<?=ROOT?>/uploads/articles/<?=$filename?>" alt="Current article image"
                        onerror="console.error('Failed to load:', this.src)">
                </div>
                <?php endif; ?>
                <input type="file" id="cover_image" name="cover_image" accept="image/*" class="form-input">
            </div>

            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" required class="form-input">
                    <option value="" <?=empty($data['article'][0]->category) ? 'selected' : ''?>>Select a Category
                    </option>
                    <option value="nutrition" <?= $data['article'][0]->category == 'Nutrition' ? 'selected' : '' ?>>
                        Nutrition</option>
                    <option value="workout" <?= $data['article'][0]->category == 'Workout' ? 'selected' : '' ?>>Workout
                    </option>
                    <option value="lifestyle" <?= $data['article'][0]->category == 'Lifestyle' ? 'selected' : '' ?>>
                        Lifestyle</option>
                    <option value="motivation" <?= $data['article'][0]->category == 'Motivation' ? 'selected' : '' ?>>
                        Motivation</option>
                </select>
            </div>


            <div class="form-actions">
                <div>
                    <button type="button" class="closeBtn" onclick="history.back()">Close</button>
                </div>
                <div>
                    <button type="submit" name="action" value="publish" class="submit-btn">Publish Article</button>
                    <button type="submit" name="action" value="draft" class="save-draft-btn">Save as Draft</button>
                </div>
            </div>
        </form>
    </div>
</body>

</html>