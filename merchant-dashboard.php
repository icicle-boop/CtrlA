<?php
  require_once 'session.php';
  require_once 'conn.php';
  if (empty($_SESSION['admin'])) { 
    header("Location: index.php"); 
    exit; 
  }

$orderRows = mysqli_query($connection, "SELECT * FROM orders");
$orderCount = mysqli_num_rows($orderRows);
$cartRows = $connection->query("SELECT * FROM cart_items WHERE order_is_placed = 1");
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <title>Merchant Dashboard • Ctrl A</title>
  <link rel="icon" type="image/x-icon" href="Icons/favicon.svg">
  <link rel="stylesheet" href="CSS/dashboard.css">
  <script src="JS/dashboard.js" defer></script>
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
  
  <button type="button" class="cart-btn" aria-label="Cart" onclick="window.location.href='cart.php';">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-label="Shopping Cart">
      <circle cx="8" cy="21" r="1" />
      <circle cx="19" cy="21" r="1" />
      <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
    </svg>
  </button>
  </div>
  </div>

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
    <button class="active" data-view="overview">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="3" width="7" height="9" rx="1.5" />
        <rect x="14" y="3" width="7" height="5" rx="1.5" />
        <rect x="14" y="12" width="7" height="9" rx="1.5" />
        <rect x="3" y="16" width="7" height="5" rx="1.5" />
      </svg>
      Overview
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
    <button data-view="inventory">
      <svg xmlns="http://w3.org" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <rect x="2" y="6" width="20" height="12" rx="2" />
        <rect x="4.5" y="8.5" width="15" height="7" rx="1" />
        <path d="M10 6V4.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5V6" />
      </svg>
      Cases Inventory
    </button>
    <button data-view="keycaps-inventory">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <rect x="8.5" y="3" width="7" height="7" rx="1.5" />
        <rect x="2" y="13" width="6" height="7" rx="1.5" />
        <rect x="9" y="13" width="6" height="7" rx="1.5" />
        <rect x="16" y="13" width="6" height="7" rx="1.5" />
      </svg>

      Keycaps Inventory
    </button>

    <button type="button" onclick="window.location.href='backup.php';">
      <svg width="30" height="20" viewBox="0 0 80 51" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
        <path d="M26 16.381C26 7.4134 31.3587 4 39.3234 4C47.2882 4 54 8.03245 54 17" stroke-linecap="round"/>
        <path d="M44.849 18.9727C45.1247 18.9732 45.349 19.1969 45.349 19.4727V31.0967H50.8949C51.1026 31.0972 51.2894 31.2256 51.3627 31.42C51.4357 31.6145 51.3801 31.8346 51.224 31.9717L39.9965 41.8223C39.8081 41.9874 39.5259 41.9871 39.3373 41.8223L28.1088 31.9717C27.9529 31.8345 27.8981 31.6144 27.9711 31.42C28.0445 31.2254 28.231 31.0969 28.4389 31.0967H33.9848V19.4727C33.9848 19.1967 34.2089 18.9729 34.4848 18.9727H34.9994L34.9985 19.0577L34.9828 19.0586L34.9887 19.9727H34.9848V31.5967C34.9843 31.8722 34.7602 32.0963 34.4848 32.0967H29.767L39.6664 40.7813L49.5668 32.0967H44.849C44.5734 32.0965 44.3495 31.8723 44.349 31.5967V19.9727H44.3373L44.3305 18.9952H44.3002L44.3012 18.9727H44.849Z"/>
        <path d="M53.793 16.4386C56.1761 15.8568 58.7429 15.8384 61.1622 16.3263C68.9487 17.8971 73.0739 26.2686 71.9395 35.4698C71.9049 35.7448 71.6565 35.9464 71.3838 35.92C71.1112 35.8932 70.9177 35.6484 70.9512 35.3732C72.0502 26.4596 68.0359 18.742 60.9405 17.3107C58.7799 16.8749 56.5154 16.8689 54.4053 17.3204C54.2235 17.0128 54.0184 16.7185 53.793 16.4386ZM18.1934 15.7169C21.0827 15.1339 24.1775 15.2745 26.9161 16.2286C26.5989 16.4671 26.3003 16.7252 26.0225 17.0001C23.6047 16.2712 20.9101 16.1867 18.3643 16.7003C11.2988 18.1264 7.28331 25.814 8.38286 34.7355C8.41619 35.009 8.2222 35.2652 7.94927 35.3068C7.67646 35.3478 7.42849 35.1583 7.39458 34.8849C6.26184 25.6925 10.3823 17.2938 18.1934 15.7169ZM44.3653 27.9191C44.6862 28.0272 45.0172 28.1146 45.3555 28.1857C45.3532 28.294 45.3506 28.4037 45.3506 28.5138C45.3504 28.7903 45.1266 29.0215 44.8516 29.0294C44.5767 29.0368 44.3529 28.8186 44.3526 28.5421C44.3526 28.3318 44.3575 28.1239 44.3653 27.9191Z" stroke-width="2" stroke-linecap="round" mask="url(#stroke1_1_105)"/>
        <defs>
        <path id="stroke0_1_105" d="M53.793 16.4386C56.1761 15.8568 58.7429 15.8384 61.1622 16.3263C68.9487 17.8971 73.0739 26.2686 71.9395 35.4698C71.9049 35.7448 71.6565 35.9464 71.3838 35.92C71.1112 35.8932 70.9177 35.6484 70.9512 35.3732C72.0502 26.4596 68.0359 18.742 60.9405 17.3107C58.7799 16.8749 56.5154 16.8689 54.4053 17.3204C54.2235 17.0128 54.0184 16.7185 53.793 16.4386ZM18.1934 15.7169C21.0827 15.1339 24.1775 15.2745 26.9161 16.2286C26.5989 16.4671 26.3003 16.7252 26.0225 17.0001C23.6047 16.2712 20.9101 16.1867 18.3643 16.7003C11.2988 18.1264 7.28331 25.814 8.38286 34.7355C8.41619 35.009 8.2222 35.2652 7.94927 35.3068C7.67646 35.3478 7.42849 35.1583 7.39458 34.8849C6.26184 25.6925 10.3823 17.2938 18.1934 15.7169ZM44.3653 27.9191C44.6862 28.0272 45.0172 28.1146 45.3555 28.1857C45.3532 28.294 45.3506 28.4037 45.3506 28.5138C45.3504 28.7903 45.1266 29.0215 44.8516 29.0294C44.5767 29.0368 44.3529 28.8186 44.3526 28.5421C44.3526 28.3318 44.3575 28.1239 44.3653 27.9191Z"/>
        </defs>
      </svg>
        Backup & Recovery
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

