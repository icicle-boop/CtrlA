<?php 

session_start(); 
require_once 'conn.php';
$uid = (int) $_SESSION['user_id'];

$result = $connection->query("SELECT * FROM cart_items WHERE user_id = $uid");


if ($result->num_rows > 0) {
        while ($item = $result->fetch_assoc()) {
            $case_id = $item['case_id'];
            $theme = $item['theme'];
            $profile = $item['profile'];
            $switch = $item['switch_name'];
        }
}

?>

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
    <button type="button" class="signup-btn" aria-label="Cart" onclick="window.location.href='cart.php';">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-label="Shopping Cart">
        <circle cx="8" cy="21" r="1" />
        <circle cx="19" cy="21" r="1" />
        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
      </svg>
    </button>
    
    <!-- Sign-up button -->
    <button type="button" class="signup-btn" data-bs-toggle="modal" data-bs-target="#signin-modal" aria-label="Sign up">          
      <svg fill="white" width="25" height="25" viewBox="0 0 16 16" aria-hidden="true">            
        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
      </svg>
    </button>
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
              <small class="text-body-secondary">New User? </small><a href = "signup.html" class = "newuser">  Create Account</a>
              <hr class="my-4">
              <p>Or use a third-party</p>
              <button class="w-100 py-2 mb-2 btn btn-outline-secondary rounded-3 m-btn2" type="button">
                <svg class="bi me-1" width="27" height="27" viewBox="0 0 24 24" aria-hidden="true" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M19.76 10.77L19.67 10.42H12.23V13.58H16.68C16.4317 14.5443 15.8672 15.3974 15.0767 16.0029C14.2863 16.6084 13.3156 16.9313 12.32 16.92C11.0208 16.9093 9.77254 16.4135 8.81999 15.53C8.35174 15.0685 7.97912 14.5191 7.72344 13.9134C7.46777 13.3077 7.33407 12.6575 7.33 12C7.34511 10.6795 7.86792 9.41544 8.79 8.47002C9.7291 7.58038 10.9764 7.08932 12.27 7.10002C13.3779 7.10855 14.4446 7.52101 15.27 8.26002L17.47 6.00002C16.02 4.70638 14.1432 3.9941 12.2 4.00002C11.131 3.99367 10.0713 4.19793 9.08127 4.60115C8.09125 5.00436 7.19034 5.59863 6.43 6.35002C4.98369 7.8523 4.16827 9.85182 4.15152 11.9371C4.13478 14.0224 4.918 16.0347 6.34 17.56C7.12784 18.3449 8.06422 18.965 9.09441 19.3839C10.1246 19.8029 11.2279 20.0123 12.34 20C13.3484 20.0075 14.3479 19.8102 15.2779 19.42C16.2078 19.0298 17.0488 18.4549 17.75 17.73C19.1259 16.2171 19.8702 14.2347 19.83 12.19C19.8408 11.7156 19.8174 11.2411 19.76 10.77Z" style="fill: #C8102E;"/>
                </svg>
                Sign up with Google
              </button>
              <button class="w-100 py-2 mb-2 btn btn-outline-secondary rounded-3 m-btn2" type="button">
                <svg class="bi me-1" width="27" height="27" viewBox="0 0 24 24" aria-hidden="true" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M20 12.05C19.9813 10.5255 19.5273 9.03809 18.6915 7.76295C17.8557 6.48781 16.673 5.47804 15.2826 4.85257C13.8921 4.2271 12.3519 4.01198 10.8433 4.23253C9.33473 4.45309 7.92057 5.10013 6.7674 6.09748C5.61422 7.09482 4.77005 8.40092 4.3343 9.86195C3.89856 11.323 3.88938 12.8781 4.30786 14.3442C4.72634 15.8103 5.55504 17.1262 6.69637 18.1371C7.83769 19.148 9.24412 19.8117 10.75 20.05V14.38H8.75001V12.05H10.75V10.28C10.7037 9.86846 10.7483 9.45175 10.8807 9.05931C11.0131 8.66687 11.23 8.30827 11.5161 8.00882C11.8022 7.70936 12.1505 7.47635 12.5365 7.32624C12.9225 7.17612 13.3368 7.11255 13.75 7.14003C14.3498 7.14824 14.9482 7.20173 15.54 7.30003V9.30003H14.54C14.3676 9.27828 14.1924 9.29556 14.0276 9.35059C13.8627 9.40562 13.7123 9.49699 13.5875 9.61795C13.4627 9.73891 13.3667 9.88637 13.3066 10.0494C13.2464 10.2125 13.2237 10.387 13.24 10.56V12.07H15.46L15.1 14.4H13.25V20C15.1399 19.7011 16.8601 18.7347 18.0985 17.2761C19.3369 15.8175 20.0115 13.9634 20 12.05Z" style="fill: #C8102E"/>
                </svg>
                Sign up with Facebook
              </button>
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
              <div>Theme<br><span id="theme"><?= htmlspecialchars($result['theme'])?></span></div>
              <div>Profile<br><span id="profile"><?= htmlspecialchars($result['profile'])?></span></div>
              <div>Switch<br><span id="switch"><?= htmlspecialchars($switch)?></span></div>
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