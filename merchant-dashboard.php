<?php
  require_once 'session.php';
  require_once 'conn.php';
  if (empty($_SESSION['admin'])) { 
    header("Location: index.php"); 
    exit; 
  }

$orderRows = mysqli_query($connection, "SELECT * FROM orders");
$orderCount = mysqli_num_rows($orderRows);
$cartRows = $connection->query("SELECT cart_item_id, user_id, quantity, order_date, total_amount FROM cart_items WHERE order_is_placed = 1");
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
                <tr><th>Reference #</th><th>User ID</th><th>Date</th><th>Qty</th><th>Total</th></tr>
                <?php while ($o = $orderRows->fetch_assoc()): ?>
                  <tr>
                    <td style="text-align:center">#<?= htmlspecialchars($o['order_id']) ?></td>
                    <?php $cartDetails = $cartRows->fetch_assoc() ?>
                    <td><?= htmlspecialchars($cartDetails['user_id']) ?></td>
                    <td><?= htmlspecialchars($cartDetails['order_date']) ?></td>
                    <td><?= htmlspecialchars($cartDetails['quantity']) ?></td>
                    <td>₱<?= number_format($cartDetails['total_amount']) ?></td>              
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