<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
require_once 'writer/classloader.php'; // Using writer's classloader for consistency
?>
<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;800&family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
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
      background-color: var(--light);
      color: var(--dark);
    }
    
    .navbar {
      background: linear-gradient(135deg, var(--primary) 0%, #355E3B 100%);
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .navbar-brand {
      font-weight: 800;
      font-size: 1.8rem;
      display: flex;
      align-items: center;
    }
    
    .navbar-brand i {
      margin-right: 10px;
      font-size: 1.5rem;
    }
    
    .nav-link {
      font-weight: 600;
      padding: 0.5rem 1rem !important;
      margin: 0 5px;
      border-radius: 20px;
      transition: all 0.3s ease;
    }
    
    .nav-link:hover {
      background-color: rgba(255, 255, 255, 0.2);
      transform: translateY(-2px);
    }
    
    .badge-notification {
      background-color: var(--secondary);
      color: white;
      border-radius: 50%;
      padding: 0.25rem 0.5rem;
      font-size: 0.7rem;
      margin-left: 5px;
    }
    
    .hero-section {
      background: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80') no-repeat center center;
      background-size: cover;
      padding: 80px 0;
      text-align: center;
      color: white;
      position: relative;
    }
    
    .hero-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(rgba(74, 144, 226, 0.7), rgba(53, 94, 59, 0.7));
    }
    
    .hero-content {
      position: relative;
      z-index: 1;
    }
    
    .display-4 {
      font-weight: 800;
      margin-bottom: 20px;
      color: var(--primary);
    }
    
    .section-title {
      position: relative;
      display: inline-block;
      margin-bottom: 30px;
      font-weight: 800;
      color: var(--primary);
    }
    
    .section-title::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 4px;
      background-color: var(--secondary);
      border-radius: 2px;
    }
    
    .card {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      transition: all 0.3s ease;
      margin-bottom: 25px;
      box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }
    
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
    }
    
    .card-header {
      background: linear-gradient(to right, var(--primary), var(--accent));
      color: white;
      font-weight: 700;
      border: none;
      padding: 15px 20px;
    }
    
    .card-body {
      padding: 25px;
    }
    
    .role-card {
      text-align: center;
      padding: 20px;
      height: 100%;
    }
    
    .role-icon {
      font-size: 3rem;
      color: var(--primary);
      margin-bottom: 15px;
    }
    
    .article-card {
      border-left: 5px solid var(--primary);
    }
    
    .admin-article {
      border-left: 5px solid var(--secondary);
    }
    
    /* Article image styling */
    .article-card img {
      width: 100%;
      height: auto;
      max-height: 400px;
      object-fit: cover;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
      margin: 15px 0;
    }
    
    .article-card img:hover {
      transform: scale(1.02);
    }
    
    .mascot {
      position: fixed;
      bottom: 20px;
      right: 20px;
      width: 120px;
      z-index: 100;
    }
    
    .btn-primary {
      background-color: var(--primary);
      border: none;
      border-radius: 25px;
      padding: 10px 25px;
      font-weight: 700;
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      background-color: #3a7bc8;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(74, 144, 226, 0.4);
    }
    
    .welcome-banner {
      background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
      color: white;
      padding: 15px 25px;
      border-radius: 12px;
      margin: 30px 0;
      text-align: center;
    }
    
    .featured-articles {
      background-color: white;
      padding: 40px 0;
      border-radius: 15px;
      margin: 30px 0;
    }
    
    .article-meta {
      color: #6c757d;
      font-size: 0.9rem;
      margin-bottom: 10px;
    }
    
    .article-author {
      color: var(--primary);
      font-weight: 700;
    }
    
    .article-date {
      color: #6c757d;
    }
    
    .admin-badge {
      background-color: var(--secondary);
      color: white;
      padding: 3px 10px;
      border-radius: 15px;
      font-size: 0.8rem;
      font-weight: 700;
      display: inline-block;
      margin-bottom: 10px;
    }
  </style>
</head>

