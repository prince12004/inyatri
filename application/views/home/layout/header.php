<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>Inyatri</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"
    />
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=arrow_outward"
    />
    <link rel="stylesheet" href="<?= base_url() ?>/assets/css/style.css" />
    <link rel="stylesheet" href="<?= base_url() ?>/assets/css/commn.css" />
  </head>
  <body>
    <header class="header-main">
      <div class="header-top">
        <div class="logo">
            <img id="logo-img" src="assets/images/logowhite.png" alt="inyatri logo" />
          <!-- <img src="assets/images/logo.png" alt="inyatri logo" /> -->
        </div>
        <nav class="navbar">
          <ul class="nav-links">
            <li><a class="nav-link active" href="<?= base_url()?>">Home</a></li>
            <li><a class="nav-link" href="#">About Us</a></li>
            <li><a class="nav-link" href="#">Blog</a></li>
            <li><a class="nav-link" href="#">Faq's</a></li>
            <li><a class="nav-link" href="#">Contact Us</a></li>
          </ul>
          <div class="actions">
            <?php if($this->session->userdata('user_token')){?>
            <button class="create-btn" type="button" onclick="location.href='<?= base_url('profile') ?>'">
              <img src="assets/images/userimg.png" alt="" />
            </button>
              <?php }else{?>
            <button class="create-btn" type="button" onclick="location.href='<?= base_url('signup') ?>'">
              <img src="assets/images/userimg.png" alt="" />
              <span>Create Account</span>
            </button>
            <?php }?>
            <div class="cart">
              <img id="cart-img" src="assets/images/cartWhite.png" alt="" />
              <span class="cost">0</span>
            </div>
            <div class="dropdown">
              <select name="currency" id="price">
                <option>INR</option>
               <option>USD</option>
                      <!--<option>United Arab Emirates Dirham    AED</option>
                    <option>US Dollar</option> -->
              </select>
            </div>
            <img class="flag" src="assets/images/flag.png" alt="Language" />
            <div class="menu-icon">
              <img src="assets/images/slider.png" alt="" />
            </div>
          </div>
        </nav>
      </div>
    </header>
