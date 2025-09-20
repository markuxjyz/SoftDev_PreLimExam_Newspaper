<nav class="navbar navbar-expand-lg navbar-dark p-3" style="background: linear-gradient(135deg, #4A90E2 0%, #355E3B 100%);">
  <a class="navbar-brand d-flex align-items-center" href="index.php">
    <i class="fas fa-user-shield mr-2"></i>
    <span>Admin Dashboard</span>
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center" href="articles_from_students.php">
          <i class="fas fa-clock mr-2"></i>
          <span>Pending Articles</span>
          <?php
          $pending_articles = array_filter($articleObj->getArticles(), function($article) {
            return $article['is_active'] == 0;
          });
          $pending_count = count($pending_articles);
          if ($pending_count > 0) {
            echo '<span class="badge badge-warning badge-pill ml-2">' . $pending_count . '</span>';
          }
          ?>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center" href="articles_submitted.php">
          <i class="fas fa-newspaper mr-2"></i>
          <span>Published Articles</span>
          <?php
          $published_articles = array_filter($articleObj->getArticles(), function($article) {
            return $article['is_active'] == 1;
          });
          $published_count = count($published_articles);
          if ($published_count > 0) {
            echo '<span class="badge badge-success badge-pill ml-2">' . $published_count . '</span>';
          }
          ?>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center" href="edit_requests.php">
          <i class="fas fa-edit mr-2"></i>
          <span>Edit Requests</span>
          <?php
          $edit_requests = $articleObj->getEditRequestsForAuthor($_SESSION['user_id']);
          $pending_requests = array_filter($edit_requests, function($request) {
            return $request['status'] == 'pending';
          });
          $requests_count = count($pending_requests);
          if ($requests_count > 0) {
            echo '<span class="badge badge-info badge-pill ml-2">' . $requests_count . '</span>';
          }
          ?>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center" href="notifications.php">
          <i class="fas fa-bell mr-2"></i>
          <span>Notifications</span>
          <?php
          $unread_notifications = $articleObj->getNotificationsByUserID($_SESSION['user_id']);
          $unread_count = 0;
          foreach ($unread_notifications as $notification) {
            if ($notification['is_read'] == 0) {
              $unread_count++;
            }
          }
          if ($unread_count > 0) {
            echo '<span class="badge badge-danger badge-pill ml-2">' . $unread_count . '</span>';
          }
          ?>
        </a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-user-circle mr-2"></i>
          <span><?php echo $_SESSION['username']; ?></span>
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="core/handleForms.php?logoutUserBtn=1">
            <i class="fas fa-sign-out-alt mr-2"></i>Logout
          </a>
        </div>
      </li>
    </ul>
  </div>
</nav>

<style>
.navbar {
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  font-family: 'Nunito', sans-serif;
}

.navbar-brand {
  font-weight: 800;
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

.badge-pill {
  font-size: 0.7rem;
  padding: 0.25rem 0.5rem;
}

.dropdown-menu {
  border: none;
  border-radius: 15px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
  overflow: hidden;
}

.dropdown-item {
  padding: 0.75rem 1.5rem;
  transition: all 0.3s ease;
}

.dropdown-item:hover {
  background: linear-gradient(135deg, #4A90E2 0%, #355E3B 100%);
  color: white;
}

.navbar-toggler {
  border: none;
}

.navbar-toggler:focus {
  outline: none;
}

@media (max-width: 992px) {
  .navbar-nav {
    padding: 15px 0;
  }
  
  .nav-link {
    margin: 5px 0;
  }
  
  .dropdown-menu {
    margin-top: 10px;
  }
}
</style>

<!-- Include Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Include Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">