<body>
  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark p-3">
    <a class="navbar-brand" href="#">
      <i class="fas fa-newspaper"></i>School Chronicle
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ml-auto">
        <?php if ($userObj->isLoggedIn()) { ?>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo ($userObj->isAdmin()) ? 'admin/index.php' : 'writer/index.php'; ?>">
              <i class="fas fa-tachometer-alt mr-1"></i>Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo ($userObj->isAdmin()) ? 'admin/notifications.php' : 'writer/notifications.php'; ?>">
              <i class="fas fa-bell mr-1"></i>Notifications
              <?php
              $unread_notifications = $articleObj->getNotificationsByUserID($_SESSION['user_id']);
              $unread_count = 0;
              foreach ($unread_notifications as $notification) {
                if ($notification['is_read'] == 0) {
                  $unread_count++;
                }
              }
              if ($unread_count > 0) {
                echo '<span class="badge badge-notification">' . $unread_count . '</span>';
              }
              ?>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo ($userObj->isAdmin()) ? 'admin/core/handleForms.php?logoutUserBtn=1' : 'writer/core/handleForms.php?logoutUserBtn=1'; ?>">
              <i class="fas fa-sign-out-alt mr-1"></i>Logout
            </a>
          </li>
        <?php } else { ?>
          <li class="nav-item">
            <a class="nav-link" href="writer/login.php">
              <i class="fas fa-pencil-alt mr-1"></i>Writer Login
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="admin/login.php">
              <i class="fas fa-user-shield mr-1"></i>Admin Login
            </a>
          </li>
        <?php } ?>
      </ul>
    </div>
  </nav>

  <!-- Hero Section -->
  <div class="hero-section">
    <div class="container">
      <div class="hero-content">
        <h1 class="display-4 text-white">Welcome to School Chronicle!</h1>
        <p class="lead">Your platform for sharing stories, ideas, and school news</p>
        <?php if (!$userObj->isLoggedIn()) { ?>
          <div class="mt-4">
            <a href="writer/login.php" class="btn btn-light btn-lg mr-2"><i class="fas fa-pencil-alt mr-2"></i>Writer Login</a>
            <a href="admin/login.php" class="btn btn-outline-light btn-lg"><i class="fas fa-user-shield mr-2"></i>Admin Login</a>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>

  <div class="container py-5">
    <!-- Welcome Message -->
    <div class="welcome-banner">
      <h2><i class="fas fa-graduation-cap mr-2"></i>Hello there and welcome to our school newspaper!</h2>
      <p class="mb-0">Share your stories, read the latest news, and be part of our writing community</p>
    </div>

    <!-- Roles Section -->
    <h2 class="section-title text-center my-5">Get Involved</h2>
    <div class="row">
      <div class="col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-header text-center">
            <h3 class="mb-0"><i class="fas fa-pencil-alt mr-2"></i>Writer</h3>
          </div>
          <div class="card-body role-card">
            <div class="role-icon">
              <i class="fas fa-feather-alt"></i>
            </div>
            <p>As a writer for our school newspaper, you'll have the opportunity to express your creativity, report on school events, and share stories that matter to our community. Whether you're interested in sports, arts, or news, your voice is important!</p>
            <?php if (!$userObj->isLoggedIn()) { ?>
              <a href="writer/login.php" class="btn btn-primary mt-2">Become a Writer</a>
            <?php } ?>
          </div>
        </div>
      </div>
      <div class="col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-header text-center">
            <h3 class="mb-0"><i class="fas fa-user-shield mr-2"></i>Admin</h3>
          </div>
          <div class="card-body role-card">
            <div class="role-icon">
              <i class="fas fa-tasks"></i>
            </div>
            <p>Our administrators play a crucial role in maintaining the quality and vision of our school newspaper. They guide our editorial process, manage published content, and ensure that our publication reflects the values and standards of our school community.</p>
            <?php if (!$userObj->isLoggedIn()) { ?>
              <a href="admin/login.php" class="btn btn-primary mt-2">Admin Portal</a>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Featured Articles -->
    <div class="featured-articles">
      <div class="container">
        <h2 class="section-title text-center mb-5">Latest Articles</h2>
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <?php $articles = $articleObj->getActiveArticles(); ?>
            <?php if (!empty($articles)): ?>
              <?php foreach ($articles as $article) { ?>
                <div class="card article-card <?php echo ($article['is_admin'] == 1) ? 'admin-article' : ''; ?>">
                  <div class="card-body">
                    <?php if ($article['is_admin'] == 1) { ?>
                      <div class="admin-badge">
                        <i class="fas fa-star mr-1"></i>Message From Admin
                      </div>
                    <?php } ?>
                    <h3 class="card-title"><?php echo $article['title']; ?></h3>
                    <div class="article-meta">
                      <span class="article-author"><i class="fas fa-user mr-1"></i><?php echo $article['username']; ?></span>
                      <span class="article-date ml-3"><i class="far fa-clock mr-1"></i><?php echo $article['created_at']; ?></span>
                      <?php if (!empty($article['category_name'])) { ?>
                        <span class="ml-3 badge badge-info"><i class="fas fa-tag mr-1"></i><?php echo $article['category_name']; ?></span>
                      <?php } ?>
                    </div>
                    <?php if ($article['image_path']) { ?>
                      <img src="uploads/<?php echo $article['image_path']; ?>" class="img-fluid" alt="Article Image">
                    <?php } ?>
                    <p class="card-text"><?php echo $article['content']; ?> </p>
                    <div class="d-flex justify-content-end">
                      <button class="btn btn-sm btn-outline-primary mr-2"><i class="far fa-thumbs-up mr-1"></i>Like</button>
                      <button class="btn btn-sm btn-outline-secondary"><i class="far fa-comment mr-1"></i>Comment</button>
                    </div>
                  </div>
                </div>
              <?php } ?>
            <?php else: ?>
              <div class="text-center py-4">
                <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                <h4>No articles yet</h4>
                <p>Be the first to share a story!</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Mascot -->
  <div class="mascot">
    <img src="/newspaper/Icon/Owl On A Limb PNG, Owl Lover Digital Download, Cute Owl Sublimation Design, Kids Owls Clipart, Ch___.png" alt="Scribble the Owl Mascot" class="img-fluid">
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-white py-4 mt-5">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <h5><i class="fas fa-newspaper mr-2"></i>School Chronicle</h5>
          <p>Your school's premier news platform</p>
        </div>
        <div class="col-md-6 text-right">
          <p>Made with <i class="fas fa-heart text-danger"></i> for students</p>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
</body>

</html>