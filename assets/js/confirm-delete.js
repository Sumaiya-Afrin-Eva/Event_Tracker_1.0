/* assets/js/confirm-delete.js
   Even Tracker - shows a confirm() dialog before any delete form submits.
   US-16: As a user, I want a confirmation prompt before deleting an event
          so I avoid accidental deletion.

   Works with any <form data-confirm="..."> anywhere on the page
   (used by events/list.php and events/view.php delete buttons).
*/

document.addEventListener('DOMContentLoaded', function () {
    var confirmForms = document.querySelectorAll('form[data-confirm]');

    confirmForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var message = form.getAttribute('data-confirm') || 'Are you sure?';

            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
});