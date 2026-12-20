// Author: Tajae Jacobs 

document.addEventListener("DOMContentLoaded", function () {

    const notesList = document.getElementById("notes-list");
    const commentInput = document.getElementById("note-content");
    const addNoteButton = document.getElementById("add-note");
    const contactDetails = document.getElementById("contact-details");

    if (!notesList || !commentInput || !addNoteButton || !contactDetails) {
        return;
    }

    const contactId = contactDetails.dataset.contactId;

    function loadNotes() {

        fetch(`../get_notes.php?contact_id=${contactId}`)
            .then(response => response.json())
            .then(data => {

                if (data.success) {
                    notesList.innerHTML = "";

                    data.notes.forEach(note => {

                        const noteDiv = document.createElement("div");
                        const author = document.createElement("p");
                        const noteText = document.createElement("p");
                        const date = document.createElement("p");

                        author.textContent = "By: " + note.author_name;
                        noteText.textContent = note.comment;
                        date.textContent = note.created_at;

                        noteDiv.appendChild(author);
                        noteDiv.appendChild(noteText);
                        noteDiv.appendChild(date);

                        notesList.appendChild(noteDiv);
                    });

                } else {
                    console.error(data.message);
                }

            })
            .catch(error => console.error("Error loading notes:", error));
    }

    loadNotes();

    addNoteButton.addEventListener("click", function () {

        const commentValue = commentInput.value.trim();

        if (commentValue === "") {
            alert("Please enter a note.");
            return;
        }

        fetch("../add_note.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: new URLSearchParams({
                contact_id: contactId,
                comment: commentValue
            })
        })
        .then(response => response.json())
        .then(data => {

            if (data.success) {
                commentInput.value = "";
                loadNotes();
                alert("Note added successfully.");
            } else {
                alert(data.message);
            }

        })
        .catch(error => console.error("Error adding note:", error));

    });

});