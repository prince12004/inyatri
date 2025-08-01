<div class="top-bar-section">
      <div class="top-img">
        <img src="<?= base_url() ?>/assets/images/topImg.png" alt="" />
      </div>

      <div class="booking-container">
        <div class="tabs" id="tabs">
          <div class="tab active">
            <img src="<?= base_url() ?>/assets/images/self.png" alt="" />
            <p>Self Drive Cars</p>
          </div>
          <div class="tab">
            <img src="<?= base_url() ?>/assets/images/cab.png" alt="" />
            <p>Cabs</p>
          </div>
        </div>

        <div class="booking-form">
          <div class="radio-toggle">
            <div class="select-days">
              <label class="option">
                <input type="radio" name="rental" checked />
                <span class="icon"></span>
                <span class="text">Rentals</span>
              </label>
              <label class="option">
                <input type="radio" name="rental" />
                <span class="icon"></span>
                <span class="text">Monthly</span>
              </label>
            </div>
            <div class="self-drive">
              <p>Online Self Drive Booking</p>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Location</label>
              <select name="location" id="location">
                <option>Select location</option>
                <?php foreach ($city as $c) {?> 
                  <option value="<?= $c->city_id?>" ><?= $c->name?></option>
                <?php } ?>
              </select>
            </div>
            <div class="form-group">
              <label>Departure</label>
              <input name="pdate" id="pdate" type="date" />
            </div>
            <div class="form-group">
              <label>Return</label>
              <input name="rdate" id="rdate" type="date" />
            </div>
            <div class="form-group">
              <label>Pick-Up Time</label>
              <input name="ptime" id="ptime" type="time" />
            </div>
            <div class="form-group">
              <label>Drop Time</label>
              <input name="dtime" id="dtime" type="time" />
            </div>
            <div class="form-group search-btn">
              <a>
                <button type="button" id="search-btn" onclick="searchCars()">
                <img src="<?= base_url() ?>/assets/images/search.png" alt="" />
                <p>Search Cars</p>
                </button> 
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- -----------------------top-section------------------ -->
    <!-- ----------------------------carousel-A------------------ -->
    <div class="cars-cards">
      <div class="trending-cars">
        <h3>Trending Cars</h3>
        <div class="explore-img">
          <h2>Explore Trending Cars</h2>

          <img src="<?= base_url() ?>/assets/images/headingImg.png" alt="#" />
        </div>
        <img src="<?= base_url() ?>/assets/images/border-1.png" alt="#" style="width: 32%" />
      </div>
      <div class="red-border" style="margin: -5px 55px">
        <img src="<?= base_url() ?>/assets/images/redLineImg.png" alt="" />
      </div>

      <div id="carousel" class="owl-carousel owl-theme">
        <div class="item">
          <div class="car-image">
            <img src="<?= base_url() ?>/assets/images/carone.png" alt="Car" />
          </div>
          <div class="car-content">
            <div class="car-location">
              <p class="star">
                <span><i class="fa-solid fa-star"></i></span> 5
              </p>
              <span class="location">
                <img src="<?= base_url() ?>/assets/images/location.png" alt="" /> New Delhi,
                Dehradun, Haridwar...</span
              >
            </div>
            <h3 class="car-title">Lorem Ipsum Dummy Text</h3>
            <p class="car-description">
              Lorem Ipsum has the industry's standard dummy text ever since
            </p>
            <div class="car-footer">
              <p>From <span> ₹786 </span></p>
              <a href="#">
                <button class="book-btn">Book Now</button>
              </a>
            </div>
          </div>
        </div>

        <div class="item">
          <div class="car-image">
            <img src="<?= base_url() ?>/assets/images/cartwo.png" alt="Car" />
          </div>
          <div class="car-content">
            <div class="car-location">
              <p class="star">
                <span><i class="fa-solid fa-star"></i></span> 5
              </p>
              <span class="location">
                <img src="<?= base_url() ?>/assets/images/location.png" alt="" /> New Delhi,
                Dehradun, Haridwar...</span
              >
            </div>
            <h3 class="car-title">Lorem Ipsum Dummy Text</h3>
            <p class="car-description">
              Lorem Ipsum has the industry's standard dummy text ever since
            </p>
            <div class="car-footer">
              <p>From <span> ₹786 </span></p>
              <a href="#">
                <button class="book-btn">Book Now</button>
              </a>
            </div>
          </div>
        </div>

        <div class="item">
          <div class="car-image">
            <img src="<?= base_url() ?>/assets/images/carthree.png" alt="Car" />
          </div>
          <div class="car-content">
            <div class="car-location">
              <p class="star">
                <span><i class="fa-solid fa-star"></i></span> 5
              </p>
              <span class="location">
                <img src="<?= base_url() ?>/assets/images/location.png" alt="" /> New Delhi,
                Dehradun, Haridwar...</span
              >
            </div>
            <h3 class="car-title">Lorem Ipsum Dummy Text</h3>
            <p class="car-description">
              Lorem Ipsum has the industry's standard dummy text ever since
            </p>
            <div class="car-footer">
              <p>From <span> ₹786 </span></p>
              <a href="#">
                <button class="book-btn">Book Now</button>
              </a>
            </div>
          </div>
        </div>

        <div class="item">
          <div class="car-image">
            <img src="<?= base_url() ?>/assets/images/carfour.png" alt="Car" />
          </div>
          <div class="car-content">
            <div class="car-location">
              <p class="star">
                <span><i class="fa-solid fa-star"></i></span> 5
              </p>
              <span class="location">
                <img src="<?= base_url() ?>/assets/images/location.png" alt="" /> New Delhi,
                Dehradun, Haridwar...</span
              >
            </div>
            <h3 class="car-title">Lorem Ipsum Dummy Text</h3>
            <p class="car-description">
              Lorem Ipsum has the industry's standard dummy text ever since
            </p>
            <div class="car-footer">
              <p>From <span> ₹786 </span></p>
              <a href="#">
                <button class="book-btn">Book Now</button>
              </a>
            </div>
          </div>
        </div>

        <div class="item">
          <div class="car-image">
            <img src="<?= base_url() ?>/assets/images/carfive.png" alt="Car" />
          </div>
          <div class="car-content">
            <div class="car-location">
              <p class="star">
                <span><i class="fa-solid fa-star"></i></span> 5
              </p>
              <span class="location">
                <img src="<?= base_url() ?>/assets/images/location.png" alt="" /> New Delhi,
                Dehradun, Haridwar...</span
              >
            </div>
            <h3 class="car-title">Lorem Ipsum Dummy Text</h3>
            <p class="car-description">
              Lorem Ipsum has the industry's standard dummy text ever since
            </p>
            <div class="car-footer">
              <p>From <span> ₹786 </span></p>
              <a href="#">
                <button class="book-btn">Book Now</button>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- ----------------------------carousel-A------------------ -->
    <!-- --------------------------place-card---------------------- -->
    <div class="place-cards">
      <div class="recommended-place trending-cars">
        <div class="trending-carsA">
          <h3>Recommended for You</h3>
          <div class="explore-img">
            <h2>Best Recommended Places</h2>
            <img
              src="<?= base_url() ?>/assets/images/border-1.png"
              alt="#"
              style="position: relative; width: 76%; left: 0%"
            />
          </div>
        </div>

        <div class="Visit-place" id="selfdriveCar">
          <div class="driveCar active">
            <img src="<?= base_url() ?>/assets/images/m1.png" alt="" />
            <p>Self Drive Cars</p>
          </div>
          <div class="driveCar">
            <img src="<?= base_url() ?>/assets/images/cab.png" alt="" />
            <p>Cabs</p>
          </div>
          <!-- <div class="driveCar">
            <img src="<?= base_url() ?>/assets/images/flight.png" alt="" />
            <p>Flights</p>
          </div>
          <div class="driveCar">
            <img src="<?= base_url() ?>/assets/images/hotels.png" alt="" />
            <p>Hotels</p>
          </div>
          <div class="driveCar">
            <img src="<?= base_url() ?>/assets/images/package.png" alt="" />
            <p>Holiday Packages</p>
          </div> -->
        </div>
      </div>

      <div
        class="visit-place-card trending-cars"
        style="margin-bottom: 30px; display: flex; gap: 10px"
      >
        <div class="left">
          <div class="card-container">
            <div class="card">
              <img src="<?= base_url() ?>/assets/images/place1.png" alt="Image" />
              <div class="card-text">
                <h3>Lorem Ipsum Dummy Text</h3>
                <p>174 Simply Dummy</p>
              </div>
            </div>

            <div class="card" style="width: 520px">
              <img src="<?= base_url() ?>/assets/images/place2.png" alt="Image" />
              <div class="card-text">
                <h3>Lorem Ipsum Dummy Text</h3>
                <p>174 Simply Dummy</p>
              </div>
            </div>
          </div>

          <div class="card-place-row-two">
            <div class="card">
              <img src="<?= base_url() ?>/assets/images/place3.png" alt="Image" />
              <div class="card-text">
                <h3>Lorem Ipsum Dummy Text</h3>
                <p>174 Simply Dummy</p>
              </div>
            </div>

            <div class="card" style="width: 28%">
              <img src="<?= base_url() ?>/assets/images/place4.png" alt="Image" />
              <div class="card-text">
                <h3>Lorem Ipsum Dummy Text</h3>
                <p>174 Simply Dummy</p>
              </div>
            </div>

            <div class="card" style="width: 28%">
              <img src="<?= base_url() ?>/assets/images/place5.png" alt="Image" />
              <div class="card-text">
                <h3>Lorem Ipsum Dummy Text</h3>
                <p>174 Simply Dummy</p>
              </div>
            </div>
          </div>
        </div>
        <div class="card-placethree" style="width: 30%">
          <div class="card cards-three">
            <img
              src="<?= base_url() ?>/assets/images/place6.png"
              alt="image"
              style="width: 100%"
            />
            <div class="card-text">
              <h3>Lorem Ipsum Dummy Text</h3>
              <p>174 Simply Dummy</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- --------------------------place-card---------------------- -->
    <!-- ===================== choose Us========================-->
    <section>
      <div class="choose-us">
        <div class="choose-left">
          <h3>Why Choose Us</h3>
          <h2>These Popular Destinations Have A Lot To Offer</h2>
          <img
            src="<?= base_url() ?>/assets/images/border-1.png"
            alt="#"
            style="
              position: relative;
              width: 70%;
              left: 0%;
              margin-bottom: 10px;
            "
          />
          <p class="choose-dark">
            Lorem Ipsum is simply dummy text of the printing and typesetting
            industry. Lorem Ipsum has been the industry's standard dummy text
            ever since the 1500s, when an unknown printer took a galley of type
            and scrambled it to make a type specimen book. It has survived not
            only five centuries, but also the leap into electronic typesetting,
            remaining essentially unchanged.
          </p>
          <p class="choose-light">
            Lorem Ipsum is simply dummy text of the printing and typesetting
            industry.
          </p>
          <p class="choose-light">
            When an unknown printer took a galley of type and scrambled it to
            make a type specimen book. It has survived not only five centuries,
            but also the leap into electronic typesetting,
          </p>
          <p class="choose-light">
            When an unknown printer took a galley of type and scrambled it to
            make a type specimen book. It has survived not only five centuries,
            but also the leap into electronic typesetting,
          </p>

          <button>Find Out More</button>
        </div>
        <div class="choose-right">
          <img src="<?= base_url() ?>/assets/images/About-us.png" alt="#" />
        </div>
      </div>
    </section>
    <!-- ================================== -->
    <div class="special-offer" style="width: 90%; margin: 0px auto">
      <div class="offers" style="display: flex; justify-content: space-between">
        <div>
          <h1>Special Offers</h1>
          <img
            src="<?= base_url() ?>/assets/images/border-1.png"
            alt="#"
            style="
              position: relative;
              width: 36%;
              left: 0%;
              margin-bottom: 10px;
            "
          />
        </div>
        <div class="nav-link special-nav">
          <a href="#" class="active">Self Drive</a>
          <a href="#">Cabs</a>
          <a href="#">Flights</a>
          <a href="#">Hotels</a>
          <a href="#">Holiday Packages</a>
        </div>
        <a href="#" class="view-button">View All</a>
      </div>
      <div
        id="carousel-A"
        class="owl-carousel owl-theme"
        style="margin-top: 30px"
      >
        <div class="item-A">
          <div class="car-image">
            <img src="<?= base_url() ?>/assets/images/specialoffer2.png" alt="Car" />
          </div>
          <div class="offer-content right-side">
            <p class="buy">We Make Every Trips Special</p>
            <a href="#" class="book-button" style="right: 5px">Book Now</a>
          </div>
        </div>

        <div class="item-A">
          <div class="car-image">
            <img src="<?= base_url() ?>/assets/images/specialoffer1.png" alt="Car" />
          </div>
          <div class="offer-content">
            <p class="limited">Limited Offers</p>
            <p class="buy">Buy1, Get 1 Free Attractions</p>
            <a href="#">Book Now</a>
          </div>
        </div>

        <div class="item-A">
          <div class="car-image">
            <img src="<?= base_url() ?>/assets/images/specialoffer3.png" alt="Car" />
          </div>
          <div class="offer-content">
            <p
              class="limited"
              style="
                color: #ffffff !important;
                background-color: #ff6224;
                padding: 5px 10px !important;
                border-radius: 10px !important;
                width: 65%;
              "
            >
              Limited Offers
            </p>
            <p class="yellow-content">Buy1, Get 1 Free</p>
            <p class="yellow-content">Attractions</p>
            <a href="#" style="margin-top: 10px !important">Book Now</a>
          </div>
        </div>

        <div class="item-A">
          <div class="car-image">
            <img src="<?= base_url() ?>/assets/images/specialoffer3.png" alt="Car" />
          </div>
          <div class="offer-content">
            <p class="limited">Limited Offers</p>
            <p>Buy1, Get 1 Free Attractions</p>
            <a href="#">Book Now</a>
          </div>
        </div>
      </div>
    </div>

    <section>
      <div class="video">
        <div class="content-video">
          <p class="video-ornage">Lorem Ipsum is simply dummy text</p>
          <h3>Keep Things Flexible</h3>
          <p class="white-video">
            Use Reserve Now & Pay Later To Secure The Activities You Don't Want
            To Miss Without Being Locked In.
          </p>
          <img src="<?= base_url() ?>/assets/images/play-icon.png" alt="#" />
        </div>
      </div>
    </section>

    <section>
      <div class="testmonial">
        <h3>Client Testimonails</h3>
        <h2>What Client Say About Us</h2>
        <img
          src="<?= base_url() ?>/assets/images/border-1.png"
          alt="#"
          style="position: relative; width: 36%; left: 0%; margin-bottom: 10px"
        />
        <div
          id="carousel-B"
          class="owl-carousel owl-theme"
          style="margin-top: 15px; margin-bottom: 25px;"
        >
          <div class="item">
            <div class="review">
              <img src="<?= base_url() ?>/assets/images/commants.png" alt="#" class="comments" />
              <p style="display: flex; gap: 10px">
                <img
                  src="<?= base_url() ?>/assets/images/calendar.png"
                  alt="#"
                  style="width: 5%"
                />04 Fab 2025
              </p>
              <h4>Lorem Ipsum is simply dummy text</h4>
              <p>
                Lorem Ipsum is simply dummy text of the printing and typesetting
                industry. Lorem Ipsum has been the industry's standard dummy
                text ever since the 1500s, when an unknown printer took a galley
                of type and scrambled it to make a type specimen...
              </p>
              <div class="name">
                <p style="display: flex; gap: 10px; align-items: center">
                  <img
                    src="<?= base_url() ?>/assets/images/vectorMask.png"
                    alt="#"
                    style="width: 30%"
                  />
                  LOREM IPSUM
                </p>
                 <div class="stars">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="review">
              <img src="<?= base_url() ?>/assets/images/commants.png" alt="#" class="comments" />
              <p style="display: flex; gap: 10px">
                <img
                  src="<?= base_url() ?>/assets/images/calendar.png"
                  alt="#"
                  style="width: 5%"
                />04 Fab 2025
              </p>
              <h4>Lorem Ipsum is simply dummy text</h4>
              <p>
                Lorem Ipsum is simply dummy text of the printing and typesetting
                industry. Lorem Ipsum has been the industry's standard dummy
                text ever since the 1500s, when an unknown printer took a galley
                of type and scrambled it to make a type specimen...
              </p>
              <div class="name">
                <p style="display: flex; gap: 15px; align-items: center">
                  <img
                    src="<?= base_url() ?>/assets/images/vectorMask.png"
                    alt="#"
                    style="width: 30%"
                  />
                  LOREM IPSUM
                </p>
                <div class="stars">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="review">
              <img src="<?= base_url() ?>/assets/images/commants.png" alt="#" class="comments" />
              <p style="display: flex; gap: 10px">
                <img
                  src="<?= base_url() ?>/assets/images/calendar.png"
                  alt="#"
                  style="width: 5%"
                />04 Fab 2025
              </p>
              <h4>Lorem Ipsum is simply dummy text</h4>
              <p>
                Lorem Ipsum is simply dummy text of the printing and typesetting
                industry. Lorem Ipsum has been the industry's standard dummy
                text ever since the 1500s, when an unknown printer took a galley
                of type and scrambled it to make a type specimen...
              </p>
              <div class="name">
                <p style="display: flex; gap: 10px; align-items: center">
                  <img
                    src="<?= base_url() ?>/assets/images/vectorMask.png"
                    alt="#"
                    style="width: 30%"
                  />
                  LOREM IPSUM
                </p>
                 <div class="stars">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="review">
              <img src="<?= base_url() ?>/assets/images/commants.png" alt="#" class="comments" />
              <p style="display: flex; gap: 10px">
                <img
                  src="<?= base_url() ?>/assets/images/calendar.png"
                  alt="#"
                  style="width: 5%"
                />04 Fab 2025
              </p>
              <h4>Lorem Ipsum is simply dummy text</h4>
              <p>
                Lorem Ipsum is simply dummy text of the printing and typesetting
                industry. Lorem Ipsum has been the industry's standard dummy
                text ever since the 1500s, when an unknown printer took a galley
                of type and scrambled it to make a type specimen...
              </p>
              <div class="name">
                <p style="display: flex; gap: 10px; align-items: center">
                  <img
                    src="<?= base_url() ?>/assets/images/vectorMask.png"
                    alt="#"
                    style="width: 30%"
                  />
                  LOREM IPSUM
                </p>
                <div class="stars">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="review">
              <img src="<?= base_url() ?>/assets/images/commants.png" alt="#" class="comments" />
              <p style="display: flex; gap: 10px">
                <img
                  src="<?= base_url() ?>/assets/images/calendar.png"
                  alt="#"
                  style="width: 5%"
                />04 Fab 2025
              </p>
              <h4>Lorem Ipsum is simply dummy text</h4>

              <p>
                Lorem Ipsum is simply dummy text of the printing and typesetting
                industry. Lorem Ipsum has been the industry's standard dummy
                text ever since the 1500s, when an unknown printer took a galley
                of type and scrambled it to make a type specimen...
              </p>
              <div class="name">
                <p style="display: flex; gap: 10px; align-items: center">
                  <img
                    src="<?= base_url() ?>/assets/images/vectorMask.png"
                    alt="#"
                    style="width: 30%"
                  />
                  LOREM IPSUM
                </p>
                <div class="stars">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ========================================== -->
    <section style="margin-top: 60px;">
      <div class="blogs" style="width: 90%; margin: 0px auto">
        <h3>Blog & Articles</h3>
        <h2>Get Inspiration For Your Next Trip</h2>
        <img
          src="<?= base_url() ?>/assets/images/border-1.png"
          alt="#"
          style="position: relative; width: 36%; left: 0%; margin-bottom: 10px"
        />
        <div
          id="carousel-C"
          class="owl-carousel owl-theme"
          style="margin-top: 30px"
        >
          <div class="item">
            <div class="blog" style="margin: 5px">
              <p class="image-top">Cultutal</p>
              <img
                src="<?= base_url() ?>/assets/images/blog1.png"
                alt="#"
                style="position: relative"
              />
              <div
                class="review"
                style="
                  position: relative;
                  z-index: 5;
                  top: -30px;
                  margin: 0px !important;
                "
              >
                <div class="time" style="display: flex; gap: 5px">
                  <p style="display: flex; align-items: center">
                    <img
                      src="<?= base_url() ?>/assets/images/calendar-2.png"
                      alt="#"
                      style="width: 16%"
                    />12 Feb 2025
                  </p>
                  <p style="display: flex; align-items: center">
                    <img
                      src="<?= base_url() ?>/assets/images/watch.png"
                      alt="#"
                      style="width: 20%"
                    />8 mins
                  </p>
                  <p style="display: flex; align-items: center">
                    <img
                      src="<?= base_url() ?>/assets/images/comment.png"
                      alt="#"
                      style="width: 15%"
                    />54 comments
                  </p>
                </div>
                <h5>
                  Lorem Ipsum is simply dummy text of the printing & typesetting
                  industry.
                </h5>
                <p class="blogs-cards">
                  when an unknown printer took a galley of type...
                </p>
                <div class="name-A">
                  <p
                    style="display: flex; gap: 10px; align-items: center"
                    class="name-B"
                  >
                    <img
                      src="<?= base_url() ?>/assets/images/vectorMask.png"
                      alt="#"
                      style="width: 30%"
                    />
                    LOREM IPSUM
                  </p>
                  <div class="reading">
                    <button>Keep Reading</button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="blog" style="margin: 5px">
              <p class="image-top">Travel</p>
              <img
                src="<?= base_url() ?>/assets/images/blog2.png"
                alt="#"
                style="position: relative"
              />
              <div
                class="review"
                style="
                  position: relative;
                  z-index: 5;
                  top: -30px;
                  margin: 0px !important;
                "
              >
                <div class="time" style="display: flex; gap: 5px">
                  <p style="display: flex; align-items: center">
                    <img
                      src="<?= base_url() ?>/assets/images/calendar-2.png"
                      alt="#"
                      style="width: 16%"
                    />12 Feb 2025
                  </p>
                  <p style="display: flex; align-items: center">
                    <img
                      src="<?= base_url() ?>/assets/images/watch.png"
                      alt="#"
                      style="width: 20%"
                    />8 mins
                  </p>
                  <p style="display: flex; align-items: center">
                    <img
                      src="<?= base_url() ?>/assets/images/comment.png"
                      alt="#"
                      style="width: 15%"
                    />54 comments
                  </p>
                </div>
                <h5>
                  Lorem Ipsum is simply dummy text of the printing & typesetting
                  industry.
                </h5>
                <p class="blogs-cards">
                  when an unknown printer took a galley of type...
                </p>
                <div class="name-A">
                  <p
                    style="display: flex; gap: 10px; align-items: center"
                    class="name-B"
                  >
                    <img
                      src="<?= base_url() ?>/assets/images/vectorMask.png"
                      alt="#"
                      style="width: 30%"
                    />
                    LOREM IPSUM
                  </p>
                  <div class="reading">
                    <button>Keep Reading</button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="blog" style="margin: 5px">
              <p class="image-top">Discovery</p>
              <img
                src="<?= base_url() ?>/assets/images/blog3.png"
                alt="#"
                style="position: relative"
              />
              <div
                class="review"
                style="
                  position: relative;
                  z-index: 5;
                  top: -30px;
                  margin: 0px !important;
                "
              >
                <div class="time" style="display: flex; gap: 5px">
                  <p style="display: flex; align-items: center">
                    <img
                      src="<?= base_url() ?>/assets/images/calendar-2.png"
                      alt="#"
                      style="width: 16%"
                    />12 Feb 2025
                  </p>
                  <p style="display: flex; align-items: center">
                    <img
                      src="<?= base_url() ?>/assets/images/watch.png"
                      alt="#"
                      style="width: 20%"
                    />8 mins
                  </p>
                  <p style="display: flex; align-items: center">
                    <img
                      src="<?= base_url() ?>/assets/images/comment.png"
                      alt="#"
                      style="width: 15%"
                    />54 comments
                  </p>
                </div>
                <h5>
                  Lorem Ipsum is simply dummy text of the printing & typesetting
                  industry.
                </h5>
                <p class="blogs-cards">
                  when an unknown printer took a galley of type...
                </p>
                <div class="name-A">
                  <p
                    style="display: flex; gap: 10px; align-items: center"
                    class="name-B"
                  >
                    <img
                      src="<?= base_url() ?>/assets/images/vectorMask.png"
                      alt="#"
                      style="width: 30%"
                    />
                    LOREM IPSUM
                  </p>
                  <div class="reading">
                    <button>Keep Reading</button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="blog" style="margin: 5px">
              <p class="image-top">Cultutal</p>
              <img
                src="<?= base_url() ?>/assets/images/blog4.png"
                alt="#"
                style="position: relative"
              />
              <div
                class="review"
                style="
                  position: relative;
                  z-index: 5;
                  top: -30px;
                  margin: 0px !important;
                "
              >
                <div class="time" style="display: flex; gap: 5px">
                  <p style="display: flex; align-items: center">
                    <img
                      src="<?= base_url() ?>/assets/images/calendar-2.png"
                      alt="#"
                      style="width: 16%"
                    />12 Feb 2025
                  </p>
                  <p style="display: flex; align-items: center">
                    <img
                      src="<?= base_url() ?>/assets/images/watch.png"
                      alt="#"
                      style="width: 20%"
                    />8 mins
                  </p>
                  <p style="display: flex; align-items: center">
                    <img
                      src="<?= base_url() ?>/assets/images/comment.png"
                      alt="#"
                      style="width: 15%"
                    />54 comments
                  </p>
                </div>
                <h5>
                  Lorem Ipsum is simply dummy text of the printing & typesetting
                  industry.
                </h5>
                <p class="blogs-cards">
                  when an unknown printer took a galley of type...
                </p>
                <div class="name-A">
                  <p
                    style="display: flex; gap: 10px; align-items: center"
                    class="name-B"
                  >
                    <img
                      src="<?= base_url() ?>/assets/images/vectorMask.png"
                      alt="#"
                      style="width: 30%"
                    />
                    LOREM IPSUM
                  </p>
                  <div class="reading">
                    <button>Keep Reading</button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="blog" style="margin: 5px">
              <img
                src="<?= base_url() ?>/assets/images/blog1.png"
                alt="#"
                style="position: relative"
              />
              <div
                class="review"
                style="
                  position: relative;
                  z-index: 5;
                  top: -30px;
                  margin: 0px !important;
                "
              >
                <div class="time" style="display: flex; gap: 5px">
                  <p style="display: flex; align-items: center">
                    <img
                      src="<?= base_url() ?>/assets/images/calendar-2.png"
                      alt="#"
                      style="width: 16%"
                    />12 Feb 2025
                  </p>
                  <p style="display: flex; align-items: center">
                    <img
                      src="<?= base_url() ?>/assets/images/watch.png"
                      alt="#"
                      style="width: 20%"
                    />8 mins
                  </p>
                  <p style="display: flex; align-items: center">
                    <img
                      src="<?= base_url() ?>/assets/images/comment.png"
                      alt="#"
                      style="width: 15%"
                    />54 comments
                  </p>
                </div>
                <h5>
                  Lorem Ipsum is simply dummy text of the printing & typesetting
                  industry.
                </h5>
                <p class="blogs-cards">
                  when an unknown printer took a galley of type...
                </p>
                <div class="name-A">
                  <p
                    style="display: flex; gap: 10px; align-items: center"
                    class="name-B"
                  >
                    <img
                      src="<?= base_url() ?>/assets/images/vectorMask.png"
                      alt="#"
                      style="width: 30%"
                    />
                    LOREM IPSUM
                  </p>
                  <div class="reading">
                    <button>Keep Reading</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

