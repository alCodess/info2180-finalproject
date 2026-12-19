/*
 * Author: Alwyn Brown
 * Created: December 19, 2026
 */


document.addEventListener('submit', function(event) {

    const form = event.target;

    // Only handle the New User form.
    if (form.id !== 'new-user-form') {
        return;
    }

    // Stop the page from refreshing.
    event.preventDefault();

    const firstname = form.elements['firstname'].value.trim();
    const lastname = form.elements['lastname'].value.trim();
    const email = form.elements['email'].value.trim();
    const password = form.elements['password'].value;
    const role = form.elements['role'].value;

    const messageArea = document.getElementById('new-user-message');

    // Check whether any fields are empty.
    if (
        firstname === '' ||
        lastname === '' ||
        email === '' ||
        password === '' ||
        role === ''
    ) {
        messageArea.textContent = 'Please complete all fields.';
        return;
    }

    // Check whether the email has a valid format.
    if (!form.elements['email'].checkValidity()) {
        messageArea.textContent = 'Please enter a valid email address.';
        return;
    }

    // Check whether the password meets the requirements.
    const passwordPattern = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{8,}$/;

    if (!passwordPattern.test(password)) {
        messageArea.textContent =
            'Password must be at least 8 characters and contain a capital letter, a lowercase letter and a number.';
        return;
    }

    // Clear any previous message.
    messageArea.textContent = '';

    // Collect the form information.
    const formData = new FormData(form);

    // Send the trimmed text fields to PHP.
    formData.set('firstname', firstname);
    formData.set('lastname', lastname);
    formData.set('email', email);

    // Send the information to the PHP file.
    fetch('api/users/add-user.php', {
        method: 'POST',
        body: formData
    })

    // Check the server response.
    .then(function(response) {

        if (!response.ok) {
            throw new Error('Request failed.');
        }

        return response.json();
    })

    // Handle the response from PHP.
    .then(function(data) {

        if (data.success === true) {

            // Display the success message.
            messageArea.textContent = data.message;

            // Clear the form after successfully adding the user.
            form.reset();

        } else {

            // Display the error returned by PHP.
            messageArea.textContent =
                data.message || 'Unable to add user.';
        }
    })

    // Handle network and server errors.
    .catch(function(error) {

        messageArea.textContent =
            'Something went wrong. Please try again.';

        console.error(error);
    });

});


// Load the users list from the database.
window.loadUsers = function() {

    // Get the elements from the Users screen.
    const usersTable = document.getElementById('users-table');
    const usersTableBody = document.getElementById('users-table-body');
    const usersMessage = document.getElementById('users-message');
    const noUsersMessage = document.getElementById('no-users-message');

    // Stop if the Users screen is not currently displayed.
    if (
        !usersTable ||
        !usersTableBody ||
        !usersMessage ||
        !noUsersMessage
    ) {
        return;
    }

    // Clear previous messages and table information.
    usersMessage.textContent = '';
    usersMessage.style.display = 'none';

    noUsersMessage.textContent = '';
    noUsersMessage.style.display = 'none';

    usersTableBody.textContent = '';
    usersTable.style.display = 'table';


    // Request the users from the PHP file.
    fetch('api/users/list-users.php')

    // Check the server response.
    .then(function(response) {

        if (!response.ok) {
            throw new Error('Request failed.');
        }

        return response.json();
    })

    // Display the users returned by PHP.
    .then(function(data) {

        // Hide the table if the request was unsuccessful.
        if (data.success !== true) {

            usersTable.style.display = 'none';

            // Show the message returned by the server.
            usersMessage.textContent =
                data.message || 'Unable to load users.';

            usersMessage.style.display = 'block';

            return;
        }

        // Get the list of users from the response.
        const users = Array.isArray(data.data) ? data.data : [];

        // Check whether there are any users.
        if (users.length === 0) {

            usersTable.style.display = 'none';

            noUsersMessage.textContent = 'No users yet.';
            noUsersMessage.style.display = 'block';

            return;
        }

        // Create a table row for each user.
        users.forEach(function(user) {

            const row = document.createElement('tr');

            // Display the user's full name.
            const nameCell = document.createElement('td');

            nameCell.textContent =
                (user.firstname || '') + ' ' + (user.lastname || '');

            // Display the user's email.
            const emailCell = document.createElement('td');

            emailCell.textContent = user.email || '';

            // Display the user's role.
            const roleCell = document.createElement('td');

            roleCell.textContent = user.role || '';

            // Display the date the user was created.
            const createdCell = document.createElement('td');

            const createdAt = String(user.created_at || '');

            // Remove the seconds to match the required date format.
            createdCell.textContent = createdAt.substring(0, 16);

            // Add all four cells to the table row.
            row.appendChild(nameCell);
            row.appendChild(emailCell);
            row.appendChild(roleCell);
            row.appendChild(createdCell);

            // Add the completed row to the table.
            usersTableBody.appendChild(row);
        });

    })

    // Handle problems loading the users.
    .catch(function(error) {

        usersTable.style.display = 'none';

        usersMessage.textContent =
            'Something went wrong while loading users. Please try again.';

        usersMessage.style.display = 'block';

        console.error(error);
    });

};