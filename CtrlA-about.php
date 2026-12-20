<?php
  require_once 'session.php';
?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us • Ctrl A</title>
    <link rel="icon" type="image/x-icon" href="Icons/favicon.svg">

    <!--Boostrap Links-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!--CSS-->
    <link rel="stylesheet" href="CSS/about.css">
    <link rel="stylesheet" href="CSS/pages.css">
  
  </head>
  <body>
    <div class="header">
    <a href="index.php" style="text-decoration:none">
    <div class="logo">
        <img src="Icons/ctrlA.svg" alt="Ctrl A Logo">
        <h1>Ctrl A</h1>
    </div>
    </a>
    <div class="header-items">
    <a href="index.php">Home</a>
    <div class="dropdown">
        <a href="index.php#collection">Collection ▾</a>
        <div class="dropdown-content">
        <a href="CtrlA-60ace.php">60% Ace</a>
        <a href="CtrlA-65jack.php">65% Jack</a>
        <a href="CtrlA-75knave.php">75% Knave</a>
        <a href="CtrlA-80joker.php">80% Joker</a>
        <a href="CtrlA-96queen.php">96% Queen</a>
        <a href="CtrlA-100king.php">100% King</a>
        </div>
    </div>
    <a href="CtrlA-about.php">About Us</a>
    
    <!-- Cart button -->
    <button type="button" class="signup-btn" aria-label="Cart" onclick="window.location.href='cart.html';">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-label="Shopping Cart">
        <circle cx="8" cy="21" r="1" />
        <circle cx="19" cy="21" r="1" />
        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
      </svg>
    </button>
    
    <!-- Sign-up button -->
      <?php 
        if (isset($_SESSION['user_id'])): ?>
        <a href="<?= !empty($_SESSION['admin']) ? 'merchant-dashboard.php' : 'user_profile.php' ?>" class="signup-btn" aria-label="My profile">
          <svg fill="white" width="25" height="25" viewBox="0 0 16 16" aria-hidden="true">
            <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
          </svg>
        </a>
      <?php else: ?>
        <button type="button" class="signup-btn" data-bs-toggle="modal" data-bs-target="#signin-modal" aria-label="Sign up">          
          <svg fill="white" width="25" height="25" viewBox="0 0 16 16" aria-hidden="true">            
            <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
          </svg>
        </button>
      <?php endif; ?>
    </div>
    </div>

    <!-- Sign-Up Modal -->
    <div class="modal fade" tabindex="-1" id="signin-modal">
      <div class="modal-dialog">
        <div class="modal-content rounded-4 shadow">
          <div class="modal-header p-5 pb-4 border-bottom-0">
            <h3 class="m-text">Log-in</h3>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body p-5 pt-0">
            <form action="signup.php" method="post">
              <div class="form-floating mb-3">
                <input type="email" name="email" class="form-control rounded-3" id="floatingInput" placeholder="name@example.com">
                <label for="floatingInput">Email address</label>
              </div>
              <div class="form-floating mb-3">
                <input type="password" name="password" class="form-control rounded-3" id="floatingPassword" placeholder="Password">
                <label for="floatingPassword">Password</label>
              </div>
              <button class="w-100 mb-2 btn btn-lg rounded-3 m-btn" name="login" type="submit">Log-in</button>
              <small class="text-body-secondary">New User? </small><a href = "sign-up.php" class = "newuser">  Create Account</a>
            </form>
          </div>
        </div>
      </div>
    </div>
    <!-- Sign-Up Modal END -->
     
    <div class="title">ABOUT US</div>
    <div class="content">
      This is a student-made website intended for academic purposes only and not for commercial sale.
      The keyboards used can be purchased from the actual websites.
      They are linked in the references below, along with other resources used to make this website come to life.
    </div>
    <div class="references">
      <div class="label1">References</div>
      <ul class="bullet">
        <li>Keychron</li>
        <li>Patswerk</li>
        <li>RedragonShop</li>
        <li>RK Gaming Store</li>
        <li>SVG Icons - Free and Open Source SVG Vectors Icons</li>
        <li>W3Schools</li>
      </ul>
    </div>
    </div>
    <div class="content">
      <div class="label2">Made by:</div>
      <div class="label3" style="text-align: center;">
        ALVAREZ, Ice D.<br>
        MANGALINDAN, Grethel Faye P.<br>
        NONATO, Vitorio Alfonso F.<br>
        SANTOS, Irish Joy M.
      </div>
    </div>
    <div class="footer">
      <div>
        <span class="serif" style="font-size: 1.75em; letter-spacing: -0.05em;">Ctrl <span class="gradient">A</span></span><br>
        Select <b>All</b>. Be the <b>Ace</b>.
      </div>
      <div align="center">
        <img src="Icons/allsuits.svg" style="max-height:35px;">
      </div>
      <div class="social" align="right">
        Follow us on social media!<br>
        <a href="https://www.facebook.com" target="_blank"><img src="Icons/facebook.svg"></a>
        <a href="https://www.instagram.com" target="_blank"><img src="Icons/instagram.svg"></a>
        <a href="https://www.tiktok.com" target="_blank"><img src="Icons/tiktok.svg"></a>
      </div>
    </div>

   <!--bootstrap js-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>