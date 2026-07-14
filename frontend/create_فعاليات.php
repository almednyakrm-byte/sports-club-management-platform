**create_فعاليات.php**

<?php
// Session validation
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include_once 'header.php';
include_once 'navigation.php';

// Form data validation and processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process form data
    $name = $_POST['name'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $location = $_POST['location'];

    // Insert data into database
    $query = "INSERT INTO فعاليات (name, description, date, time, location) VALUES ('$name', '$description', '$date', '$time', '$location')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        // Redirect back to list_{mod_slug}.php
        header('Location: list_فعاليات.php');
        exit;
    } else {
        // Display error message
        echo '<div class="bg-red-500 text-white p-2 mb-4 rounded">Error: ' . mysqli_error($conn) . '</div>';
    }
}

// Include form
include_once 'create_فعاليات_form.php';
?>

<?php include_once 'footer.php'; ?>


**create_فعاليات_form.php**

<!-- Create a premium Tailwind UI form -->
<div class="bg-white p-4 rounded shadow-md">
    <h2 class="text-emerald-600 text-lg font-bold mb-4">Create New فاعليات</h2>
    <form id="create-فعاليات-form" method="POST">
        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name:</label>
            <input type="text" id="name" name="name" class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-600 focus:border-emerald-600 block w-full p-2.5" required>
        </div>
        <div class="mb-4">
            <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description:</label>
            <textarea id="description" name="description" class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-600 focus:border-emerald-600 block w-full p-2.5" required></textarea>
        </div>
        <div class="mb-4">
            <label for="date" class="block text-gray-700 text-sm font-bold mb-2">Date:</label>
            <input type="date" id="date" name="date" class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-600 focus:border-emerald-600 block w-full p-2.5" required>
        </div>
        <div class="mb-4">
            <label for="time" class="block text-gray-700 text-sm font-bold mb-2">Time:</label>
            <input type="time" id="time" name="time" class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-600 focus:border-emerald-600 block w-full p-2.5" required>
        </div>
        <div class="mb-4">
            <label for="location" class="block text-gray-700 text-sm font-bold mb-2">Location:</label>
            <input type="text" id="location" name="location" class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-600 focus:border-emerald-600 block w-full p-2.5" required>
        </div>
        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">Create</button>
    </form>
</div>

<!-- AJAX script to POST form data -->
<script>
    $(document).ready(function() {
        $('#create-فعاليات-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/فعاليات.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_فعاليات.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>


**footer.php**

<?php
// Include footer
include_once 'footer.php';
?>


**Note:** Make sure to replace `../backend/فعاليات.php` with the actual URL of your backend script that processes the form data. Also, ensure that the `create_فعاليات_form.php` file is included in the `create_فعاليات.php` file.