// Author: Tajae Jacobs 
window.loadNotes = function (contactId) {
    var notesList = document.getElementById('notes-list');
    if (!notesList) {
        return;
    }

    if (!contactId) {
        contactId = window.contactId;
    }

    if (!contactId) {
        var urlParams = new URLSearchParams(window.location.search);
        contactId = urlParams.get('contact_id');
    }

    if (!contactId) {
        return;
    }

    fetch('api/notes/get_notes.php?contact_id=' + encodeURIComponent(contactId))
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            notesList.innerHTML = '';

            if (!data.success) {
                notesList.textContent = data.message || 'Unable to load notes.';
                return;
            }

            if (data.notes.length === 0) {
                notesList.textContent = 'No notes yet.';
                return;
            }

            for (var i = 0; i < data.notes.length; i++) {
                var note = data.notes[i];
                var noteDiv = document.createElement('div');
                noteDiv.className = 'note';

                var author = document.createElement('p');
                author.className = 'note-author';
                author.textContent = note.author_name;

                var comment = document.createElement('p');
                comment.className = 'note-comment';
                comment.textContent = note.comment;

                var date = document.createElement('p');
                date.className = 'note-date';
                date.textContent = note.created_at;

                noteDiv.appendChild(author);
                noteDiv.appendChild(comment);
                noteDiv.appendChild(date);
                notesList.appendChild(noteDiv);
            }
        })
        .catch(function (error) {
            console.error('Error fetching notes:', error);
        });
};

document.addEventListener('click', function (event) {
    if (!event.target || event.target.id !== 'add-note') {
        return;
    }

    var commentEl = document.getElementById('note-content');
    if (!commentEl) {
        return;
    }

    var comment = commentEl.value.trim();
    if (comment === '') {
        alert('Please enter a comment.');
        return;
    }

    var contactId = window.contactId;
    if (!contactId) {
        alert('No contact selected.');
        return;
    }

    var body = new URLSearchParams();
    body.append('contact_id', contactId);
    body.append('comment', comment);

    fetch('api/notes/add_note.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: body
    })
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            if (data.success) {
                commentEl.value = '';
                window.loadNotes(contactId);
                if (typeof window.loadContactDetails === 'function') {
                    window.loadContactDetails(contactId);
                }
            } else {
                alert(data.message);
            }
        })
        .catch(function (error) {
            console.error('Error adding note:', error);
        });
});
