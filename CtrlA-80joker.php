<?php
  require_once 'session.php';
?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <title>The Joker Series • Ctrl A</title>

    <link rel="icon" type="image/x-icon" href="Icons/favicon.svg">
    
    <!--Boostrap Links-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!--CSS-->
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
    <button type="button" class="signup-btn" aria-label="Cart" onclick="window.location.href='cart.php';">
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
     
    <div class="container1">
      <div class="imgcon">
        <img src="Images/frame-top.png" class="frame" style="top: 0">
        <img src="Images/frame-bottom.png" class="frame" style="bottom: 0">
        <img src="Images/80joker_image.jpg" width="100%">
      </div>
      <div class="details">
        <h1>The Joker Series by Ctrl <span class="gradient">A</span></h1>
        <p>80% Keyboard | 87-key Keyboard | Tenkeyless Keyboard</p>
        <h4 id="product-price">₱ 0</h4>
        <p>Keycaps Theme:</p>
        <form action="add_to_cart.php" method="post">
          <input type="hidden" name="case_id" value="80">
          <div class="button-options">
            <input type="radio" name="theme" id="heart" value="Heart" checked>
            <label for="heart">Heart</label>
            <input type="radio" name="theme" id="club" value="Club">
            <label for="club">Club</label>
            <input type="radio" name="theme" id="diamond" value="Diamond">
            <label for="diamond">Diamond</label>
            <input type="radio" name="theme" id="spade" value="Spade">
            <label for="spade">Spade</label>
          </div>
          <p>Keycaps Profile:</p>
          <div class="button-options">
            <input type="radio" name="profile" id="cherry" value="Cherry" checked>
            <label for="cherry">Cherry</label>
            <input type="radio" name="profile" id="oem" value="OEM">
            <label for="oem">OEM</label>
            <input type="radio" name="profile" id="sa" value="SA">
            <label for="sa">SA</label>
            <input type="radio" name="profile" id="xda" value="XDA">
            <label for="xda">XDA</label>
            <input type="radio" name="profile" id="dsa" value="DSA">
            <label for="dsa">DSA</label>
          </div>
          <p>Switch Type:</p>
          <div class="button-options">
            <input type="radio" name="switch" id="linear" value="Linear" checked>
            <label for="linear">Linear</label>
            <input type="radio" name="switch" id="tactile" value="Tactile">
            <label for="tactile">Tactile</label>
            <input type="radio" name="switch" id="clicky" value="Clicky">
            <label for="clicky">Clicky</label>
            <input type="radio" name="switch" id="silent" value="Silent">
            <label for="silent">Silent</label>
          </div>
          <hr>
          <div class="order-row" align="right" style="padding: 0px">
            <div class="qtybuttons">
                <span class="minus">–</span>
                <span class="num">1</span>
                <span class="plus">+</span>
                <input type="hidden" name="quantity" value="1" id="quantity">
            </div>
            <button type="submit" name="add" value="80" class="addcart">Add to cart</button>
            <?php include 'order-success-modal.php' ?>
            <button type="submit" name="order" value="80" class="placeorder">Buy now</button>
          </div>
        </form>
      </div>
    </div>
    
    <div class="container2" align="center">
      <hr width="70%">
      <p style="font-weight:bold; max-width:20cm">The cards have been shuffled and this keyboard is closer to being in your grasp! This layout features a compact design with almost full functionality, which is perfect for smaller spaces.</p>
      <hr width="70%">
    </div>
    
    <div class="container3">
      <h2 style="color:white">Keycaps Theme</h2>
      <div class="keys">
        <div>
          <img src="Images/keys-heart.jpg">
          <p>Heart</p>
        </div>
        <div>
          <img src="Images/keys-club.jpg">
          <p>Club</p>
        </div>
        <div>
          <img src="Images/keys-diamond.jpg">
          <p>Diamond</p>
        </div>
        <div>
          <img src="Images/keys-spade.jpg">
          <p>Spade</p>
        </div>
      </div>
      <h2 style="color:white">Keycaps Profile</h2>
      <div class="profile">
        <div>
          <img src="Images/profile-cherry.png">
          <p>Cherry</p>
        </div>
        <div>
          <img src="Images/profile-oem.png">
          <p>OEM</p>
        </div>
        <div>
          <img src="Images/profile-SA.png">
          <p>SA</p>
        </div>
        <div>
          <img src="Images/profile-xda.png">
          <p>XDA</p>
        </div>
        <div>
          <img src="Images/profile-DSA.png">
          <p>DSA</p>
        </div>
      </div>
    </div>
    
    <div class="container4">
      <h2>Specifications</h2>
      <div class="twocol">
        <ul class="bullet">
          <li>Essentials 87 Key Layout</li>
          <li>Hot-Swappable Sockets</li>
          <li>South-Facing RGB</li>
          <li>Wired & Wireless (BT) Connectivity</li>
        </ul>
        <ul class="bullet">
          <li>Compatible with Macos & WIN</li>
          <li>Remapping and Macro-friendly</li>
          <li>Rechargeable Li-polymer Battery</li>
          <li>N-Key Rollover (NKRO)</li>
        </ul>
      </div>
    </div>
    
    <div class="footer">
      <div>
        <span class="serif" style="font-size: 1.75em; letter-spacing: -0.05em;">Ctrl <span class="gradient">A</span></span><br>
        Select <b>All</b>. Be the <b>Ace</b>.
      </div>
      <div align="center">
        <img src="Icons/allsuits.svg" style="max-height:35px";>
      </div>
      <div class="social" align="right">
        Follow us on social media!<br>
        <a href="https://www.facebook.com" target="_blank"><img src="Icons/facebook.svg"></a>
        <a href="https://www.instagram.com" target="_blank"><img src="Icons/instagram.svg"></a>
        <a href="https://www.tiktok.com" target="_blank"><img src="Icons/tiktok.svg"></a>
      </div>
    </div>

    <!--js-->
    <script src="JS/pages.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="JS/order_success.js"></script>
  </body>
</html>