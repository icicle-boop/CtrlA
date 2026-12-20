<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <title>My Cart • Ctrl A</title>
    <link rel="stylesheet" href="CSS/cart.css">
    <link rel="stylesheet" href="CSS/pages.css">
    <link rel="icon" type="image/x-icon" href="Icons/favicon.svg">
    <script src="JS/cart.js" defer></script>

    <!--Boostrap Links-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <div class="header">
    <a href="index.php" style="text-decoration:none">
    <div class="logo">
        <img src="Icons/ctrlA.svg" alt="Ctrl A Logo">
        <h1 style="font-weight:bold">Ctrl A</h1>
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
    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
      <symbol id="google" viewBox="0 0 16 16">
        <path d="M15.545 6.558a9.4 9.4 0 0 1 .139 1.626c0 2.434-.87 4.492-2.384 5.885h.002C11.978 15.292 10.158 16 8 16A8 8 0 1 1 8 0a7.7 7.7 0 0 1 5.352 2.082l-2.284 2.284A4.35 4.35 0 0 0 8 3.166c-2.087 0-3.86 1.408-4.492 3.304a4.8 4.8 0 0 0 0 3.063h.003c.635 1.893 2.405 3.301 4.492 3.301 1.078 0 2.004-.276 2.722-.764h-.003a3.7 3.7 0 0 0 1.599-2.431H8v-3.08z"></path>
      </symbol>
      <symbol id="facebook" viewBox="0 0 16 16">
        <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"></path>
      </symbol>
    </svg>

    <div class="modal fade" tabindex="-1" id="signin-modal">
      <div class="modal-dialog">
        <div class="modal-content rounded-4 shadow">
          <div class="modal-header p-5 pb-4 border-bottom-0">
            <h3 class="m-text">Log-in</h3>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body p-5 pt-0">
            <form>
              <div class="form-floating mb-3">
                <input type="email" class="form-control rounded-3" id="floatingInput" placeholder="name@example.com">
                <label for="floatingInput">Email address</label>
              </div>
              <div class="form-floating mb-3">
                <input type="password" class="form-control rounded-3" id="floatingPassword" placeholder="Password">
                <label for="floatingPassword">Password</label>
              </div>
              <button class="w-100 mb-2 btn btn-lg rounded-3 m-btn" type="submit">Log-in</button>
              <small class="text-body-secondary">New User? </small><a href = "sign-up.php" class = "newuser">  Create Account</a>
            </form>
          </div>
        </div>
      </div>
    </div>
    <!-- Sign-Up Modal END -->

    <div class="container1">
      <div class="left">
        <form action="add_to_cart.php" method="post">
        <h1>My Cart</h1>
        <div class="cart-items">
          <div class="cart-image">
            <img src="Images/60ace_image.jpg" width="100%">
          </div>
          <div>
            <h2>Ace Keyboard</h2>
            <p>Mini Keyboard with 61 keys</p>
            <div class="item-specs">
              <div>Theme<br><span id="theme"><?php =htmlspecialchars($result['theme'])?></span></div>
              <div>Profile<br><span id="profile"><?php =htmlspecialchars($result['profile'])?></span></div>
              <div>Switch<br><span id="switch"><?php =htmlspecialchars($switch)?></span></div>
            </div>
            <div class="quanti-price">
              <div>Quantity: <span id="qty"></span></div>
              <div>Item Price: <span id="price"></span></div>
            </div>
          </div>
        </div>
        <div class="cart-items">
          <div class="cart-image">
            <img src="Images/75knave_image.jpg" width="100%">
          </div>
          <div>
            <h2>Knave Keyboard</h2>
            <p>Compact Tenkeyless Keyboard with 84 keys</p>
            <div class="item-specs">
              <div>Theme<br><span id="theme"></span></div>
              <div>Profile<br><span id="profile"></span></div>
              <div>Switch<br><span id="switch"></span></div>
            </div>
            <div class="quanti-price">
              <div>Quantity: <span id="qty"></span></div>
              <div>Item Price: <span id="price"></span></div>
            </div>
          </div>
        </div>
        </form>
      </div>
      <div class="right">
        <h1>Order Summary</h1>
        <div class="contact">
          <h3>Contact</h3>
          <a style="margin-bottom:0.5em; font-size: 0.7em" href="">
            <svg style="height:1em" viewBox="0 0 64 64" fill="none" stroke="#C8102E" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
              <path d="M14 8h26l10 10v38a2 2 0 0 1-2 2H14a2 2 0 0 1-2-2V10a2 2 0 0 1 2-2z" fill="#FFF"/>
              <polyline points="40 8 40 18 50 18"/>
              <line x1="20" y1="26" x2="36" y2="26"/>
              <line x1="20" y1="34" x2="42" y2="34"/>
              <line x1="20" y1="42" x2="30" y2="42"/>
              <path d="M36 48l16-16 4 4-16 16-6 2 2-6z" fill="#fff"/>
            </svg>
            Edit details
          </a>
        </div>
        <div class="block">
          <span id="name">Name</span> <span id="phonenum">(+63) 999 999 9999</span><br>
          <span id="address">Address</span><br>
          <span id="address">Barangay, City, Province, Postal Code</span><br>
        </div>
        <h3>Payment Details</h3>
        <div class="calcu">
          <div>Subtotal (0 items)</div>
          <div>0.00</div>
        </div>
        <div class="calcu">
          <div>Shipping Fee</div>
          <div>0.00</div>
        </div>
        <hr style="width:95%">
        <div class="calcu" style="font-weight: bold; font-size: 120%; padding-bottom:1em;">
          <div>Total Payment</div>
          <div>0.00</div>
        </div>
        <div class="paymethod">
          <h3>Payment Method</h3>
          <!--Cash on Delivery-->
          <button type="button" class="pay-mtd-btn">
            <span class="method-name">
              <span class="method-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke=var(--red) stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="2" y="6" width="20" height="12" rx="2" />
                  <path d="M5 9h.01" />
                  <path d="M19 15h.01" />
                  <path d="M10.5 15.5v-7h2.5a2 2 0 0 1 0 4h-2.5" />
                  <path d="M9.5 10h4.5" />
                  <path d="M9.5 11.5h4.5" />
                </svg>
              </span>
              <span class="method-label">Cash on Delivery</span>
            </span>
            <span class="method-btn">
              <svg viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="45" fill="#C8102E" />
                <path d="M 30 52 L 44 66 L 72 36" fill="none" stroke="#FFF" stroke-width="9" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
          </button>
          <!--e-Wallet-->
          <button type="button" class="pay-mtd-btn" type="radio" check>
            <span class="method-name">
              <span class="method-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke=var(--red) stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-label="E-wallet">
                  <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4" />
                  <path d="M3 5v14a2 2 0 0 0 2 2h16v-5" />
                  <path d="M18 12a2 2 0 0 0 0 4h4v-4Z" />
                </svg>
              </span>
              <span class="method-label">Payment Center / e-Wallet</span>
            </span>
            <span class="method-btn">
              <svg viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="45" fill="#C8102E" />
                <path d="M 30 52 L 44 66 L 72 36" fill="none" stroke="#FFF" stroke-width="9" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
          </button>
          <!--Online Banking-->
          <button type="button" class="pay-mtd-btn" type="radio" check>
            <span class="method-name">
              <span class="method-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke=var(--red) stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <polygon points="3 9 12 3 21 9 3 9" />
                  <line x1="2" y1="9" x2="22" y2="9" />
                  <line x1="6" y1="9" x2="6" y2="18" />
                  <line x1="10" y1="9" x2="10" y2="18" />
                  <line x1="14" y1="9" x2="14" y2="18" />
                  <line x1="18" y1="9" x2="18" y2="18" />
                  <line x1="3" y1="18" x2="21" y2="18" />
                  <line x1="2" y1="21" x2="22" y2="21" />
                </svg>
              </span>
              <span class="method-label">Online Banking</span>
            </span>
            <span class="method-btn">
              <svg viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="45" fill="#C8102E" />
                <path d="M 30 52 L 44 66 L 72 36" fill="none" stroke="#FFF" stroke-width="9" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
          </button>
        </div>
        <div align="right" style="padding:0">
          <button type="button" class="placeorder">Place order</button>
        </div>
      </div>
    </div>

    <!--bootstrap js-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>