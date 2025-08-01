
  <div class="signup-page" style="background-image: url('./assets/images/topImg.png');">
    <div class="signup-container">
      <div class="signup-main">

        <!-- Left Section -->
        <div class="left-section">
          <img src="<?= base_url() ?>assets/images/airoplane.png" alt="Airplane" class="airplane-image" />
          <div class="quote">
            <p>
              “Lorem Ipsum is simply dummy text the printing typesetting industry.
              Lorem Ipsum has been the industry's standard dummy text ever since”
            </p>
            <div class="navigation-buttons">
              <button class="nav-btn"><i class="fa-solid fa-arrow-right" style="font-size: 15px; color: #FFFFFF; padding: 10px;"></i></button>
              <button class="nav-btn"><i class="fa-solid fa-arrow-right" style="font-size: 15px; color: #FFFFFF; padding: 10px;"></i></button>
            </div>
          </div>
        </div>

        <!-- Right Section -->
        <div class="right-section">
          <div class="logo">
            <img src="<?= base_url() ?>assets/images/logo.png" alt="Logo" />
          </div>
          <h3 class="signup-head">PLEASE COMPLETE TO CREATE YOUR <br> ACCOUNT.</h3>

          <div class="tabss">
            <a href="<?= base_url('login')?>">LOGIN</a>
            <a class="active">SIGN UP</a>
          </div>

          <form class="signup-form" id="signupForm" method="post" action="<?= base_url('signup') ?>">
            <div class="inputs-main">
              <div class="input-icon">
                <img src="<?= base_url() ?>assets/images/user.png" alt="User" />
                <input type="text" name="firstname" placeholder="First Name" required />
              </div>
              <div class="input-icon">
                <img src="<?= base_url() ?>assets/images/user.png" alt="User" />
                <input type="text" name="lastname" placeholder="Last Name" required />
              </div>
            </div>

            <div class="input-icon">
              <img src="<?= base_url() ?>assets/images/user.png" alt="Phone" />
              <input type="number" name="mobile" placeholder="Phone Number" required />
            </div>

            <div class="input-icon">
              <img src="<?= base_url() ?>assets/images/email.png" alt="Email" style="top: 56%;" />
              <input type="email" name="email" placeholder="Email Address" required />
            </div>

            <div class="inputs-main">
              <div class="input-icon">
                <img src="<?= base_url() ?>assets/images/pass.png" alt="Password" />
                <input type="password" name="pss" placeholder="Password" required />
              </div>
              <div class="input-icon">
                <img src="<?= base_url() ?>assets/images/pass.png" alt="Confirm Password" />
                <input type="password" name="password" placeholder="Confirm Password" required />
              </div>
            </div>

            <div class="terms">
              <input type="checkbox" />
              <label>I agree with terms and conditions</label>
            </div>

            <button type="submit" class="signup-button">Sign Up</button>
          </form>

          <div class="or-section">
            <span>Or</span>
          </div>

          <div class="social-buttons">
            <a href="<?= base_url('login-google')?>" class="google-button">
              <img src="<?= base_url() ?>assets/images/googlenew.png" alt="Google" />
            </a>
            <a href="#" class="facebook-button">
              <img src="<?= base_url() ?>assets/images/facebooknew.png" alt="Facebook" />
            </a>
          </div>

          <div class="footers">
            <p>Term of use. <a href="#">Privacy Policy</a></p>
          </div>
        </div>

      </div>
    </div>
  </div>
 