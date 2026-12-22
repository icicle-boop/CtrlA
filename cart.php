<?php
session_start();
include('conn.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$uid = (int) $_SESSION['user_id'];

// Fetch order history for the logged-in user
$orderQuery = "SELECT * FROM cart_items WHERE user_id = '$uid' AND order_is_placed = 0";
$orderResult = mysqli_query($connection, $orderQuery);
$orderResult2 = mysqli_query($connection, $orderQuery);
$orderRows = mysqli_num_rows($orderResult);

$amount = 0;

//selecting user_accounts
$userQuery = "SELECT * FROM user_account WHERE user_id = '$uid'";
$user = mysqli_query($connection, $userQuery)->fetch_assoc();

//selecting address
$addressQuery = "SELECT * FROM address WHERE user_id = '$uid'";
$addressTable = mysqli_query($connection, $addressQuery)->fetch_assoc();
$addressRows = mysqli_num_rows(mysqli_query($connection, $addressQuery));

if($addressRows<1) {
  $name = htmlspecialchars($user['f_name']) . ' ' . htmlspecialchars($user['l_name']);
  $num = htmlspecialchars($user['phone']);
  $addressLine1 = "Address";
  $addressLine2 = " - ";
}else{
  $name = htmlspecialchars($addressTable['recipient_name']);
  $num = htmlspecialchars($addressTable['phone']);
  $addressLine1 = htmlspecialchars($addressTable['street']);
  $addressLine2 = htmlspecialchars($addressTable['barangay']) . ', ' . htmlspecialchars($addressTable['city']) . ', ' . htmlspecialchars($addressTable['province']) . ', ' . htmlspecialchars($addressTable['postal_code']);
}

while ($h = $orderResult2->fetch_assoc()): 
  $amount += $h['total_amount'];
endwhile;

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
                <input type="email" class="form-control rounded-3" id="floatingInput" placeholder="name@example.com">
                <label for="floatingInput">Email address</label>
              </div>
              <div class="form-floating mb-3">
                <input type="password" class="form-control rounded-3" id="floatingPassword" placeholder="Password">
                <label for="floatingPassword">Password</label>
              </div>
              <button class="w-100 mb-2 btn btn-lg rounded-3 m-btn" name="login" type="submit" style="background-color: #C8102E; color: white;">Log-in</button>
              <small class="text-body-secondary">New User? </small><a href = "sign-up.php" class = "newuser">  Create Account</a>
            </form>
          </div>
        </div>
      </div>
    </div>
    <!-- Sign-Up Modal END -->

    <div class="container1">
      <div class="left">
        <h1>My Cart</h1>
        <div class="card">
          <div class="card-body">
            <?php if ($orderResult && $orderRows > 0): ?>
              <table class="tbl">
                <tr><th>Keyboard</th><th>Theme</th><th>Profile</th><th>Switch</th><th>Qty</th><th>Total</th></tr>
                <?php while ($o = $orderResult->fetch_assoc()): ?>
                  <?php $id = $o['keycaps_id']?>
                  <?php $keycapresult = mysqli_query($connection, "SELECT * FROM keycaps WHERE keycaps_id = '$id'");?>
                  <?php $i = $keycapresult->fetch_assoc();?>
                  <tr>
                    <td><?= htmlspecialchars($o['case_id'])?>% Keyboard</td>
                    <td><?= htmlspecialchars($i['theme']) ?></td>
                    <td><?= htmlspecialchars($i['profile']) ?></td>
                    <td><?= htmlspecialchars($o['switch_type']) ?></td>
                    <td><?= htmlspecialchars($o['quantity']) ?></td>
                    <td>₱<?= number_format($o['total_amount']) ?></td>
                    <td style="text-align: center;">
                      <form method="POST" action="remove_from_cart.php">
                        <a class="remove" href="">
                        <button class="btn" type="submit" name="remove_item" value="<?= $o['cart_item_id'] ?>">
                          <svg width="20px" height="20px" viewBox="0 2 25 25" stroke="gray" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.16565 10.1534C5.07629 8.99181 5.99473 8 7.15975 8H16.8402C18.0053 8 18.9237 8.9918 18.8344 10.1534L18.142 19.1534C18.0619 20.1954 17.193 21 16.1479 21H7.85206C6.80699 21 5.93811 20.1954 5.85795 19.1534L5.16565 10.1534Z" stroke-width="2"/>
                            <path d="M19.5 5H4.5" stroke-width="2" stroke-linecap="round"/>
                            <path d="M10 3C10 2.44772 10.4477 2 11 2H13C13.5523 2 14 2.44772 14 3V5H10V3Z" stroke-width="2"/>
                            <path d="M14 12V17" stroke-width="2" stroke-linecap="round"/>
                            <path d="M10 12V17" stroke-width="2" stroke-linecap="round"/>
                          </svg>
                        </button>
                        </a>    
                      </form>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </table>
            <?php else: ?>
              <p class="empty">You have nothing in your cart.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <div class="right">
        <h1>Order Summary</h1>
        <div class="contact">
          <h3>Contact</h3>
          <a class ="edit-details" id="edit-details" href="edit_details.php">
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
          <span id="name"><?= $name ?></span> <span id="phonenum"><?= $num?></span><br>
          <span id="address"><?=$addressLine1?></span><br>
          <span id="address"><?=$addressLine2?></span><br>
        </div>
        <h3>Payment Details</h3>
        <div class="calcu">
          <div>Subtotal (<?= $orderRows ?> item/s)</div>
          <div>₱<?= number_format($amount, 2)?></div>
        </div>
        <div class="calcu">
          <div>Shipping Fee</div>
          <div>0.00</div>
        </div>
        <hr style="width:95%">
        <div class="calcu" style="font-weight: bold; font-size: 120%; padding-bottom:1em;">
          <div>Total Payment</div>
          <div>₱<?= number_format($amount, 2) ?></div>
        </div>
        <form method="POST" action="place_order.php">
            <input type="hidden" name="amount" value="<?= $amount ?>">
          <div class="paymethod">
            <h3>Payment Method</h3>
            <!--Cash on Delivery-->
              <input name="payment" value="cash on delivery" type="radio" id="cash on delivery" checked>
              <label for="cash on delivery" class="pay-mtd-btn">  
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
              </label>
              <!--e-Wallet-->
              <input name="payment" value="e-wallet" type="radio" id="e-wallet">
              <label for="e-wallet" class="pay-mtd-btn">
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
              </label>
              <!--Online Banking-->
              <input name="payment" value="online banking" type="radio" id="online banking">
              <label for="online banking" class="pay-mtd-btn">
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
              </label>
          </div>
          <div align="right" style="padding:0">
            <button type="submit" name="place_order" class="placeorder">Place order</button> 
          </div>
        </form>
      </div>
    </div>

    <!--bootstrap js-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>