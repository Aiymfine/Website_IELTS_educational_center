document.getElementById('loadUsersBtn').addEventListener('click', function() {
    fetch('fetch_user.php')
        .then(response => response.text())
        .then(data => {
            document.getElementById('usersTable').getElementsByTagName('tbody')[0].innerHTML = data;
        });
});

document.getElementById('loadCoursesBtn').addEventListener('click', function() {
    fetch('fetch_courses.php')
        .then(response => response.text())
        .then(data => {
            document.getElementById('coursesTable').getElementsByTagName('tbody')[0].innerHTML = data;
        });
});

document.getElementById('loadReviewsBtn').addEventListener('click', function() {
    fetch('fetch_user_reviews.php')
        .then(response => response.text())
        .then(data => {
            document.getElementById('reviewsTable').getElementsByTagName('tbody')[0].innerHTML = data;
        });
});

document.getElementById('loadPaymentsBtn').addEventListener('click', function() {
    fetch('fetch_payments.php')
        .then(response => response.text())
        .then(data => {
            document.getElementById('paymentsTable').getElementsByTagName('tbody')[0].innerHTML = data;
        });
});