<main>
  <div class="content">
    <section class="view active" id="overview">
      <div class="heading">
        <div>
          <div class="eyebrow">Merchant dashboard</div>
          <h1>Good day, Admin.</h1>
          <p class="sub">Here is your store's performance overview.</p>
        </div>
      </div>
      <div class="stats">
        <div class="stat">
          <div class="stat-label">Products in catalogue</div>
          <div class="stat-value" id="stat-products">6</div>
          <div class="stat-note">Across all series</div>
        </div>
        <div class="stat">
          <div class="stat-label">Products available</div>
          <div class="stat-value" id="stat-published">6</div>
          <div class="stat-note">Visible in storefront</div>
        </div>
        <div class="stat">
          <div class="stat-label">Orders</div>
          <div class="stat-value"><?=htmlspecialchars($orderCount)?></div>
          <div class="stat-note">Pending and Completed Orders</div>
        </div>
        <div class="stat">
          <div class="stat-label">Sales</div>
          <div class="stat-value">–</div>
          <div class="stat-note">Connect sales data to display</div>
        </div>
      </div>
      <div class="panel">
        <div class="panel-head">
          <div>
            <h2>Product catalogue</h2>
            <p id="product-count"></p>
          </div>
          <div class="tools">
            <input class="search" id="search" placeholder="Search products…" oninput="render()">
            <select class="filter" id="status-filter" onchange="render()">
              <option class="filter-opt" value="all">All statuses</option>
              <option class="filter-opt" value="Available">Available</option>
              <option class="filter-opt" value="Unavailable">Unavailable</option>
            </select>
          </div>
        </div>
        <div id="product-table"></div>
      </div>
    </section>
    <section class="view" id="orders">
      <div class="heading"><div><div class="eyebrow">Sales management</div><h1>Orders</h1><p class="sub">Review customer purchases and fulfilment activity.</p></div></div>
        <div class="panel">
          <div class="panel-head">
          <p>Previewing database contents.</p>
          </div>
        <div id="orders-table">
          <?php if ($orderCount > 0): ?>
              <table class="tbl">
                <tr><th>Reference #</th><th>User ID</th><th>CASE</th><th>KEYCAPS</th><th>SWITCH</th><th>Date</th><th>Qty</th><th>Total</th><th>SHIPPED?</th></tr>
                <?php while ($o = $orderRows->fetch_assoc()): ?>
                  <tr>
                    <td style="text-align:center">#<?= htmlspecialchars($o['order_id']) ?></td>
                    <?php $cartDetails = $cartRows->fetch_assoc() ?>
                    <td><?= htmlspecialchars($cartDetails['user_id']) ?></td>
                    <td><?= htmlspecialchars($cartDetails['case_id']) ?>%</td>
                    <td><?= htmlspecialchars($cartDetails['keycaps_id']) ?></td>
                    <td><?= htmlspecialchars($cartDetails['switch_type']) ?></td>
                    <td><?= htmlspecialchars($cartDetails['order_date']) ?></td>
                    <td><?= htmlspecialchars($cartDetails['quantity']) ?></td>
                    <td>₱<?= number_format($cartDetails['total_amount']) ?></td>  
                    <td style="text-align:center">
                      <form method="post" action="update_shipped_status.php">
                        <input type="checkbox" name="shipped" onchange="this.form.submit()" value="<?= $o['order_id']?>" <?= $o['is_shipped?']!=1 ? "" : "checked"?>>
                      </form>
                    </td>           
                  </tr>
                <?php endwhile; ?>
              </table>
            <?php else: ?>
              <p class="empty">There are no orders to display.</p>
            <?php endif; ?>
        </div>
      </div>
    </section>
    <section class="view" id="inventory">
      <div class="heading"><div><div class="eyebrow">Stock control</div><h1>Cases Inventory</h1><p class="sub">Track available units for each keyboard case.</p></div></div>
      <div class="panel"><div class="panel-head"><div><h2>Case quantities</h2><p>Changes are saved to the database.</p></div></div><div id="inventory-table"></div></div>
    </section>
    <section class="view" id="keycaps-inventory">
      <div class="heading"><div><div class="eyebrow">Stock control</div><h1>Keycaps Inventory</h1><p class="sub">Track available units for each keycap set.</p></div></div>
      <div class="panel"><div class="panel-head"><div><h2>Keycap quantities</h2><p>Changes are saved to the database.</p></div></div><div id="keycap-inventory-table"></div></div>
    </section>
  </div>
</main>
</div>
</body>
</html>