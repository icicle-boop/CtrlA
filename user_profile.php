<?php
require_once 'session.php';
include('conn.php');

    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit;
    }

    $uid = (int) $_SESSION['user_id'];

    $u = $connection->query("SELECT f_name, l_name, email, phone, create_date FROM user_account WHERE user_id = $uid")->fetch_assoc();

    $r = $connection->query("SELECT COUNT(*) AS n FROM orders WHERE user_id = $uid");
    $orders = $r ? $r->fetch_assoc()['n'] : 0;

    $r = $connection->query("SELECT COUNT(*) AS n FROM address WHERE user_id = $uid");
    $addresses = $r ? $r->fetch_assoc()['n'] : 0;

    function e($v) {
        return htmlspecialchars((string) $v, ENT_QUOTES);
    }
    $initials = strtoupper(substr($u['f_name'], 0, 1) . substr($u['l_name'], 0, 1));
    $orderRows = $connection->query("SELECT order_id, cart_item_id FROM orders WHERE user_id = $uid");    
    $addrRows  = $connection->query("SELECT recipient_name, is_default, phone, street, barangay, city, province, postal_code FROM address WHERE user_id = $uid");
    $cartRows = $connection->query("SELECT cart_item_id, quantity, order_date, total_amount FROM cart_items WHERE user_id = $uid AND order_is_placed = 1");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="utf-8">
    <title>CtrlA - My Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/x-icon" href="Icons/favicon.svg">

    <!--BOOTSTRAP-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="CSS/user_profile.css" rel="stylesheet">
</head>
<body>
<!--NAVBAR-->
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
  
        <button type="button" class="cart-btn" aria-label="Cart" onclick="window.location.href='cart.php';">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-label="Shopping Cart">
            <circle cx="8" cy="21" r="1" />
            <circle cx="19" cy="21" r="1" />
            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
            </svg>
        </button>
    </div>
</div>

<!--SIDEBAR-->
<div class="shell">
  <aside>
    <div class="brand">
      <img src="Icons/favicon.svg" alt="Ctrl A Logo" style="height:35px;">
      <div>
        <strong>Ctrl A</strong>
        <small>Dashboard</small>
      </div>
    </div>
    <div>
      <div class="nav-label">Workspace</div>
      <nav class="nav">
      <button class="active" data-view="profile">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="8" r="4" />
              <path d="M4 21c0-4 3.6-7 8-7s8 3 8 7" />
          </svg>
        Profile
      </button>
      <button data-view="orders">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="5" y="3" width="14" height="18" rx="2" />
          <path d="M9 8h6" />
          <path d="M9 12h6" />
          <path d="M9 16h4" />
        </svg>
        Orders
      </button>
      <button data-view="Address">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
          <path d="m3.3 7 8.7 5 8.7-5" />
          <path d="M12 22V12" />
          <path d="m7.5 4.27 9 5.15" />
        </svg>
        Address
      </button>
      
      <button type="button" onclick="window.location.href='logout.php';">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
          <polyline points="16 17 21 12 16 7" />
          <line x1="21" y1="12" x2="9" y2="12" />
        </svg>
        Log out
      </button>
    </nav></div>
    <div class="side-bottom">
      <img src="Icons/allsuits.svg" style="max-height:25px";> <br>
      <span class="serif" style="font-size: 1.75em; letter-spacing: -0.05em;">Ctrl <span class="serif" style="font-weight: 600; color: var(--red)">A</span></span><br>
      Select <b>All</b>. Be the <b>Ace</b>.
    </div>
  </aside>

