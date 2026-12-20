function getAppContentArea() {
    return document.getElementById('main-content');
}

window.loadUsersView = function () {
    var area = getAppContentArea();
    if (!area) {
        return;
    }

    fetch('views/users.php')
        .then(function (response) {
            return response.text();
        })
        .then(function (html) {
            area.innerHTML = html;

            var addBtn = document.getElementById('add-user-button');
            if (addBtn) {
                addBtn.addEventListener('click', function () {
                    loadNewUserView();
                });
            }

            if (typeof window.loadUsers === 'function') {
                window.loadUsers();
            }
        });
};

window.loadNewUserView = function () {
    var area = getAppContentArea();
    if (!area) {
        return;
    }

    fetch('views/new-user.php')
        .then(function (response) {
            return response.text();
        })
        .then(function (html) {
            area.innerHTML = html;
        });
};