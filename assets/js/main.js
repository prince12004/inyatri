const base_url = 'http://localhost/inyatri/'; // Adjust the base URL as needed
function subscribe() {
    const email = document.getElementById('email_sub').value;
    if (email) {
        $.ajax({
            url: base_url+'Welcome/subscribe', // Replace with your subscription endpoint
            type: 'POST',
            data: { email: email },
            success: function(response) {
                alert('Subscription successful!');
                window.location.reload(); // Reload the page to reflect changes
            },
            error: function(error) {
                alert('Subscription failed. Please try again.');
            }
        });
    } else {
        alert('Please enter a valid email address.');
    }
}

function signup() {
    const form = document.getElementById('signupForm');
    if (form) {
        const formData = new FormData(form);
        $.ajax({
            url: base_url + 'Login/sign', // Adjust endpoint as needed
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                alert('Signup successful!');
                window.location.reload();
            },
            error: function(error) {
                alert('Signup failed. Please try again.');
            }
        });
    } else {
        alert('Signup form not found.');
    }
}


function searchCars() {
    let location = document.getElementById('location').value;
    let pdate = document.getElementById('pdate').value;
    let rdate = document.getElementById('rdate').value;
    let ptime = document.getElementById('ptime').value;
    let dtime = document.getElementById('dtime').value;
    console.log(location, pdate, rdate, ptime, dtime);

    if (!location || !pdate || !rdate || !ptime || !dtime) {
        alert('Please fill in all fields.');
        return;
    }
    $.ajax({
        url: base_url + 'Welcome/searchCars', // Adjust endpoint as needed
        type: 'POST',
        data: {
            location: location,
            pdate: pdate,
            rdate: rdate,
            ptime: ptime,
            dtime: dtime
        },
        success: function(response) {
            // Handle the response, e.g., display search results
            alert('Search successful!');
            window.location.href = base_url + 'cars'; // Redirect to search results page
        },
        error: function(error) {
            alert('Search failed. Please try again.');
        }
    });

}