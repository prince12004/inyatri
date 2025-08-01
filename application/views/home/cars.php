
    <!-- --------------------------header--------------------- -->
    <!-- ---------------------top-bar------------------------- -->
    <div class="top-bar-section">
      <div class="top-img">
        <img src="<?= base_url() ?>/assets/images/topbg.png" alt="" style="height: 56vh" />
      </div>

      <div class="booking-container cars_search">
        <div class="cabs">
          <h2>Cars Search</h2>
          <p>
            <a href="<?= base_url()?>"> Home </a>
            <i class="fa-solid fa-chevron-right"></i> Cars Search
          </p>
        </div>
        <img src="<?= base_url() ?>/assets/images/Lines.png" alt="" style="width: 180px" />
      </div>
    </div>
    <section class="top_section">
      <div class="main_top_section">
        <div class="top_section_left">
          <div class="booking-form bookings_new">
            <div class="form-row from_row" style="gap: 11px">
              <div class="form-group groups">
                <label>Trip Type</label>
                <div class="trip-type">
                  <img src="<?= base_url() ?>/assets/images/icon1.png" alt="" />
                  <p>Rentals</p>
                </div>
              </div>
              <div class="form-group groups">
                <label>From</label>
                <div class="trip-type">
                  <img src="<?= base_url() ?>/assets/images/icon2.png" alt="" />
                  <p>Bengaluru</p>
                </div>
              </div>
              <div class="form-group groups">
                <label>Departure</label>
                <div class="trip-type">
                  <img src="<?= base_url() ?>/assets/images/icon3.png" alt="" />
                  <input type="date" />
                </div>
              </div>
              <div class="form-group groups" style="gap: 4px">
                <label>Return</label>
                <div class="trip-type">
                  <img src="<?= base_url() ?>/assets/images/icon5.png" alt="" />
                  <input type="date" />
                </div>
              </div>
              <div class="form-group groups">
                <label>Pick-Up Time</label>
                <div class="trip-type">
                  <img src="<?= base_url() ?>/assets/images/icon4.png" alt="" />
                  <input type="time" />
                </div>
              </div>
              <div class="form-group groups">
                <label>Drop Time</label>
                <div class="trip-type">
                  <img src="<?= base_url() ?>/assets/images/icon4.png" alt="" />
                  <input type="time" />
                </div>
              </div>
              <div class="form-group groups search-btns">
                <a href="<?= base_url()?>cars">
                  <img
                    src="<?= base_url() ?>/assets/images/search.png"
                    alt=""
                    style="width: 13px"
                  />
                  <p>Search Cars</p>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="booking_listings">
      <div class="bookings_list">
        <div class="bookings_left">
          <div class="filter-container">
            <!-- Header -->
            <div class="filter-header">
              <h2 class="filter-title">FILTER</h2>
              <button class="reset-btn" onclick="resetFilters()">Reset</button>
            </div>

            <!-- Search -->
            <div class="filter-section">
              <h3 class="section-title" style="margin-bottom: 12px !important;">
                Search By Car Name
              </h3>
              <div class="search-container">
                <span class="search-icon">
                     <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input
                  type="text"
                  class="search-input"
                  placeholder="Search by Car Name"
                  id="searchInput"
                />
              </div>
            </div>

            <!-- Car Type -->
            <div class="filter-section">
              <div class="section-header">
                <h3 class="section-title">CAR TYPE</h3>
                <button class="toggle-btn" onclick="toggleSection('carType')">
                  <span id="carTypeToggle">⌃</span>
                </button>
              </div>
              <div class="filter-options" id="carTypeOptions">
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="carType"
                      value="sedan"
                      class="option-input"
                    />
                    Sedan
                  </label>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="carType"
                      value="hatchback"
                      class="option-input"
                    />
                    Hatchback
                  </label>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="carType"
                      value="suv"
                      class="option-input"
                    />
                    SUV
                  </label>
                </div>
              </div>
            </div>

            <!-- Car Brands -->
            <div class="filter-section">
              <div class="section-header">
                <h3 class="section-title">CAR BRANDS</h3>
                <button class="toggle-btn" onclick="toggleSection('carBrands')">
                  <span id="carBrandsToggle">⌃</span>
                </button>
              </div>
              <div class="filter-options" id="carBrandsOptions">
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="checkbox"
                      name="carBrand"
                      value="tata"
                      class="option-input"
                    />
                    TATA
                  </label>
                  <span class="brand-count">24</span>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="checkbox"
                      name="carBrand"
                      value="maruti"
                      class="option-input"
                    />
                    Maruti
                  </label>
                  <span class="brand-count">18</span>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="checkbox"
                      name="carBrand"
                      value="hyundai"
                      class="option-input"
                    />
                    Hyundai
                  </label>
                  <span class="brand-count">16</span>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="checkbox"
                      name="carBrand"
                      value="honda"
                      class="option-input"
                    />
                    Honda
                  </label>
                  <span class="brand-count">15</span>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="checkbox"
                      name="carBrand"
                      value="mahindra"
                      class="option-input"
                    />
                    Mahindra
                  </label>
                  <span class="brand-count">8</span>
                </div>
                <div class="hidden-brands" id="hiddenBrands">
                  <div class="option-item">
                    <label class="option-label">
                      <input
                        type="checkbox"
                        name="carBrand"
                        value="toyota"
                        class="option-input"
                      />
                      Toyota
                    </label>
                    <span class="brand-count">12</span>
                  </div>
                  <div class="option-item">
                    <label class="option-label">
                      <input
                        type="checkbox"
                        name="carBrand"
                        value="kia"
                        class="option-input"
                      />
                      Kia
                    </label>
                    <span class="brand-count">10</span>
                  </div>
                  <div class="option-item">
                    <label class="option-label">
                      <input
                        type="checkbox"
                        name="carBrand"
                        value="nissan"
                        class="option-input"
                      />
                      Nissan
                    </label>
                    <span class="brand-count">6</span>
                  </div>
                </div>
                <button
                  class="show-more-btn"
                  onclick="toggleBrands()"
                  id="showMoreBtn"
                >
                  Show More
                </button>
              </div>
            </div>

            <!-- Fuel Type -->
            <div class="filter-section">
              <div class="section-header">
                <h3 class="section-title">FUEL TYPE</h3>
                <button class="toggle-btn" onclick="toggleSection('fuelType')">
                  <span id="fuelTypeToggle">⌃</span>
                </button>
              </div>
              <div class="filter-options" id="fuelTypeOptions">
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="fuelType"
                      value="petrol"
                      class="option-input"
                    />
                    Petrol
                  </label>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="fuelType"
                      value="diesel"
                      class="option-input"
                    />
                    Diesel
                  </label>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="fuelType"
                      value="cng"
                      class="option-input"
                    />
                    CNG
                  </label>
                </div>
              </div>
            </div>

            <!-- Capacity -->
            <div class="filter-section">
              <div class="section-header">
                <h3 class="section-title">CAPACITY</h3>
                <button class="toggle-btn" onclick="toggleSection('capacity')">
                  <span id="capacityToggle">⌃</span>
                </button>
              </div>
              <div class="filter-options" id="capacityOptions">
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="capacity"
                      value="4"
                      class="option-input"
                    />
                    04 Seater
                  </label>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="capacity"
                      value="5"
                      class="option-input"
                    />
                    05 Seater
                  </label>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="capacity"
                      value="6"
                      class="option-input"
                    />
                    06 Seater
                  </label>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="capacity"
                      value="7"
                      class="option-input"
                    />
                    07 Seater
                  </label>
                </div>
              </div>
            </div>

            <!-- Transmission -->
            <div class="filter-section">
              <div class="section-header">
                <h3 class="section-title">CAR TRANSMISSION</h3>
                <button
                  class="toggle-btn"
                  onclick="toggleSection('transmission')"
                >
                  <span id="transmissionToggle">⌃</span>
                </button>
              </div>
              <div class="filter-options" id="transmissionOptions">
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="transmission"
                      value="manual"
                      class="option-input"
                    />
                    Manual
                  </label>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="transmission"
                      value="automatic"
                      class="option-input"
                    />
                    Automatic
                  </label>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="transmission"
                      value="hybrid"
                      class="option-input"
                    />
                    Hybrid
                  </label>
                </div>
              </div>
            </div>

            <!-- Price Range -->
            <div class="filter-section">
              <div class="section-header">
                <h3 class="section-title">PRICE PER DAY</h3>
                <button class="toggle-btn" onclick="toggleSection('price')">
                  <span id="priceToggle">⌃</span>
                </button>
              </div>
              <div class="filter-options price-section" id="priceOptions">
                <div class="price-display" id="priceDisplay">₹ 5,000</div>
                <input
                  type="range"
                  class="price-slider"
                  min="1000"
                  max="10000"
                  value="5000"
                  id="priceSlider"
                />
                <div class="price-range">
                  <span>₹ 1,000</span>
                  <span>₹ 10,000</span>
                </div>
                <div class="price-info" id="priceInfo">
                  Range: ₹ 1,000 - ₹ 10,000
                </div>
              </div>
            </div>

            <!-- Reviews -->
            <div class="filter-section">
              <div class="section-header">
                <h3 class="section-title">REVIEWS</h3>
                <button class="toggle-btn" onclick="toggleSection('reviews')">
                  <span id="reviewsToggle">⌃</span>
                </button>
              </div>
              <div class="filter-options" id="reviewsOptions">
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="rating"
                      value="5"
                      class="option-input"
                    />
                    <div class="star-rating">
                      <span class="star filled">★</span>
                      <span class="star filled">★</span>
                      <span class="star filled">★</span>
                      <span class="star filled">★</span>
                      <span class="star filled">★</span>
                      <span class="star-text">5 Star</span>
                    </div>
                  </label>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="rating"
                      value="4"
                      class="option-input"
                    />
                    <div class="star-rating">
                      <span class="star filled">★</span>
                      <span class="star filled">★</span>
                      <span class="star filled">★</span>
                      <span class="star filled">★</span>
                      <span class="star">★</span>
                      <span class="star-text">4 Star</span>
                    </div>
                  </label>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="rating"
                      value="3"
                      class="option-input"
                    />
                    <div class="star-rating">
                      <span class="star filled">★</span>
                      <span class="star filled">★</span>
                      <span class="star filled">★</span>
                      <span class="star">★</span>
                      <span class="star">★</span>
                      <span class="star-text">3 Star</span>
                    </div>
                  </label>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="rating"
                      value="2"
                      class="option-input"
                    />
                    <div class="star-rating">
                      <span class="star filled">★</span>
                      <span class="star filled">★</span>
                      <span class="star">★</span>
                      <span class="star">★</span>
                      <span class="star">★</span>
                      <span class="star-text">2 Star</span>
                    </div>
                  </label>
                </div>
                <div class="option-item">
                  <label class="option-label">
                    <input
                      type="radio"
                      name="rating"
                      value="1"
                      class="option-input"
                    />
                    <div class="star-rating">
                      <span class="star filled">★</span>
                      <span class="star">★</span>
                      <span class="star">★</span>
                      <span class="star">★</span>
                      <span class="star">★</span>
                      <span class="star-text">1 Star</span>
                    </div>
                  </label>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="bookings_right">
    <div class="container">
        <div class="header">
            <h1 class="results-count">Showing 5 of 10 Results</h1>
            <div class="sort-dropdown" onclick="toggleSortMenu()">
                <svg class="sort-icon" viewBox="0 0 24 24">
                    <path d="M3 18h6v-2H3v2zM3 6v2h18V6H3zm0 7h12v-2H3v2z"/>
                </svg>
                <span>Sort By Popular</span>
                <svg style="width: 12px; height: 12px; fill: #666;" viewBox="0 0 24 24">
                    <path d="M7 10l5 5 5-5z"/>
                </svg>
            </div>
        </div>
        
        <div class="listings">
            <!-- Listing 1 -->
             <?php foreach($cars as $c){?>
            <div class="listing-card">
                <div class="car-image-container">
                    <img src="<?= base_url() ?>/assets/images/c1.png" alt="Toyota Innova" class="car-image">
                    <button class="favorite-btn" onclick="toggleFavorite(this)">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                    </button>
                    <div class="trending-badge">
                        <img src="<?= base_url() ?>/assets/images/tren.png" alt="Trending" class="trending-icon">
                        Trending
                    </div>
                    <!-- <div class="dots-indicator">
                        <div class="dot active"></div>
                        <div class="dot"></div>
                        <div class="dot"></div>
                    </div> -->
                </div>
                <div class="listing-content">
                    <div class="listing-main">
                        <span class="hatchback-tag"><?= $c->car_type?></span>
                      <div class="car-details">
                          <h2 class="car-title"><?= $c->name?></h2>
                        <p class="car-model">(Model Feb 2025)</p>
                      </div>
                        <div class="pickup-info">
                            <img src="<?= base_url() ?>/assets/images/ics.png" alt="Pickup Location" class="pickup-icon">
                            <div class="pickup-text">
                                <strong>Self pickup from:</strong> <?= $c->place?>
                            </div>
                        </div>
                        <div class="car-specs">
                            <div class="spec-item">
                                <img src="<?= base_url() ?>/assets/images/p1.png" alt="Engine" class="spec-icon">
                                <div class="spec-details">
                                    <span class="spec-label">Fuel:</span>
                                    <span class="spec-value"><?= $c->fuel?></span>
                                </div>
                            </div>
                            <div class="spec-item">
                               <img src="<?= base_url() ?>/assets/images/p2.png" alt="Engine" class="spec-icon">
                                <div class="spec-details">
                                    <span class="spec-label">Gear:</span>
                                    <span class="spec-value"><?= $c->transmission?></span>
                                </div>
                            </div>
                            <div class="spec-item">
                                <img src="<?= base_url() ?>/assets/images/p3.png" alt="Engine" class="spec-icon">
                                <div class="spec-details">
                                    <span class="spec-label">Capacity:</span>
                                    <span class="spec-value"><?= $c->seats?> Seats</span>
                                </div>
                            </div>
                            <div class="spec-item">
                               <img src="<?= base_url() ?>/assets/images/p4.png" alt="Engine" class="spec-icon">
                                <div class="spec-details">
                                    <span class="spec-label">Travelled:</span>
                                    <span class="spec-value">800KM</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="listing-footer">
                        <div class="rating-section">
                            <div style="display: flex; align-items: center;">
                                <div>
                                    <div class="rating-badge">Exceptional</div>
                                    <div class="rating-text">2,458 reviews</div>
                                </div>
                                <div class="rating-score">4.8</div>
                            </div>
                        </div>
                        <div class="pricing-section">
                            <div class="discount-text">15% off <span class="price-original">₹ 11,500</span></div>
                            <div class="price">₹ <?= round($c->price*$total_hours ,2)?></div>
                        </div>
                        <a href="<?=  base_url()?>/details" class="view-details-btn">
                            View Details
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7.33 24l-2.83-2.829 9.339-9.175-9.339-9.167 2.83-2.829 12.17 11.996z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <?php }?>
           
            </div>
        </div>
      </div>
    </section>
