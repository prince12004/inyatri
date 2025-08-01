
    <div class="signup-page" style="background-image: url('./assets/images/topImg.png');">
        <!-- <div class="backgrounds"></div> -->
        <div class="signup-container">
            <div class="signup-main">
                <!-- Left Section -->
                <div class="left-section">
                    <img src="<?= base_url() ?>assets/images/loginbg.png" alt="Airplane" class="airplane-image" />
                    <div class="quote mainquote">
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
                    <h3 class="signup-head">Welcome Back! Please Login To Your <br /> Account.</h3>
                    <div class="tabss">
                        <a class="active">LOGIN</a>
                        <a href="<?= base_url('signup')?>">SIGN UP</a>
                    </div>
                    <form class="signup-form" id="loinForm" method="post" action="<?= base_url('login/authenticate') ?>">
                        <div class="input-icon">
                            <img src="<?= base_url() ?>assets/images/email.png" alt="Email" style="top: 56%;" />
                            <input type="email" name="email" placeholder="Email Address" required />
                        </div>

                        <div class="password-icon">
                            <img src="<?= base_url() ?>assets/images/passicon.png" alt="Toggle Password" style="position: absolute; cursor: pointer; margin-left: 10px;" />
                            <div class="input-icon">
                                <img src="<?= base_url() ?>assets/images/pass.png" alt="Main Icon" />
                                <input type="password" name="password" placeholder="Password" required />
                            </div>
                        </div>

                        <div class="terms forgotpassword">
                            <div class="terms-conditions">
                                <label class="switch">
                                    <input type="checkbox" class="round-button" checked />
                                    <span class="slider round"></span>
                                </label>
                                <label>Remember me</label>
                            </div>
                            <div class="forgot-password">
                                <a href="/forgotpass">Forgot Password</a>
                            </div>
                        </div>
                        <button type="submit" class="signup-button" style="margin-top: 40px;">LOGIN CONTINUE</button>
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
