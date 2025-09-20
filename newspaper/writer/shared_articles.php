<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
require_once 'classloader.php';

if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}
?>
<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Shared Articles - School Chronicle</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  
  <style>
    :root {
      --primary: #4A90E2;
      --secondary: #F5A623;
      --accent: #7ED321;
      --light: #F9F9FB;
      --dark: #333333;
    }
    
    body {
      font-family: "Nunito", sans-serif;
      background-color: #f5f7fa;
      color: var(--dark);
    }
    
    .navbar {
      background: linear-gradient(135deg, var(--primary) 0%, #355E3B 100%);
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .page-header {
      text-align: center;
      margin: 30px 0;
      color: var(--primary);
      font-weight: 800;
      position: relative;
    }
    
    .page-header::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background-color: var(--secondary);
      border-radius: 2px;
    }
    
    .shared-container {
      max-width: 900px;
      margin: 0 auto;
      padding: 20px;
    }
    
    .shared-card {
      background-color: white;
      border-radius: 15px;
      overflow: hidden;
      transition: all 0.3s ease;
      margin-bottom: 25px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
      border-left: 5px solid var(--accent);
    }
    
    .shared-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
    }
    
    .card-body {
      padding: 25px;
    }
    
    .article-title {
      color: var(--dark);
      font-weight: 700;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
    }
    
    .article-title i {
      color: var(--accent);
      margin-right: 10px;
      font-size: 1.5rem;
    }
    
    .article-meta {
      color: #6c757d;
      font-size: 0.9rem;
      margin-bottom: 15px;
    }
    
    .article-author {
      color: var(--primary);
      font-weight: 700;
    }
    
    .article-date {
      color: #6c757d;
    }
    
    .article-image {
      border-radius: 10px;
      margin-bottom: 15px;
      max-height: 250px;
      object-fit: cover;
      width: 100%;
    }
    
    .shared-badge {
      background-color: var(--accent);
      color: white;
      padding: 5px 12px;
      border-radius: 15px;
      font-size: 0.8rem;
      font-weight: 700;
      display: inline-block;
      margin-bottom: 15px;
    }
    
    .edit-form {
      background-color: #f8f9fa;
      border-radius: 12px;
      padding: 20px;
      margin-top: 20px;
      border-left: 4px solid var(--primary);
    }
    
    .edit-header {
      color: var(--primary);
      font-weight: 700;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
    }
    
    .edit-header i {
      margin-right: 10px;
    }
    
    .form-control {
      border-radius: 12px;
      padding: 15px;
      border: 2px solid #e1e5eb;
      transition: all 0.3s ease;
    }
    
    .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 0.2rem rgba(74, 144, 226, 0.25);
    }
    
    .btn-primary {
      background: linear-gradient(135deg, var(--primary) 0%, #2575fc 100%);
      border: none;
      border-radius: 12px;
      padding: 12px 25px;
      font-weight: 700;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(74, 144, 226, 0.4);
    }
    
    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(74, 144, 226, 0.5);
    }
    
    .custom-file-label {
      border-radius: 12px;
      padding: 15px;
      border: 2px solid #e1e5eb;
    }
    
    .custom-file-input:focus ~ .custom-file-label {
      border-color: var(--primary);
      box-shadow: 0 0 0 0.2rem rgba(74, 144, 226, 0.25);
    }
    
    .empty-state {
      text-align: center;
      padding: 40px 20px;
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }
    
    .empty-state i {
      font-size: 4rem;
      color: #ddd;
      margin-bottom: 20px;
    }
    
    .empty-state h4 {
      color: #888;
      font-weight: 600;
    }
    
    .mascot-corner {
      position: fixed;
      bottom: 20px;
      right: 20px;
      z-index: 100;
    }
    
    .mascot-corner img {
      width: 120px;
      transition: transform 0.3s ease;
    }
    
    .mascot-corner img:hover {
      transform: scale(1.05);
    }
    
    @media (max-width: 768px) {
      .shared-container {
        padding: 15px;
      }
    }
  </style>
</head>

<body>
  <?php include 'includes/navbar.php'; ?>
  
  <div class="shared-container">
    <h1 class="page-header">Shared Articles</h1>
    <p class="text-center lead">Articles shared with you for collaboration and editing</p>
    
    <?php $shared_articles = $articleObj->getSharedArticlesForUser($_SESSION['user_id']); ?>
    <?php if (empty($shared_articles)) { ?>
      <div class="empty-state">
        <i class="fas fa-share-alt"></i>
        <h4>No articles shared yet</h4>
        <p>When other writers share articles with you for collaboration, they'll appear here.</p>
      </div>
    <?php } else { ?>
      <div class="row">
        <?php foreach ($shared_articles as $article) { ?>
          <div class="col-md-12">
            <div class="shared-card">
              <div class="card-body">
                <span class="shared-badge">
                  <i class="fas fa-share-alt mr-1"></i>Shared for Collaboration
                </span>
                
                <h4 class="article-title">
                  <i class="fas fa-file-alt"></i>
                  <?php echo $article['title']; ?>
                </h4>
                
                <?php if ($article['image_path']) { ?>
                  <img src="../uploads/<?php echo $article['image_path']; ?>" class="article-image img-fluid" alt="Article Image">
                <?php } ?>
                
                <div class="article-meta">
                  <span class="article-author"><i class="fas fa-user-edit mr-1"></i>Author: <?php echo $article['author_username']; ?></span>
                  <span class="article-date ml-3"><i class="far fa-clock mr-1"></i>Shared on: <?php echo $article['shared_at']; ?></span>
                </div>
                
                <p class="card-text"><?php echo $article['content']; ?></p>
                
                <div class="edit-form">
                  <h4 class="edit-header"><i class="fas fa-edit"></i> Edit Article</h4>
                  <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                      <input type="text" class="form-control" name="title" value="<?php echo $article['title']; ?>" placeholder="Article Title">
                    </div>
                    <div class="form-group">
                      <textarea name="description" class="form-control" rows="5" placeholder="Article Content"><?php echo $article['content']; ?></textarea>
                    </div>
                    <div class="form-group">
                      <label for="category_id">Category</label>
                      <select name="category_id" class="form-control">
                        <option value="">Select Category (optional)</option>
                        <?php foreach ($articleObj->getCategories() as $cat) { ?>
                          <option value="<?php echo $cat['category_id']; ?>" <?php echo ($article['category_id'] == $cat['category_id']) ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="article_image_<?php echo $article['article_id']; ?>" name="article_image">
                        <label class="custom-file-label" for="article_image_<?php echo $article['article_id']; ?>">Change article image</label>
                      </div>
                      <?php if ($article['image_path']) { ?>
                        <small class="form-text text-muted">Current image: <?php echo $article['image_path']; ?></small>
                      <?php } ?>
                    </div>
                    <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                    <button type="submit" class="btn btn-primary float-right" name="editArticleBtn">
                      <i class="fas fa-save mr-2"></i> Save Changes
                    </button>
                    <div class="clearfix"></div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    <?php } ?>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
  
  <script>
    // Add Bootstrap custom file input functionality
    $(document).ready(function() {
      $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
      });
    });
  </script>
</body>

</html>