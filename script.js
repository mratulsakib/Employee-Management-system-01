// Confirm before deleting an employee
var deleteLinks = document.querySelectorAll('.delete-link');

for (var i = 0; i < deleteLinks.length; i++) {
    deleteLinks[i].addEventListener('click', function (event) {
        var confirmDelete = confirm('Are you sure you want to delete this employee?');
        if (!confirmDelete) {
            event.preventDefault();
        }
    });
}
