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


    <div class="page-heading products-heading header-text">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="text-content">
              <h4>new arrivals</h4>
              <h2>Crazy products</h2>
            </div>
          </div>
        </div>
      </div>
    </div>


    <div class="products">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="filters">
              <ul>
                  <li class="active" data-filter="*">All Products</li>
                  <li data-filter=".des">Male</li>
                  <li data-filter=".dev">Female</li>
                  <li data-filter=".kid">Kid</li>
              </ul>
            </div>
          </div>

          <div class="col-md-12">
            <div class="filters-content">
                <div class="row grid">
                    <div class="col-lg-4 col-md-4 all des">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/sho.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Men Sport Sneaker </h4></a>
                          <h6>Tk 5999.00</h6>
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



                    <div class="col-lg-4 col-md-4 all des">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/pen.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Formal Pant</h4></a>
                          <h6>Tk 2999.00</h6>
                          <p>Men's Super Premium Official Formal Pants – Elegance Meets Excellence.</p>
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
                    <div class="col-lg-4 col-md-4 all des">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/shart.jpg" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Formal Shart</h4></a>
                          <h6>TK 2499.00</h6>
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
                    <div class="col-lg-4 col-md-4 all des">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/t-shart.avif" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>T-Shart</h4></a>
                          <h6>TK 999.00</h6>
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
                    <div class="col-lg-4 col-md-4 all des">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/half_pant.webp" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Short Pant</h4></a>
                          <h6>Tk 699.00</h6>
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
                    <div class="col-lg-4 col-md-4 all des">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/panjabi.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Panjabi</h4></a>
                          <h6>TK 2999.00</h6>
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








<!-- female -->







          <div class="col-md-12">
            <div class="filters-content">
                <div class="row grid">
                    <div class="col-lg-4 col-md-4 all dev">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/fe01.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Salwar Kameez</h4></a>
                          <h6>Tk 3999.00</h6>
                          <p>Graceful cotton kurti with floral motifs, perfect for festive moments."</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>

                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="1">
                            <input type="hidden" name="product_name" value="Salwar Kameez">
                            <input type="hidden" name="product_price" value="3999.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/fe01.png">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-4 col-md-4 all dev">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/fe02.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Saree</h4></a>
                          <h6>Tk 4999.00</h6>
                          <p>"Graceful woman in pink saree, adorned in vibrant tradition."</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>

                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="2">
                            <input type="hidden" name="product_name" value="Saree">
                            <input type="hidden" name="product_price" value="4999.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/fe02.png">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 all dev">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/fe03.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Borka with Hijab</h4></a>
                          <h6>TK 3499.00</h6>
                          <p>Elegant black borka with graceful hijab, radiating modest cultural pride.</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>

                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="3">
                            <input type="hidden" name="product_name" value="Borka with Hijab">
                            <input type="hidden" name="product_price" value="3499.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/fe03.png">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 all dev">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/fe04.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Shoe</h4></a>
                          <h6>TK 1750.00</h6>
                          <p>Stylish d'Orsay flat with pointed toe, ankle strap elegance.</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>

                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="4">
                            <input type="hidden" name="product_name" value="Shoe">
                            <input type="hidden" name="product_price" value="1750.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/fe04.png">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 all dev">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/fe05.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Lehenga</h4></a>
                          <h6>Tk 12500.00</h6>
                          <p>Red and gold bridal lehenga radiates regal elegance and tradition.</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>

                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="5">
                            <input type="hidden" name="product_name" value="Lehenga">
                            <input type="hidden" name="product_price" value="12500.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/fe05.png">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 all dev">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/fe06.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Makeup Box</h4></a>
                          <h6>TK 2850.00</h6>
                          <p>Elegant black makeup box with mirror and essentials for glam.</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>

                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="6">
                            <input type="hidden" name="product_name" value="Makeup Box">
                            <input type="hidden" name="product_price" value="2850.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/fe06.png">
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

















<!-- kid -->







          <div class="col-md-12">
            <div class="filters-content">
                <div class="row grid">
                    <div class="col-lg-4 col-md-4 all kid">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/kid01.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Blue Floral</h4></a>
                          <h6>Tk 1,550.00</h6>
                          <p>Dusty blue floral dress with ruffles, lightweight and charming.</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>

                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="1">
                            <input type="hidden" name="product_name" value="Blue Floral">
                            <input type="hidden" name="product_price" value="1550.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/kid01.png">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>



                    <div class="col-lg-4 col-md-4 all kid">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/kid02.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Lavender Bow-Top</h4></a>
                          <h6>Tk 1,999.00</h6>
                          <p>"Lavender gingham check dress with shoulder bows, airy and elegant."</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>

                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="2">
                            <input type="hidden" name="product_name" value="Lavender Bow-Top">
                            <input type="hidden" name="product_price" value="1999.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/kid02.png">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 all kid">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/kid03.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Kid Combo</h4></a>
                          <h6>TK 2,499.00</h6>
                          <p>Off-white polo shirt with denim shorts, comfy and casual wear.</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>

                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="3">
                            <input type="hidden" name="product_name" value="Kid Combo">
                            <input type="hidden" name="product_price" value="2499.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/kid03.png">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 all kid">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/kid04.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Shirt</h4></a>
                          <h6>TK 1,050.00</h6>
                          <p>White short-sleeve shirt with pointed collar, crisp and elegant.</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>

                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="4">
                            <input type="hidden" name="product_name" value="Shirt">
                            <input type="hidden" name="product_price" value="1050.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/kid04.png">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 all kid">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/kid05.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Boys Kid Shoe</h4></a>
                          <h6>Tk 1,250.00</h6>
                          <p>Brown leather shoes with straps, soft lining, grippy soles.</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>

                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="5">
                            <input type="hidden" name="product_name" value="Boys Kid Shoe">
                            <input type="hidden" name="product_price" value="1250.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/kid05.png">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 all kid">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/kid06.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Female kid Shoe</h4></a>
                          <h6>TK 1,150.00</h6>
                          <p>Textured leather finish, adjustable strap, perfect for stylish toddlers.</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>

                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="6">
                            <input type="hidden" name="product_name" value="Female Kid Shoe">
                            <input type="hidden" name="product_price" value="1150.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/kid06.png">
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






















          <div class="col-md-12">
            <ul class="pages">
              <li class="active"><a href="#">1</a></li>
              <li><a href="#">2</a></li>
              <li><a href="#">3</a></li>
              <li><a href="#">4</a></li>
              <li><a href="#"><i class="fa fa-angle-double-right"></i></a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>


    <footer>
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="inner-content">
              <p>Copyright &copy; 2020 Crazy Cart Ltd.</p>
            </div>
          </div>
        </div>
      </div>
    </footer>


<?php
    include("includes/temp/footer.php");
?>