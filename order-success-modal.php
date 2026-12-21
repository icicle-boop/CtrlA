<?php
    $orderSuccess = $_SESSION['order_success'] ?? '';
    unset($_SESSION['order_success']);
?>

<div class="modal fade" tabindex="-1" id="order-success-modal" aria-hidden="true" data-order-success="<?= htmlspecialchars($orderSuccess) ?>">
<div class="modal-dialog">
    <div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title" id="order-success-title"><?= htmlspecialchars($orderSuccess) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    </div>
</div>
</div>