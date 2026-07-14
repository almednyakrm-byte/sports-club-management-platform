**create_إحتفالات.php**

<?php
// Session validation
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-12">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">إضافة إحتفال جديد</h2>
        <form id="create-event-form">
            <div class="mb-4">
                <label for="title" class="block text-sm font-bold text-gray-700 mb-2">عنوان الإحتفال</label>
                <input type="text" id="title" name="title" class="w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" required>
            </div>
            <div class="mb-4">
                <label for="date" class="block text-sm font-bold text-gray-700 mb-2">تاريخ الإحتفال</label>
                <input type="date" id="date" name="date" class="w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" required>
            </div>
            <div class="mb-4">
                <label for="time" class="block text-sm font-bold text-gray-700 mb-2">ساعة الإحتفال</label>
                <input type="time" id="time" name="time" class="w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" required>
            </div>
            <div class="mb-4">
                <label for="location" class="block text-sm font-bold text-gray-700 mb-2">مكان الإحتفال</label>
                <input type="text" id="location" name="location" class="w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" required>
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg">إضافة</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-event-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/إحتفالات.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_إحتفالات.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>

**backend/إحتفالات.php**

<?php
// Check if form data is submitted
if (isset($_POST['title']) && isset($_POST['date']) && isset($_POST['time']) && isset($_POST['location'])) {
    // Connect to database
    $conn = mysqli_connect('localhost', 'username', 'password', 'database');
    if (!$conn) {
        die('Error: ' . mysqli_connect_error());
    }

    // Prepare SQL query
    $sql = "INSERT INTO إحتفالات (title, date, time, location) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ssss', $_POST['title'], $_POST['date'], $_POST['time'], $_POST['location']);

    // Execute query
    if (mysqli_stmt_execute($stmt)) {
        echo 'success';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }

    // Close database connection
    mysqli_close($conn);
} else {
    echo 'Error: No form data submitted';
}
?>

Note: This code assumes you have a database table named `إحتفالات` with columns `title`, `date`, `time`, and `location`. You should replace the placeholders with your actual database credentials and table structure.