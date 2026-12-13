// js/contact-details.js
document.addEventListener("DOMContentLoaded", function() {
    // Get contact ID from the URL (e.g., contact_details.php?id=1)
    const urlParams = new URLSearchParams(window.location.search);
    const contactId = urlParams.get('id');

    if (!contactId) {
        alert("No contact ID provided in URL.");
        return;
    }

    // Fetch Contact Details
    function loadContactDetails() {
        fetch(`../api/contact-details/get_contact.php?id=${contactId}`)
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success') {
                    const c = result.data;
                    
                    // Populate UI
                    document.getElementById('contact-title').textContent = c.title;
                    document.getElementById('contact-fullname').textContent = c.firstname + ' ' + c.lastname;
                    document.getElementById('contact-email').textContent = c.email;
                    document.getElementById('contact-telephone').textContent = c.telephone;
                    document.getElementById('contact-company').textContent = c.company;
                    
                    // Format Dates
                    const createdDate = new Date(c.created_at);
                    const updatedDate = new Date(c.updated_at);
                    const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
                    
                    document.getElementById('created-date').textContent = createdDate.toLocaleDateString('en-US', options);
                    document.getElementById('updated-date').textContent = updatedDate.toLocaleDateString('en-US', options);
                    
                    document.getElementById('creator-name').textContent = c.creator_name || 'Unknown';
                    document.getElementById('assignee-name').textContent = c.assignee_name || 'Unassigned';

                    // Set correct button text for Switch Type
                    const switchBtn = document.getElementById('switchTypeBtn');
                    if (c.type === 'Sales Lead') {
                        switchBtn.textContent = '🔄 Switch to Support';
                    } else {
                        switchBtn.textContent = '🔄 Switch to Sales Lead';
                    }
                } else {
                    alert(result.message);
                }
            })
            .catch(error => console.error('Error fetching details:', error));
    }

    // Handle "Assign to me"
    document.getElementById('assignBtn').addEventListener('click', function() {
        updateContact('assign');
    });

    // Handle "Switch Type"
    document.getElementById('switchTypeBtn').addEventListener('click', function() {
        updateContact('switch_type');
    });

    // Helper function to send updates via AJAX
    function updateContact(action) {
        fetch('../api/contact-details/update_contact.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: contactId, action: action })
        })
        .then(response => response.json())
        .then(result => {
            if (result.status === 'success') {
                loadContactDetails(); // Reload data to show updated timestamps/names
            } else {
                alert(result.message);
            }
        })
        .catch(error => console.error('Error updating contact:', error));
    }

    // Initial load
    loadContactDetails();
});