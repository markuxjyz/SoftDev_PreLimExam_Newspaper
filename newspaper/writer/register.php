<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Writer Registration - School Chronicle</title>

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
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    
    .register-container {
      background-color: white;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
      max-width: 1000px;
      width: 100%;
    }
    
    .register-left {
      background: linear-gradient(135deg, var(--primary) 0%, #2575fc 100%);
      color: white;
      padding: 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }
    
    .register-left::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('https://www.transparenttextures.com/patterns/absurdity.png');
      opacity: 0.05;
    }
    
    .register-right {
      padding: 40px;
    }
    
    .school-logo {
      text-align: center;
      margin-bottom: 30px;
    }
    
    .school-logo i {
      font-size: 3.5rem;
      color: var(--primary);
      background-color: rgba(74, 144, 226, 0.1);
      padding: 20px;
      border-radius: 50%;
    }
    
    .welcome-title {
      font-weight: 800;
      color: var(--primary);
      margin-bottom: 10px;
      font-size: 2rem;
    }
    
    .welcome-subtitle {
      color: #6c757d;
      margin-bottom: 30px;
    }
    
    .form-group {
      margin-bottom: 25px;
      position: relative;
    }
    
    .form-group label {
      font-weight: 600;
      margin-bottom: 8px;
      color: #495057;
      display: flex;
      align-items: center;
    }
    
    .form-group label i {
      margin-right: 10px;
      color: var(--primary);
    }
    
    .form-control {
      padding: 15px 15px 15px 45px;
      border-radius: 12px;
      border: 2px solid #e1e5eb;
      font-size: 1rem;
      transition: all 0.3s ease;
    }
    
    .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 0.2rem rgba(74, 144, 226, 0.25);
    }
    
    .input-icon {
      position: absolute;
      left: 15px;
      top: 42px;
      color: #6c757d;
    }
    
    .btn-register {
      background: linear-gradient(135deg, var(--primary) 0%, #2575fc 100%);
      color: white;
      border: none;
      padding: 15px 30px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 1.1rem;
      width: 100%;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(74, 144, 226, 0.4);
    }
    
    .btn-register:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(74, 144, 226, 0.5);
    }
    
    .alert-box {
      padding: 15px;
      border-radius: 12px;
      margin-bottom: 25px;
      font-weight: 600;
      display: flex;
      align-items: center;
    }
    
    .alert-success {
      background-color: rgba(126, 211, 33, 0.2);
      color: #4caf50;
      border: 2px solid #4caf50;
    }
    
    .alert-error {
      background-color: rgba(244, 67, 54, 0.2);
      color: #f44336;
      border: 2px solid #f44336;
    }
    
    .alert-box i {
      margin-right: 10px;
      font-size: 1.2rem;
    }
    
    .mascot {
      text-align: center;
      margin-top: 20px;
    }
    
    .mascot img {
      max-width: 120px;
    }
    
    .feature-list {
      list-style-type: none;
      padding: 0;
      margin-top: 30px;
    }
    
    .feature-list li {
      margin-bottom: 15px;
      display: flex;
      align-items: center;
    }
    
    .feature-list i {
      background-color: rgba(255, 255, 255, 0.2);
      padding: 10px;
      border-radius: 50%;
      margin-right: 15px;
      font-size: 1.2rem;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .login-link {
      text-align: center;
      margin-top: 20px;
    }
    
    @media (max-width: 768px) {
      .register-left {
        padding: 30px 20px;
      }
    }
  </style>
</head>

<body>
  <div class="register-container">
    <div class="row no-gutters">
      <!-- Left side with information -->
      <div class="col-md-5 register-left">
        <h2 class="font-weight-bold">Join Our Writing Community</h2>
        <p>Become a writer for our school newspaper and share your stories with the community.</p>
        
        <ul class="feature-list">
          <li><i class="fas fa-pencil-alt"></i> Create engaging articles</li>
          <li><i class="fas fa-users"></i> Join a community of writers</li>
          <li><i class="fas fa-share-alt"></i> Share your ideas and stories</li>
          <li><i class="fas fa-trophy"></i> Develop your writing skills</li>
        </ul>
        
        <div class="mascot">
          <img src="/newspaper/Icon/Owl On A Limb PNG, Owl Lover Digital Download, Cute Owl Sublimation Design, Kids Owls Clipart, Ch___.png" alt="Scribble the Owl Mascot" alt="Scribble the Owl" class="img-fluid">
        </div>
      </div>
      
      <!-- Right side with form -->
      <div class="col-md-7 register-right">
        <div class="school-logo">
          <i class="fas fa-feather-alt"></i>
        </div>
        
        <h1 class="welcome-title">Writer Registration</h1>
        <p class="welcome-subtitle">Create your writer account</p>
        
        <!-- Message Display -->
        <?php
        if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
          if ($_SESSION['status'] == "200") {
            echo '<div class="alert-box alert-success">';
            echo '<i class="fas fa-check-circle"></i> ' . $_SESSION['message'];
            echo '</div>';
          } else {
            echo '<div class="alert-box alert-error">';
            echo '<i class="fas fa-exclamation-circle"></i> ' . $_SESSION['message'];
            echo '</div>';
          }
          unset($_SESSION['message']);
          unset($_SESSION['status']);
        }
        ?>
        
        <form action="core/handleForms.php" method="POST">
          <div class="form-group">
            <label for="username"><i class="fas fa-user"></i> Username</label>
            <div class="position-relative">
              <i class="fas fa-user input-icon"></i>
              <input type="text" class="form-control" name="username" placeholder="Choose a username" required>
            </div>
          </div>
          
          <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
            <div class="position-relative">
              <i class="fas fa-envelope input-icon"></i>
              <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
            </div>
          </div>
          
          <div class="form-group">
            <label for="password"><i class="fas fa-lock"></i> Password</label>
            <div class="position-relative">
              <i class="fas fa-lock input-icon"></i>
              <input type="password" class="form-control" name="password" placeholder="Create a password" required>
            </div>
          </div>
          
          <div class="form-group">
            <label for="confirm_password"><i class="fas fa-lock"></i> Confirm Password</label>
            <div class="position-relative">
              <i class="fas fa-lock input-icon"></i>
              <input type="password" class="form-control" name="confirm_password" placeholder="Confirm your password" required>
            </div>
          </div>
          
          <button type="submit" class="btn btn-register" name="insertNewUserBtn">
            <i class="fas fa-user-plus mr-2"></i> Register Now
          </button>
          
          <div class="login-link">
            <p class="mt-3">Already have an account? <a href="login.php" class="text-primary font-weight-bold">Login here</a></p>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
</body>

</html>