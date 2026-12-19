/*
 * Author: Alwyn Brown
 * Created: December 18, 2026
 */

const loginForm = document.getElementById('login-form');
const loginMessage = document.getElementById('login-message');

// Check whether the login form exists on the page.
if (loginForm) {

    loginForm.addEventListener('submit', function(event) {
        event.preventDefault();

        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const email = emailInput.value.trim();
        const password = passwordInput.value;

        if (email === '' || password === '') {

            loginMessage.textContent =
                'Please enter your email and password.';

            return;
        }

        loginMessage.textContent = '';

        // Collect the form information to send to PHP.
        const formData = new FormData();

        // Add the email and password to the form data.
        formData.append('email', email);
        formData.append('password', password);


        // Send the login information to the PHP file.
        fetch('api/auth/check-login.php', {
            method: 'POST',
            body: formData
        })

        // Check whether the server returned a successful response.
        .then(function(response) {

            // Stop if the server returned an HTTP error.
            if (!response.ok) {
                throw new Error('Request failed.');
            }

            return response.json();
        })

        // Handle the response received from PHP.
        .then(function(data) {

            // Check whether the login was successful.
            if (data.success === true) {

                // Send the user to the main dashboard.
                window.location.href = 'index.php';

            } else {

                // Display the error message returned by PHP.
                loginMessage.textContent =
                    data.message || 'Unable to log in. Please try again.';
            }
        })

        // Handle problems such as network or server errors.
        .catch(function(error) {

            // Display a friendly error message.
            loginMessage.textContent =
                'Something went wrong. Please try again.';

            // Display the actual error in the browser console.
            console.error(error);
        });
    });
}


// Create a logout function that the side menu can use.
window.logoutUser = function() {

    // Send a request to the PHP logout file.
    fetch('api/auth/do-logout.php', {
        method: 'POST'
    })

    // Check whether the server returned a successful response.
    .then(function(response) {

        // Stop if the server returned an HTTP error.
        if (!response.ok) {
            throw new Error('Logout request failed.');
        }

        // Convert the response into JavaScript data.
        return response.json();
    })

    // Handle the logout response.
    .then(function(data) {

        // Check whether logout was successful.
        if (data.success === true) {

            // Redirect the user to the login page.
            window.location.href = 'login.php';

        } else {

            // Display an error if logout was unsuccessful.
            alert(data.message || 'Unable to log out. Please try again.');
        }
    })

    // Handle problems with the logout request.
    .catch(function(error) {

        alert('Something went wrong while logging out. Please try again.');

        // Display the actual error in the browser console.
        console.error(error);
    });
};