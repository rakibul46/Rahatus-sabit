<?php
    session_start();
    if(isset($_SESSION['login_user'])){

    include("includes/db/db.php");
    include("includes/temp/header.php");

    $page = "all";
    if(isset($_GET['page'])){
      $page = $_GET['page'];
    }

    if($page=="all"){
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

    
    <div class="page-heading contact-heading header-text">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="text-content">
              <h4>contact us</h4>
              <h2>You Find us Here</h2>
            </div>
          </div>
        </div>
      </div>
    </div>


    <div class="find-us">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <h2>Our Location on Maps</h2>
            </div>
          </div>
          <div class="col-md-8">

            <div id="map">
                        
               <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12009.300905473685!2d90.31000203854369!3d23.87560055735871!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c23dd12bbc75%3A0x313d214552eabe56!2sDaffodil%20Smart%20City!5e1!3m2!1sen!2sbd!4v1754424385931!5m2!1sen!2sbd" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>
          <div class="col-md-4">
            <div class="left-content">
              <h4>About our office</h4>
              <p>At our workspace, innovation meets collaboration. We’re driven by purpose, fueled by creativity, and committed to delivering real-time solutions that matter. Our team thrives in a culture of integrity, adaptability, and shared growth—where every idea counts and every voice is heard.</p>
              <ul class="social-icons">
                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    
    <div class="send-message">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <h2>Send us a Message</h2>
            </div>
          </div>
          <div class="col-md-8">
            <div class="contact-form">
              <form id="contact" action="?page=send" method="post">
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <fieldset>
                      <input name="name" type="text" class="form-control" id="name" placeholder="Full Name" required="">
                    </fieldset>
                    <small class="form-text text-muted mb-4 text-danger"><?php 
                            if(isset($_SESSION['nameErr'])){
                                echo $_SESSION['nameErr'];
                                unset($_SESSION['nameErr']);
                            }
                    ?></small>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <fieldset>
                      <input name="email" type="text" class="form-control" id="email" placeholder="E-Mail Address" required="">
                    </fieldset>
                    <small class="form-text text-muted mb-4 text-danger"><?php 
                            if(isset($_SESSION['emailErr'])){
                                echo $_SESSION['emailErr'];
                                unset($_SESSION['emailErr']);
                            }
                    ?></small>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <fieldset>
                      <input name="subject" type="text" class="form-control" id="subject" placeholder="Subject" required="">
                    </fieldset>
                    <small class="form-text text-muted mb-4 text-danger"><?php 
                            if(isset($_SESSION['subErr'])){
                                echo $_SESSION['subErr'];
                                unset($_SESSION['subErr']);
                            }
                    ?></small>
                  </div>
                  <div class="col-lg-12">
                    <fieldset>
                      <textarea name="message" rows="6" class="form-control" id="message" placeholder="Your Message" required=""></textarea>
                    </fieldset>
                    <small class="form-text text-muted mb-4 text-danger"><?php 
                            if(isset($_SESSION['messErr'])){
                                echo $_SESSION['messErr'];
                                unset($_SESSION['messErr']);
                            }
                    ?></small>
                  </div>
                  <div class="col-lg-12">
                    <fieldset>
                      <button type="submit" id="form-submit" class="filled-button">Send Message</button>
                    </fieldset>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <div class="col-md-4">
            <ul class="accordion">
              <li>
                  <a>About Crazy Cart</a>
                  <div class="content">
                      <p>Redefining men’s fashion with Bangladeshi flair—stylish, affordable, and community-focused.</p>
                  </div>
              </li>
              <li>
                  <a>Men’s Fashion Picks</a>
                  <div class="content">
                      <p>Discover trending styles made to fit your personality and culture.</p>
                  </div>
              </li>
              <li>
                  <a>Seller Support</a>
                  <div class="content">
                      <p>Tools and guidance for sellers—easy onboarding and real-time help.</p>
                  </div>
              </li>
              <li>
                  <a>Order & Delivery Info</a>
                  <div class="content">
                      <p>Fast delivery, simple payments, and flexible return options across Bangladesh.</p>
                  </div>
              </li>
            </ul>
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
              <p>Copyright &copy; 2025 Crazy Cart Ltd.
            
            
            </div>
          </div>
        </div>
      </div>
    </footer>

    <?php
    }else if($page=="send"){
      if($_SERVER['REQUEST_METHOD'] == "POST"){
        $full_name = $_POST['name'];
        $email = $_POST['email'];
        $subject = $_POST['subject'];
        $message = $_POST['message'];
      }

      $messErr = $nameErr = $emailErr = $subErr = "";
      if(empty($full_name)){
        $nameErr = "Enter the full name please";
      }else{
        $exp = "/^[a-zA-Z-'_ ]*$/";
        if(!preg_match($exp,$full_name)){
            $nameErr = "Enter valid name format";
        }
      }
      if(empty($_POST['email']))
      {
        $emailErr = "Enter an email Please";
      }else{
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $emailErr = "Enter valid email format";
        }
      }

      if(empty($subject)){
        $subErr = "Enter a subject please";
      }

      if(empty($message)){
        $messErr = "Enter a message please";
      }

      $statement = $connect->prepare("INSERT INTO messages (full_name,email,`subject`,`message`,created_at)
      VALUES (?,?,?,?,now())");

      if(empty($messErr) && empty($nameErr) && empty($emailErr) && empty($subErr)){
        $statement->execute(array($full_name,$email,$subject,$message));
        header("Location:index.php");
      }else{
        $_SESSION['nameErr'] = $nameErr;
        $_SESSION['emailErr'] = $emailErr;
        $_SESSION['subErr'] = $subErr;
        $_SESSION['messErr'] = $messErr;
        header("Location:contact.php");
      }
    }

    ?>


<?php
    include("includes/temp/footer.php");
  }else{
    $_SESSION['login_message'] = "Login First";
    header("Location:login.php");
}
?>