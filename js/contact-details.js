window.contactId = null;

window.loadContactDetails = function(id) {
    if (id) {
        window.contactId = id;
    } else {
        var urlParams = new URLSearchParams(window.location.search);
        window.contactId = urlParams.get('id');
    }

    if (!window.contactId) {
        alert("No contact ID provided.");
        return;
    }

    fetch('../api/contact-details/get_contact.php?id=' + window.contactId)
        .then(function(response) {
            return response.json();
        })
        .then(function(result) {
            if (result.status === 'success') {
                var c = result.data;

                document.getElementById('contact-title').textContent = c.title;
                document.getElementById('contact-fullname').textContent = c.firstname + ' ' + c.lastname;
                document.getElementById('contact-email').textContent = c.email;
                document.getElementById('contact-telephone').textContent = c.telephone;
                document.getElementById('contact-company').textContent = c.company;

                var createdDate = new Date(c.created_at);
                var updatedDate = new Date(c.updated_at);
                var options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };

                document.getElementById('created-date').textContent = createdDate.toLocaleDateString('en-US', options);
                document.getElementById('updated-date').textContent = updatedDate.toLocaleDateString('en-US', options);

                document.getElementById('creator-name').textContent = c.creator_name || 'Unknown';
                document.getElementById('assignee-name').textContent = c.assignee_name || 'Unassigned';

                var switchBtn = document.getElementById('switchTypeBtn');
                if (c.type === 'Sales Lead') {
                    switchBtn.textContent = 'Switch to Support';
                } else {
                    switchBtn.textContent = 'Switch to Sales Lead';
                }
            } else {
                alert(result.message);
            }
        })
        .catch(function(error) {
            console.error('Error fetching details:', error);
        });
};

function updateContact(action) {
    fetch('../api/contact-details/update_contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: window.contactId, action: action })
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(result) {
        if (result.status === 'success') {
            window.loadContactDetails(window.contactId);
        } else {
            alert(result.message);
        }
    })
    .catch(function(error) {
        console.error('Error updating contact:', error);
    });
}

document.addEventListener("DOMContentLoaded", function() {
    var assignBtn = document.getElementById('assignBtn');
    var switchBtn = document.getElementById('switchTypeBtn');

    if (assignBtn) {
        assignBtn.addEventListener('click', function() {
            updateContact('assign');
        });
    }

    if (switchBtn) {
        switchBtn.addEventListener('click', function() {
            updateContact('switch_type');
        });
    }
});

<script src="../js/notes.js"></script>
