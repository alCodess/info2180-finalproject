// Author: Yolanne Allen (620180715)
function getContentArea() {
    return document.getElementById('main-content');
}

function loadDashboard() {
    var area = getContentArea();
    if (!area) {
        return;
    }

    fetch('views/dashboard.html')
        .then(function (response) {
            return response.text();
        })
        .then(function (html) {
            area.innerHTML = html;
            setupDashboard();
            loadContacts('all');
        });
}

function setupDashboard() {
    var addButton = document.getElementById('add-contact-btn');
    if (addButton) {
        addButton.addEventListener('click', function () {
            loadNewContact();
        });
    }

    var filterLinks = document.querySelectorAll('.filter-link');
    for (var i = 0; i < filterLinks.length; i++) {
        filterLinks[i].addEventListener('click', function (event) {
            event.preventDefault();

            for (var j = 0; j < filterLinks.length; j++) {
                filterLinks[j].classList.remove('active');
            }
            this.classList.add('active');

            loadContacts(this.getAttribute('data-filter'));
        });
    }
}

function loadContacts(filter) {
    fetch('api/get_contacts.php?filter=' + filter)
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            var tbody = document.getElementById('contacts-body');
            if (!tbody) {
                return;
            }

            tbody.innerHTML = '';

            if (!data.success) {
                tbody.innerHTML = '<tr><td colspan="5">' + data.message + '</td></tr>';
                return;
            }

            if (data.contacts.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5">No contacts found.</td></tr>';
                return;
            }

            for (var i = 0; i < data.contacts.length; i++) {
                tbody.appendChild(buildContactRow(data.contacts[i]));
            }
        });
}

function buildContactRow(contact) {
    var row = document.createElement('tr');

    var nameCell = document.createElement('td');
    nameCell.textContent = contact.title + '. ' + contact.firstname + ' ' + contact.lastname;
    nameCell.className = 'contact-name';

    var emailCell = document.createElement('td');
    emailCell.textContent = contact.email;

    var companyCell = document.createElement('td');
    companyCell.textContent = contact.company;

    var typeCell = document.createElement('td');
    var badge = document.createElement('span');
    badge.textContent = contact.type;
    if (contact.type === 'Sales Lead') {
        badge.className = 'badge badge-sales';
    } else {
        badge.className = 'badge badge-support';
    }
    typeCell.appendChild(badge);

    var viewCell = document.createElement('td');
    var viewLink = document.createElement('a');
    viewLink.href = '#';
    viewLink.textContent = 'View';
    viewLink.addEventListener('click', function (event) {
        event.preventDefault();
        openContact(contact.id);
    });
    viewCell.appendChild(viewLink);

    row.appendChild(nameCell);
    row.appendChild(emailCell);
    row.appendChild(companyCell);
    row.appendChild(typeCell);
    row.appendChild(viewCell);

    return row;
}

function openContact(id) {
    var area = getContentArea();
    if (!area) {
        return;
    }

    fetch('views/contact_details.php')
        .then(function (response) {
            return response.text();
        })
        .then(function (html) {
            area.innerHTML = html;
            if (typeof window.loadContactDetails === 'function') {
                window.loadContactDetails(id);
            }
            if (typeof window.loadNotes === 'function') {
                window.loadNotes(id);
            }
        });
}

function loadNewContact() {
    var area = getContentArea();
    if (!area) {
        return;
    }

    fetch('views/new_contact.html')
        .then(function (response) {
            return response.text();
        })
        .then(function (html) {
            area.innerHTML = html;
            loadUserOptions();
            setupContactForm();
        });
}

function loadUserOptions() {
    fetch('api/get_user_options.php')
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            var select = document.getElementById('assigned_to');
            if (!select) {
                return;
            }

            select.innerHTML = '';

            if (!data.success) {
                return;
            }

            for (var i = 0; i < data.users.length; i++) {
                var option = document.createElement('option');
                option.value = data.users[i].id;
                option.textContent = data.users[i].firstname + ' ' + data.users[i].lastname;
                select.appendChild(option);
            }
        });
}

function setupContactForm() {
    var form = document.getElementById('contact-form');
    if (!form) {
        return;
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        var message = document.getElementById('contact-message');
        var formData = new FormData(form);

        fetch('api/save_contact.php', {
            method: 'POST',
            body: formData
        })
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                message.textContent = data.message;
                if (data.success) {
                    message.className = 'message success';
                    form.reset();
                } else {
                    message.className = 'message error';
                }
            });
    });
}

window.loadDashboard = loadDashboard;
window.loadNewContact = loadNewContact;