
<?php
include('db.php'); 

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['action']) && $_GET['action'] == 'load_users') {
    $query = "SELECT id, username, dateOfBirth FROM users";
    $result = mysqli_query($conn, $query);
    $users = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
    }
    
    echo json_encode($users); 
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['action']) && $_GET['action'] == 'load_courses') {
    $query = "SELECT id, course_name, category, description FROM courses";
    $result = mysqli_query($conn, $query);
    $courses = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $courses[] = $row;
        }
    }
    
    echo json_encode($courses); 
    exit;
}

// // Fetch user reviews
// if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['action']) && $_GET['action'] == 'load_user_reviews') {
//     $query = "SELECT ur.id, ur.user_id, ur.course_id, ur.review, ur.rating, u.username, c.course_name 
//               FROM user_reviews ur
//               JOIN users u ON ur.user_id = u.id
//               JOIN courses c ON ur.course_id = c.id";
//     $result = mysqli_query($conn, $query);
//     $reviews = [];

//     if ($result) {
//         while ($row = mysqli_fetch_assoc($result)) {
//             $reviews[] = $row;
//         }
//     }
    
//     echo json_encode($reviews); 
//     exit;
// }

// // Fetch payments
// if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['action']) && $_GET['action'] == 'load_payments') {
//     $query = "SELECT p.id, p.user_id, p.amount, p.payment_date, u.username 
//               FROM payments p
//               JOIN users u ON p.user_id = u.id";
//     $result = mysqli_query($conn, $query);
//     $payments = [];

//     if ($result) {
//         while ($row = mysqli_fetch_assoc($result)) {
//             $payments[] = $row;
//         }
//     }
    
//     echo json_encode($payments);
//     exit;
// }

// Adding new user to db
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username']) && isset($_POST['password']) && isset($_POST['dateOfBirth'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $dateOfBirth = mysqli_real_escape_string($conn, $_POST['dateOfBirth']);
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    
    if (isset($_FILES['photo'])) {
        $fileName = $_FILES['photo']['name'];
        $fileTmpName = $_FILES['photo']['tmp_name'];
        $fileDestination = 'uploads/' . $fileName;

        if (move_uploaded_file($fileTmpName, $fileDestination)) {
        } else {
            $fileDestination = ''; 
        }
    } else {
        $fileDestination = ''; 
    }

    $query = "INSERT INTO users (username, password, dateOfBirth, bio, photo) 
              VALUES ('$username', '$password', '$dateOfBirth', '$bio', '$fileDestination')";
    
    if (mysqli_query($conn, $query)) {
        echo 'New user created successfully!';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}

