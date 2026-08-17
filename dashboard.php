<?php
session_start();
include("includes/db/db.php");


if (!isset($_SESSION['login_user'])) {
    header("Location: login.php");
    exit();
}


$user_email = $_SESSION['login_user'];
$statement = $connect->prepare("SELECT * FROM users WHERE email = ?");
$statement->execute([$user_email]);
$user = $statement->fetch();


$cart_count = 0;
if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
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
                    <h4>Welcome Back!</h4>
                    <h2>My Dashboard</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="row">
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5><i class="fa fa-user"></i> Profile Information</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fa fa-user-circle fa-4x text-primary"></i>
                    </div>
                    <h6><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></h6>
                    <h6><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></h6>
                    <h6><strong>Member Since:</strong> <?php echo date('F j, Y', strtotime($user['created_at'])); ?></h6>
                    <hr>
                    <a href="edit_profile.php" class="btn btn-primary btn-sm">
                        <i class="fa fa-edit"></i> Edit Profile
                    </a>
                </div>
            </div>
        </div>

        
        <div class="col-md-8">
            <div class="row">
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <i class="fa fa-shopping-cart fa-2x text-primary"></i>
                            <h4><?php echo $cart_count; ?></h4>
                            <p>Items in Cart</p>
                            <a href="cart.php" class="btn btn-outline-primary btn-sm">View Cart</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <i class="fa fa-shopping-bag fa-2x text-success"></i>
                            <h4>0</h4>
                            <p>Total Orders</p>
                            <a href="orders.php" class="btn btn-outline-success btn-sm">View Orders</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <i class="fa fa-heart fa-2x text-danger"></i>
                            <h4>0</h4>
                            <p>Wishlist Items</p>
                            <a href="wishlist.php" class="btn btn-outline-danger btn-sm">View Wishlist</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5><i class="fa fa-bolt"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="products.php" class="btn btn-outline-primary btn-lg btn-block mb-2">
                                <i class="fa fa-shopping-cart"></i><br>
                                Shop Now
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="cart.php" class="btn btn-outline-success btn-lg btn-block mb-2">
                                <i class="fa fa-shopping-bag"></i><br>
                                View Cart
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="orders.php" class="btn btn-outline-info btn-lg btn-block mb-2">
                                <i class="fa fa-list"></i><br>
                                My Orders
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="contact.php" class="btn btn-outline-warning btn-lg btn-block mb-2">
                                <i class="fa fa-envelope"></i><br>
                                Contact Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5><i class="fa fa-history"></i> Recent Orders</h5>
                </div>
                <div class="card-body">
                    <div class="text-center text-muted">
                        <i class="fa fa-shopping-bag fa-3x"></i>
                        <p>No orders yet</p>
                        <a href="products.php" class="btn btn-primary">Start Shopping</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h5><i class="fa fa-star"></i> Wishlist</h5>
                </div>
                <div class="card-body">
                    <div class="text-center text-muted">
                        <i class="fa fa-heart fa-3x"></i>
                        <p>No wishlist items</p>
                        <a href="products.php" class="btn btn-warning">Browse Products</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5><i class="fa fa-cog"></i> Account Settings</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="edit_profile.php" class="btn btn-outline-primary btn-block mb-2">
                                <i class="fa fa-user-edit"></i> Edit Profile
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="change_password.php" class="btn btn-outline-warning btn-block mb-2">
                                <i class="fa fa-key"></i> Change Password
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="addresses.php" class="btn btn-outline-info btn-block mb-2">
                                <i class="fa fa-map-marker-alt"></i> Manage Addresses
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="logout.php" class="btn btn-outline-danger btn-block mb-2">
                                <i class="fa fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("includes/temp/footer.php"); ?> 