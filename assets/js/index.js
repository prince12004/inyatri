const tabs = document.querySelectorAll('#tabs .tab');

tabs.forEach(tab => {
    tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
    });
});

const selfdriveCar = document.querySelectorAll('#selfdriveCar .driveCar');

selfdriveCar.forEach(tab => {
    tab.addEventListener('click', () => {
        selfdriveCar.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
    });
});

$("#carousel").owlCarousel({
    autoplay: true,
    autoplayTimeout: 3000,
    autoplayHoverPause: false,
    loop: true,
    margin: 10,
    nav: true,
    dots: false,
    responsive: {
        0: {
            items: 1.2,
        },
        600: {
            items: 1.2,
        },
        1000: {
            items: 4.9,
        },
    },
});

$("#carousel-A").owlCarousel({
    autoplay: false,
    autoplayTimeout: 3000,
    autoplayHoverPause: false,
    loop: true,
    margin: 10,
    nav: true,
    dots: false,
    navText: [
        '<span class="custom-prev"><i class="fa-solid fa-arrow-left"></i></span>',
        '<span class="custom-next"><i class="fa-solid fa-arrow-right"></i></span>'
    ],
    responsive: {
        0: {
            items: 1.2,
        },
        600: {
            items: 1.2,
        },
        1000: {
            items: 3,
        },
    },
});

$("#carousel-B").owlCarousel({
    autoplay: false,
    autoplayTimeout: 3000,
    autoplayHoverPause: false,
    loop: true,
    margin: 10,
    nav: false,
    dots: true,
    responsive: {
        0: {
            items: 1.2,
        },
        600: {
            items: 1.2,
        },
        1000: {
            items: 3,
        },
    },
});

$("#carousel-C").owlCarousel({
    autoplay: true,
    autoplayTimeout: 3000,
    autoplayHoverPause: false,
    loop: true,
    margin: 10,
    nav: true,
    dots: false,
    responsive: {
        0: {
            items: 1.2,
        },
        600: {
            items: 1.2,
        },
        1000: {
            items: 4,
        },
    },
});

$("#carousel-D").owlCarousel({
    autoplay: true,
    autoplayTimeout: 3000,
    autoplayHoverPause: false,
    loop: true,
    margin: 10,
    nav: false,
    dots: true,
    responsive: {
        0: {
            items: 1.2,
        },
        600: {
            items: 1.2,
        },
        1000: {
            items: 6,
        },
    },
});

window.addEventListener('scroll', function () {
    const header = document.querySelector('.header-main');
    const logo = document.getElementById('logo-img');
    const cart = document.getElementById('cart-img');

    if (window.scrollY > 50) {
        header.classList.add('scrolled'); // ✅ Adds background color
        logo.src = 'assets/images/logo.png';
        cart.src = 'assets/images/cart.png';
    } else {
        header.classList.remove('scrolled'); // ✅ Removes background color
        logo.src = 'assets/images/logowhite.png';
        cart.src = 'assets/images/cartWhite.png';
    }
});

const links = document.querySelectorAll('.nav-link a');

links.forEach(link => {
    link.addEventListener('click', function () {
        links.forEach(l => l.classList.remove('active'));
        this.classList.add('active');
    });
});

function toggleSection(sectionId) {
    const options = document.getElementById(sectionId + 'Options');
    const toggle = document.getElementById(sectionId + 'Toggle');

    if (options.classList.contains('collapsed')) {
        options.classList.remove('collapsed');
        toggle.textContent = '⌃';
    } else {
        options.classList.add('collapsed');
        toggle.textContent = '⌄';
    }
}

// Toggle brand visibility
function toggleBrands() {
    const hiddenBrands = document.getElementById('hiddenBrands');
    const showMoreBtn = document.getElementById('showMoreBtn');

    if (hiddenBrands.classList.contains('show')) {
        hiddenBrands.classList.remove('show');
        showMoreBtn.textContent = 'Show More';
    } else {
        hiddenBrands.classList.add('show');
        showMoreBtn.textContent = 'Show Less';
    }
}

// Price slider functionality
const priceSlider = document.getElementById('priceSlider');
const priceDisplay = document.getElementById('priceDisplay');
const priceInfo = document.getElementById('priceInfo');

priceSlider.addEventListener('input', function () {
    const value = parseInt(this.value);
    priceDisplay.textContent = `₹ ${value.toLocaleString()}`;
    priceInfo.textContent = `Range: ₹ ${value.toLocaleString()} - ₹ 10,000`;

    // Update slider appearance
    const percentage = ((value - 1000) / (10000 - 1000)) * 100;
    this.style.background = `linear-gradient(to right, #f97316 0%, #f97316 ${percentage}%, #e5e7eb ${percentage}%, #e5e7eb 100%)`;
});

// Reset all filters
function resetFilters() {
    document.getElementById('searchInput').value = '';

    const radios = document.querySelectorAll('input[type="radio"]');
    radios.forEach(radio => radio.checked = false);

    const checkboxes = document.querySelectorAll('input[type="checkbox"]');
    checkboxes.forEach(checkbox => checkbox.checked = false);

    priceSlider.value = 5000;
    priceDisplay.textContent = '₹ 5,000';
    priceInfo.textContent = 'Range: ₹ 1,000 - ₹ 10,000';
    priceSlider.style.background = 'linear-gradient(to right, #f97316 0%, #f97316 40%, #e5e7eb 40%, #e5e7eb 100%)';

    const hiddenBrands = document.getElementById('hiddenBrands');
    const showMoreBtn = document.getElementById('showMoreBtn');
    hiddenBrands.classList.remove('show');
    showMoreBtn.textContent = 'Show More';
}

document.addEventListener('DOMContentLoaded', function () {
    const initialValue = 5000;
    const percentage = ((initialValue - 1000) / (10000 - 1000)) * 100;
    priceSlider.style.background = `linear-gradient(to right, #f97316 0%, #f97316 ${percentage}%, #e5e7eb ${percentage}%, #e5e7eb 100%)`;
});

document.getElementById('searchInput').addEventListener('input', function () {
    const searchTerm = this.value.toLowerCase();
    console.log('Searching for:', searchTerm);
});

document.addEventListener('change', function (e) {
    if (e.target.type === 'radio' || e.target.type === 'checkbox') {
        console.log('Filter changed:', e.target.name, e.target.value, e.target.checked);

    }
});
