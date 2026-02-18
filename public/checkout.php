<?php
require_once __DIR__ . '/../includes/bootstrap.php';

Auth::requireLogin();

$cartItems = Cart::enriched();
$cartTotal = Cart::total();

// Redirect back to cart if it's empty
if (empty($cartItems)) {
    flash('info', 'Your cart is empty. Add some books first!');
    redirect('cart.php');
}

$errors = [];
$formData = [
    'shipping_name'    => Auth::user()['name'] ?? '',
    'shipping_address' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['shipping_name']    = trim($_POST['shipping_name']    ?? '');
    $formData['shipping_address'] = trim($_POST['shipping_address'] ?? '');

    if ($formData['shipping_name'] === '') {
        $errors['shipping_name'] = 'Recipient name is required.';
    }
    if ($formData['shipping_address'] === '') {
        $errors['shipping_address'] = 'Shipping address is required.';
    }

    if (empty($errors)) {
        try {
            $orderId = Order::create(
                Auth::user()['id'],
                $cartItems,
                $cartTotal,
                $formData['shipping_name'],
                $formData['shipping_address']
            );
            Cart::clear();
            flash('success', 'Order #' . $orderId . ' placed successfully! Thank you for your purchase.');
            redirect('orders.php');
        } catch (RuntimeException $e) {
            // Insufficient stock
            $errors['general'] = $e->getMessage();
        } catch (Exception $e) {
            $errors['general'] = 'Something went wrong. Please try again.';
        }
    }
}

$pageTitle = 'Checkout';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Checkout</h1>

<div style="display:grid;grid-template-columns:1fr 360px;gap:2rem;align-items:start">

    <!-- Shipping form -->
    <div class="form-card" style="max-width:100%">
        <h2 class="section-title">Shipping Details</h2>

        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-error"><?= e($errors['general']) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>checkout.php">
            <div class="form-group">
                <label for="shipping_name">Recipient Name</label>
                <input type="text" id="shipping_name" name="shipping_name"
                       class="form-control" value="<?= e($formData['shipping_name']) ?>" required>
                <?php if (!empty($errors['shipping_name'])): ?>
                    <div class="form-error"><?= e($errors['shipping_name']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="shipping_address">Shipping Address</label>
                <textarea id="shipping_address" name="shipping_address"
                          class="form-control" rows="4" required
                          placeholder="Street, City, State, ZIP, Country"><?= e($formData['shipping_address']) ?></textarea>
                <?php if (!empty($errors['shipping_address'])): ?>
                    <div class="form-error"><?= e($errors['shipping_address']) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width:100%">
                Place Order — <?= money($cartTotal) ?>
            </button>
        </form>
    </div>

    <!-- Order summary -->
    <div>
        <h2 class="section-title">Order Summary</h2>
        <div style="background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden">
            <?php foreach ($cartItems as $item): ?>
            <div style="padding:.85rem 1rem;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
                <div>
                    <div style="font-weight:600;font-size:.92rem"><?= e($item['title']) ?></div>
                    <div style="color:var(--text-muted);font-size:.82rem">
                        Qty: <?= (int)$item['quantity'] ?> × <?= money((float)$item['price']) ?>
                    </div>
                </div>
                <div style="font-weight:600"><?= money($item['line_total']) ?></div>
            </div>
            <?php endforeach; ?>
            <div style="padding:1rem;display:flex;justify-content:space-between;font-weight:700;font-size:1.1rem">
                <span>Total</span>
                <span style="color:var(--accent)"><?= money($cartTotal) ?></span>
            </div>
        </div>

        <a href="<?= BASE_URL ?>cart.php" class="btn btn-outline mt-2" style="width:100%;text-align:center">
            &larr; Edit Cart
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
