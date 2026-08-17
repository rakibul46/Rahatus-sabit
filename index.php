<?php
    include("init_user.php");

?>

    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>



    <header class="">
      <?php
        include("includes/temp/navbar.php");

      ?>
    </header>



    <div class="banner header-text">
      <div class="owl-banner owl-carousel">
        <div class="banner-item-01">
          <div class="text-content">
            <h4>Best Offer</h4>
            <h2>New Arrivals On Sale</h2>
          </div>
        </div>
        <div class="banner-item-02">
          <div class="text-content">
            <h4>Flash Deals</h4>
            <h2>Get your best products</h2>
          </div>
        </div>
        <div class="banner-item-03">
          <div class="text-content">
            <h4>Last Minute</h4>
            <h2>Grab last minute deals</h2>
          </div>
        </div>
      </div>
    </div>


    <div class="latest-products">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <h2>Latest Products</h2>
              <a href="products.php">view all products <i class="fa fa-angle-right"></i></a>
            </div>
          </div>
          <div class="col-md-4">
            <div class="product-item">
              <a href="#"><img src="includes/assets/images/sho.png" alt=""></a>
              <div class="down-content">
                <a href="#"><h4>Men Sport Sneaker</h4></a>
                <h6>Tk 5,999.00</h6>
                <p>Sleek white sneaker with perforated toe, leather upper, rubber sole.</p>
                <ul class="stars">
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                </ul>

                <form method="POST" action="cart.php" style="margin-top: 10px;">
                  <input type="hidden" name="product_id" value="1">
                  <input type="hidden" name="product_name" value="Men Sport Sneaker">
                  <input type="hidden" name="product_price" value="5999.00">
                  <input type="hidden" name="product_image" value="includes/assets/images/sho.png">
                  <input type="hidden" name="quantity" value="1">
                  <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                    <i class="fa fa-shopping-cart"></i> Add to Cart
                  </button>
                </form>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="product-item">
              <a href="#"><img src="includes/assets/images/pen.png" alt=""></a>
              <div class="down-content">
                <a href="#"><h4>Formal Pant</h4></a>
                <h6>Tk 2,999.00</h6>
                <p>Men’s Super Premium Official Formal Pants – Elegance Meets Excellence.</p>
                <ul class="stars">
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                </ul>

                <form method="POST" action="cart.php" style="margin-top: 10px;">
                  <input type="hidden" name="product_id" value="2">
                  <input type="hidden" name="product_name" value="Formal Pant">
                  <input type="hidden" name="product_price" value="2999.00">
                  <input type="hidden" name="product_image" value="includes/assets/images/pen.png">
                  <input type="hidden" name="quantity" value="1">
                  <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                    <i class="fa fa-shopping-cart"></i> Add to Cart
                  </button>
                </form>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="product-item">
              <a href="#"><img src="includes/assets/images/shart.jpg" alt=""></a>
              <div class="down-content">
                <a href="#"><h4>Formal Shart</h4></a>
                <h6>TK 2,499.00</h6>
                <p>Slim Fit Blank Cotton Long Sleeve Formal Shirt For Menr.</p>
                <ul class="stars">
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                </ul>

                <form method="POST" action="cart.php" style="margin-top: 10px;">
                  <input type="hidden" name="product_id" value="3">
                  <input type="hidden" name="product_name" value="Formal Shart">
                  <input type="hidden" name="product_price" value="2499.00">
                  <input type="hidden" name="product_image" value="includes/assets/images/shart.jpg">
                  <input type="hidden" name="quantity" value="1">
                  <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                    <i class="fa fa-shopping-cart"></i> Add to Cart
                  </button>
                </form>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="product-item">
              <a href="#"><img src="includes/assets/images/t-shart.avif" alt=""></a>
              <div class="down-content">
                <a href="#"><h4>T-Shart</h4></a>
                <h6>Tk 699.00</h6>
                <p>Stylish Short Sleave T Shirt For Men - T Shirt.</p>
                <ul class="stars">
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                </ul>

                <form method="POST" action="cart.php" style="margin-top: 10px;">
                  <input type="hidden" name="product_id" value="4">
                  <input type="hidden" name="product_name" value="T-Shart">
                  <input type="hidden" name="product_price" value="999.00">
                  <input type="hidden" name="product_image" value="includes/assets/images/t-shart.avif">
                  <input type="hidden" name="quantity" value="1">
                  <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                    <i class="fa fa-shopping-cart"></i> Add to Cart
                  </button>
                </form>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="product-item">
              <a href="#"><img src="includes/assets/images/half_pant.webp" alt=""></a>
              <div class="down-content">
                <a href="#"><h4>Short Pant</h4></a>
                <h6>TK 699.00</h6>
                <p>Two Quarter Fashionable Cotton Short Pant for Men.</p>
                <ul class="stars">
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                </ul>

                <form method="POST" action="cart.php" style="margin-top: 10px;">
                  <input type="hidden" name="product_id" value="5">
                  <input type="hidden" name="product_name" value="Short Pant">
                  <input type="hidden" name="product_price" value="699.00">
                  <input type="hidden" name="product_image" value="includes/assets/images/half_pant.webp">
                  <input type="hidden" name="quantity" value="1">
                  <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                    <i class="fa fa-shopping-cart"></i> Add to Cart
                  </button>
                </form>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="product-item">
              <a href="#"><img src="includes/assets/images/panjabi.png" alt=""></a>
              <div class="down-content">
                <a href="#"><h4>Panjabi</h4></a>
                <h6>TK 2,999.00</h6>
                <p>Panjabi -Black embroidered hand-chest and neck Feshwari cotton.</p>
                <ul class="stars">
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                  <li><i class="fa fa-star"></i></li>
                </ul>

                <form method="POST" action="cart.php" style="margin-top: 10px;">
                  <input type="hidden" name="product_id" value="6">
                  <input type="hidden" name="product_name" value="Panjabi">
                  <input type="hidden" name="product_price" value="2999.00">
                  <input type="hidden" name="product_image" value="includes/assets/images/panjabi.png">
                  <input type="hidden" name="quantity" value="1">
                  <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                    <i class="fa fa-shopping-cart"></i> Add to Cart
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="best-features">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <h2>About Crazy Cart</h2>
            </div>
          </div>
          <div class="col-md-6">
            <div class="left-content">
              <h4>Looking for the best products?</h4>
              <p>Discover premium men’s fashion tailored for every moment. From casual wear to formal finesse, Crazy Cart brings you culturally inspired clothing with local flair, smart comfort, and timeless attitude — all curated for the modern Bangladeshi man..</p>
              <ul class="featured-list">
                <li><a href="#">Wear Confidence. Shop Crazy Cart.</a></li>
                <li><a href="#">Bangladeshi Boldness, International Style.</a></li>
                <li><a href="#">Dress Sharp. Live Loud.</a></li>
                <li><a href="#">Style Crafted for the Modern Man.</a></li>
                <li><a href="#">From Casual to Classic — We’ve Got You.</a></li>
              </ul>
              <a href="about.php" class="filled-button">Read More</a>
            </div>
          </div>
          <div class="col-md-6">
            <div class="right-image">
              <img src="includes/assets/images/feature-image.jpg" alt="">
            </div>
          </div>
        </div>
      </div>
    </div>


    <div class="call-to-action">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="inner-content">
              <div class="row">
                <div class="col-md-8">
                  <h4>Creative &amp; Unique <em>Crazy</em> Products</h4>
                  <p>“Explore uniquely crafted styles, designed to elevate everyday fashion for modern men.”.</p>
                </div>
                <div class="col-md-4">
                  <a href="#" class="filled-button">Purchase Now</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


    <footer>
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="inner-content">
              <p>Copyright &copy; 2025 Crazy cart Ltd.


            </div>
          </div>
        </div>
      </div>
    </footer>





<?php
    include("includes/temp/footer.php");
?>