// Insert or update courses
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['course_name']) && isset($_POST['category']) && isset($_POST['description'])) {
    $course_name = mysqli_real_escape_string($conn, $_POST['course_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $course_id = isset($_POST['course_id']) ? $_POST['course_id'] : null;

if ($course_id) {
        $query = "UPDATE courses SET course_name = '$course_name', category = '$category', description = '$description' WHERE id = $course_id";
    } else {
        $query = "INSERT INTO courses (course_name, category, description) 
                  VALUES ('$course_name', '$category', '$description')";
    }
    
    if (mysqli_query($conn, $query)) {
        echo 'Course saved successfully!';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}

// Add user review
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['review']) && isset($_POST['rating'])) {
    $review = mysqli_real_escape_string($conn, $_POST['review']);
    $rating = $_POST['rating'];
    $user_id = $_POST['user_id'];
    $course_id = $_POST['course_id'];

    $query = "INSERT INTO user_reviews (user_id, course_id, review, rating) 
              VALUES ($user_id, $course_id, '$review', $rating)";
    
    if (mysqli_query($conn, $query)) {
        echo 'Review saved successfully!';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}

// Add payment
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['amount']) && isset($_POST['payment_date'])) {
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $user_id = $_POST['user_id'];

    $query = "INSERT INTO payments (user_id, amount, payment_date) 
              VALUES ($user_id, $amount, '$payment_date')";
    
    if (mysqli_query($conn, $query)) {
        echo 'Payment saved successfully!';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}

// Delete user review
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['action']) && $_GET['action'] == 'delete_review' && isset($_GET['id'])) {
    $review_id = $_GET['id'];

    $query = "DELETE FROM user_reviews WHERE id = $review_id";
    if (mysqli_query($conn, $query)) {
        echo 'Review deleted successfully!';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}

// Delete payment
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['action']) && $_GET['action'] == 'delete_payment' && isset($_GET['id'])) {
    $payment_id = $_GET['id'];

    $query = "DELETE FROM payments WHERE id = $payment_id";
    if (mysqli_query($conn, $query)) {
        echo 'Payment deleted successfully!';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding-top: 80px; }
        .container { max-width: 900px; }
        .table-responsive { margin-top: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h1 class="h3 mb-4">Admin Panel</h1>

    <h4>Create New User</h4>
    <form method="POST" action="admin.php" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" name="username" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>
        <div class="mb-3">
            <label for="dateOfBirth" class="form-label">Date of Birth</label>
            <input type="date" class="form-control" name="dateOfBirth" required>
        </div>
        <div class="mb-3">
            <label for="bio" class="form-label">Bio</label>
            <textarea class="form-control" name="bio" required></textarea>
        </div>
        <div class="mb-3">
            <label for="photo" class="form-label">Upload Photo</label>
            <input type="file" class="form-control" name="photo">
        </div>
        <button type="submit" class="btn btn-success">Create User</button>
    </form>

    <button id="loadUsersButton" class="btn btn-primary mt-4">Load Users</button>

    <h4 class="mt-4">Existing Users</h4>
    <div id="usersTable" class="table-responsive">
    </div>

    <h4>Create or Update Course</h4>
    <form method="POST" action="admin.php">
        <input type="hidden" name="course_id" value=""/>
        <input type="text" name="course_name" placeholder="Course Name" required>
        <input type="text" name="category" placeholder="Category" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <button type="submit" class="btn btn-success">Save Course</button>
    </form>

    <button id="loadCoursesButton" class="btn btn-primary mt-4">Load Courses</button>

    <h4 class="mt-4">Existing Courses</h4>
    <div id="coursesTable" class="table-responsive">
    </div>

    <h4 class="mt-4">Manage User Reviews</h4>
    <h5>Create New Review</h5>
    <form id="createReviewForm" method="POST">
        <input type="text" name="user_id" placeholder="User ID" required>
        <input type="text" name="course_id" placeholder="Course ID" required>
        <textarea name="review" placeholder="Review" required></textarea>
        <input type="number" name="rating" placeholder="Rating (1-5)" required>
        <button type="submit" class="btn btn-success">Create Review</button>
    </form>

    <button id="loadUserReviewsButton" class="btn btn-primary mt-4">Load User Reviews</button>

    <h4 class="mt-4">Existing User Reviews</h4>
    <div id="userReviewsTable"></div>

    <h4 class="mt-4">Manage Payments</h4>
    <h5>Create New Payment</h5>
    <form id="createPaymentForm" method="POST">
        <input type="text" name="user_id" placeholder="User ID" required>
        <input type="number" name="amount" placeholder="Amount" required>
        <input type="datetime-local" name="payment_date" placeholder="Payment Date" required>
        <button type="submit" class="btn btn-success">Create Payment</button>
    </form>

    <button id="loadPaymentsButton" class="btn btn-primary mt-4">Load Payments</button>

    <h4 class="mt-4">Existing Payments</h4>
    <div id="paymentsTable"></div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>

document.getElementById("loadUsersButton").addEventListener("click", function() {
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "admin.php?action=load_users", true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                var users = JSON.parse(xhr.responseText);
                var tableContent = "<table class='table table-bordered'><thead><tr><th>Username</th><th>Date of Birth</th><th>Actions</th></tr></thead><tbody>";
                users.forEach(function(user) {
                    tableContent += `
                        <tr>
                            <td>${user.username}</td>
                            <td>${user.dateOfBirth}</td>
                            <td>
                                <a href="update_user.php?id=${user.id}">Update</a> | 
                                <a href="delete_user.php?id=${user.id}">Delete</a>
                            </td>
                        </tr>
                    `;
                });
                tableContent += "</tbody></table>";
                document.getElementById("usersTable").innerHTML = tableContent;
            }
        };
        xhr.send();
    });

    document.getElementById("loadCoursesButton").addEventListener("click", function() {
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "admin.php?action=load_courses", true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                var courses = JSON.parse(xhr.responseText);
                var tableContent = "<table class='table table-bordered'><thead><tr><th>Course Name</th><th>Category</th><th>Description</th><th>Actions</th></tr></thead><tbody>";
                courses.forEach(function(course) {
                    tableContent += `
                        <tr>
                            <td>${course.course_name}</td>
                            <td>${course.category}</td>
                            <td>${course.description}</td>
                            <td>
                                <a href="update_course.php?id=${course.id}">Update</a> | 
                                <a href="delete_course.php?id=${course.id}">Delete</a>
                            </td>
                        </tr>
                    `;
                });
                tableContent += "</tbody></table>";
                document.getElementById("coursesTable").innerHTML = tableContent;
            }
        };
        xhr.send();
    });

    document.getElementById("loadUserReviewsButton").addEventListener("click", function() {
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "fetch_user_reviews.php", true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                document.getElementById("userReviewsTable").innerHTML = "<table class='table table-bordered'><thead><tr><th>Username</th><th>Course</th><th>Review</th><th>Rating</th><th>Actions</th></tr></thead><tbody>" + xhr.responseText + "</tbody></table>";
            }
        };
        xhr.send();
    });

    document.getElementById("loadPaymentsButton").addEventListener("click", function() {
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "fetch_payments.php", true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                document.getElementById("paymentsTable").innerHTML = "<table class='table table-bordered'><thead><tr><th>Username</th><th>Amount</th><th>Payment Date</th><th>Actions</th></tr></thead><tbody>" + xhr.responseText + "</tbody></table>";
            }
        };
        xhr.send();
    });
</script>

</body>
</html>