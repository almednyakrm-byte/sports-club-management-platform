<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include the database connection file
include '../backend/db.php';

// Get the module slug
$mod_slug = 'أندية';

// Set the page title
$page_title = 'Create ' . $mod_slug;

// Include the header file
include 'header.php';
?>

<main class="md:flex md:justify-center md:items-center h-screen">
    <div class="md:w-1/2 xl:w-1/3 p-6 mx-auto bg-emerald-600 rounded-lg shadow-md">
        <h2 class="text-3xl text-teal-500 font-bold mb-4">Create <?php echo $mod_slug; ?></h2>
        <form id="create-form">
            <div class="mb-4">
                <label for="name" class="block text-teal-500 text-sm font-bold mb-2">Name</label>
                <input type="text" id="name" name="name" class="block w-full p-2 bg-gray-100 border border-gray-200 rounded-lg focus:outline-none focus:ring-teal-500 focus:border-teal-500">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-teal-500 text-sm font-bold mb-2">Description</label>
                <textarea id="description" name="description" class="block w-full p-2 bg-gray-100 border border-gray-200 rounded-lg focus:outline-none focus:ring-teal-500 focus:border-teal-500"></textarea>
            </div>
            <div class="mb-4">
                <label for="established" class="block text-teal-500 text-sm font-bold mb-2">Established</label>
                <input type="date" id="established" name="established" class="block w-full p-2 bg-gray-100 border border-gray-200 rounded-lg focus:outline-none focus:ring-teal-500 focus:border-teal-500">
            </div>
            <div class="mb-4">
                <label for="location" class="block text-teal-500 text-sm font-bold mb-2">Location</label>
                <input type="text" id="location" name="location" class="block w-full p-2 bg-gray-100 border border-gray-200 rounded-lg focus:outline-none focus:ring-teal-500 focus:border-teal-500">
            </div>
            <button type="submit" class="w-full p-2 bg-teal-500 text-emerald-600 font-bold rounded-lg hover:bg-teal-700 hover:text-emerald-700">Create</button>
        </form>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/<?php echo $mod_slug; ?>.php',
                data: $(this).serialize(),
                success: function() {
                    window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                }
            });
        });
    });
</script>

<?php
// Include the footer file
include 'footer.php';
?>