<!--MAIN CONTENT-->
  <main> 
      <div class="content">
          <section class="view active" id="view-profile">
              <h4 class="mb-4">My Profile</h4>

              <div class="row">
                  <div class="col-xl-4 mb-4">
                      <div class="card">
                          <div class="card-header">Profile Picture</div>
                          <div class="card-body text-center">
                              <div class="avatar"><?= e($initials) ?></div>
                          </div>
                      </div>
                  </div>

                  <div class="col-xl-8">
                      <div class="card mb-4">
                          <div class="card-header">Account Details</div>
                          <div class="card-body">
                              <form method="post" action="user_profile.php">
                                  <div class="row gx-3 mb-3">
                                      <div class="col-md-6">
                                          <label class="small mb-1" for="f_name">First name</label>
                                          <input class="form-control" id="f_name" type="text" value="<?= e($u['f_name']) ?>" readonly>
                                      </div>
                                      <div class="col-md-6">
                                          <label class="small mb-1" for="l_name">Last name</label>
                                          <input class="form-control" id="l_name" type="text" value="<?= e($u['l_name']) ?>" readonly>
                                      </div>
                                  </div>
                                  <div class="mb-3">
                                      <label class="small mb-1" for="email">E-mail address</label>
                                      <input class="form-control" id="email" type="email" value="<?= e($u['email']) ?>" readonly>
                                  </div>
                                  <div class="mb-3">
                                      <label class="small mb-1" for="phone">Phone number</label>
                                      <input class="form-control" id="phone" type="tel" value="<?= e($u['phone']) ?>" readonly>
                                  </div>
                              </form>
                          </div>
                      </div>
                  </div>
              </div>
          </section>

      <section class="view" id="view-orders">
        <h4 class="mb-4">My Orders</h4>
        <div class="card">
          <div class="card-header">Order history</div>
          <div class="card-body">
            <?php if ($orderRows->num_rows > 0): ?>
              <table class="tbl">
                <tr><th>Reference #</th><th>Date</th><th>Qty</th><th>Total</th><th>Status</th></tr>
                <?php while ($o = $orderRows->fetch_assoc()): ?>
                  <tr>
                    <td>#<?= htmlspecialchars($o['order_id']) ?></td>
                    <?php $cartDetails = $cartRows->fetch_assoc() ?>
                    <td><?= htmlspecialchars($cartDetails['order_date']) ?></td>
                    <td><?= (int) htmlspecialchars($cartDetails['quantity']) ?></td>
                    <td>₱<?= number_format($cartDetails['total_amount']) ?></td>
                    <td>Order Placed</td>                   
                  </tr>
                <?php endwhile; ?>
              </table>
            <?php else: ?>
              <p class="empty">You have no orders yet.</p>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <section class="view" id="view-address">
        <h4 class="mb-4">My Addresses</h4>
        <div class="card">
          <div class="card-header">Saved addresses</div>
          <div class="card-body">
            <?php if ($addrRows && $addrRows->num_rows > 0): ?>
              <?php while ($a = $addrRows->fetch_assoc()): ?>
                <div class="addr">
                  <strong><?= e($a['recipient_name']) ?></strong>
                  <?php if ($a['is_default']): ?><span class="tag">Default</span><?php endif; ?>
                  <div><?= e($a['phone']) ?></div>
                  <div><?= e($a['street']) ?>, <?= e($a['barangay']) ?>, <?= e($a['city']) ?>, <?= e($a['province']) ?> <?= e($a['postal_code']) ?></div>
                </div>
              <?php endwhile; ?>
            <?php else: ?>
              <p class="empty">You have no saved addresses yet.</p>
            <?php endif; ?>
          </div>
        </div>
      </section>
              
      <div class="row">
        <div class="col-md-8 offset-md-2">
          <div class="card">
            <div class="card-header bg">
              <h1>Backup Database in PHP</h1>
            </div>
                <div class="card-body">
              <a href="backup.php" class="btn btn-success"›Backup Database</a>
                </div>
            </div>
          </div>
        </div>
                  
    </div>
  </main>
</div>

<!--JS-->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/bootstrap/js/bootstrap.min.js"><script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js"></script>
<script src="JS/user_profile.js"></script>
</body>
</html>