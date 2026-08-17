<?php
session_start();
include("includes/db/db.php");


if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}


if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    

    $found = false;
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['product_id'] == $product_id) {
            $_SESSION['cart'][$key]['quantity'] += $quantity;
            $found = true;
            break;
        }
    }
    

    if (!$found) {
        $_SESSION['cart'][] = array(
            'product_id' => $product_id,
            'product_name' => $product_name,
            'product_price' => $product_price,
            'product_image' => $product_image,
            'quantity' => $quantity
        );
    }
    
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}


if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    if (isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); 
    }
    header("Location: cart.php");
    exit();
}


if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $key => $quantity) {
        if ($quantity > 0) {
            $_SESSION['cart'][$key]['quantity'] = $quantity;
        } else {
            unset($_SESSION['cart'][$key]);
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']); 
    header("Location: cart.php");
    exit();
}


$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['product_price'] * $item['quantity'];
}

include("includes/temp/header.php");
?>


<div id="preloader">
    <div class="jumper">
        <div></div>
        <div></div>
        <div></div>
    </div>
</div>  


<header class="">
    <?php include("includes/temp/navbar.php"); ?>
</header>



<div class="page-heading products-heading header-text">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="text-content">
                    <h4>Shopping Cart</h4>
                    <h2>Your Items</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <?php if (empty($_SESSION['cart'])): ?>
                <div class="alert alert-info text-center">
                    <h4>Your cart is empty!</h4>
                    <p>Add some products to your cart to see them here.</p>
                    <a href="products.php" class="btn btn-primary">Continue Shopping</a>
                </div>
            <?php else: ?>
                <form method="POST" action="">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($_SESSION['cart'] as $key => $item): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo $item['product_image']; ?>" alt="<?php echo $item['product_name']; ?>" style="width: 80px; height: 80px; object-fit: cover;" class="mr-3">
                                                <div>
                                                    <h6><?php echo $item['product_name']; ?></h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo number_format($item['product_price'], 2); ?>TK</td>
                                        <td>
                                            <input type="number" name="quantity[<?php echo $key; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="form-control" style="width: 80px;">
                                        </td>
                                        <td>  <?php echo number_format($item['product_price'] * $item['quantity'], 2); ?>TK</td>
                                        <td>
                                            <a href="cart.php?remove=<?php echo $key; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to remove this item?')">
                                                <i class="fa fa-trash"></i> Remove
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <button type="submit" name="update_cart" class="btn btn-secondary">
                                <i class="fa fa-refresh"></i> Update Cart
                            </button>
                            <a href="products.php" class="btn btn-primary">
                                <i class="fa fa-shopping-cart"></i> Continue Shopping
                            </a>
                        </div>
                        <div class="col-md-6 text-right">
                            <h4>Total: <?php echo number_format($total, 2); ?>TK</h4>
                            <a href="checkout.php" class="btn btn-success btn-lg">
                                <i class="fa fa-credit-card"></i> Proceed to Checkout
                            </a>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include("includes/temp/footer.php"); ?> 