<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Article</title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/createeditarticle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
    <script src="<?=ROOT?>/assets/js/Trainer/articles.js"></script>
</head>

<body>
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content">
        <h1>Create Article</h1>
        <form action="<?=ROOT?>/ArticleController/create" method="POST" enctype="multipart/form-data"
            class="article-form">
            <div class="form-group">
                <label for="title">Article Title:</label>
                <input type="text" id="title" name="title" required class="form-input">
            </div>

            <div class="form-group">
                <label for="summary">Summary:</label>
                <textarea id="summary" name="summary" rows="3" required class="form-input"></textarea>
            </div>

            <div class="form-group">
                <label for="content">Article Content:</label>
                <textarea id="content" name="content" rows="10" required class="form-input rich-editor"></textarea>
            </div>

            <div class="form-group">
                <label for="cover_image">Cover Image:</label>
                <input type="file" id="cover_image" name="cover_image" accept="image/*" class="form-input">
            </div>

            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" required class="form-input">
                    <option value="">Select a category</option>
                    <option value="nutrition">Nutrition</option>
                    <option value="workout">Workout</option>
                    <option value="lifestyle">Lifestyle</option>
                    <option value="motivation">Motivation</option>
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