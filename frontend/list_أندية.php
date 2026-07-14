**list_أندية.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أندية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
        }
        .bg-emerald-600 {
            background-color: #0d6efd;
        }
        .text-teal-500 {
            color: #0fc2c9;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-emerald-600 py-4">
        <div class="container mx-auto px-4">
            <nav class="flex justify-between items-center">
                <a href="index.php" class="text-white text-lg font-bold">الرئيسية</a>
                <div class="flex items-center">
                    <img src="avatar.jpg" alt="avatar" class="w-8 h-8 rounded-full mr-2">
                    <span class="text-white text-lg font-bold"><?= $_SESSION['username'] ?></span>
                    <a href="logout.php" class="text-white text-lg font-bold ml-4">تسجيل خروج</a>
                </div>
            </nav>
        </div>
    </header>
    <main class="container mx-auto px-4 py-8">
        <h1 class="text-3xl text-gray-800 font-bold mb-4">أندية</h1>
        <div class="flex justify-between items-center mb-4">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_أندية.php'">إضافة جديد</button>
            <input type="search" id="search" class="w-full py-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="بحث...">
        </div>
        <table class="w-full border-collapse border border-gray-400">
            <thead>
                <tr>
                    <th class="border border-gray-400 px-4 py-2 text-sm text-gray-700">اسم النادي</th>
                    <th class="border border-gray-400 px-4 py-2 text-sm text-gray-700">حذف</th>
                </tr>
            </thead>
            <tbody id="records">
                <?php
                // Fetch records from backend
                $url = '../backend/أندية.php';
                $response = file_get_contents($url);
                $records = json_decode($response, true);
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td class="border border-gray-400 px-4 py-2 text-sm text-gray-700"><?= $record['name'] ?></td>
                        <td class="border border-gray-400 px-4 py-2 text-sm text-gray-700">
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(<?= $record['id'] ?>)">حذف</button>
                            <a href="edit_أندية.php?id=<?= $record['id'] ?>" class="text-blue-500 hover:text-blue-700 font-bold py-2 px-4 rounded">تعديل</a>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>
    <script>
        // Search bar filtering
        const searchInput = document.getElementById('search');
        const records = document.getElementById('records');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const recordsHtml = Array.from(records.children).filter((record) => {
                const recordText = record.textContent.toLowerCase();
                return recordText.includes(searchValue);
            }).map((record) => record.outerHTML);
            records.innerHTML = recordsHtml.join('');
        });

        // Delete record
        function deleteRecord(id) {
            fetch(`../backend/أندية.php?delete&id=${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    alert('تم حذف النادي بنجاح');
                    window.location.reload();
                } else {
                    alert('حدث خطأ');
                }
            })
            .catch((error) => console.error(error));
        }
    </script>
</body>
</html>

**backend/أندية.php**

<?php
// Fetch records from database
$records = array();
// Replace with your database connection and query
$records = array(
    array('id' => 1, 'name' => 'نادي القوة'),
    array('id' => 2, 'name' => 'نادي الشباب'),
    array('id' => 3, 'name' => 'نادي الرياضة'),
);
header('Content-Type: application/json');
echo json_encode($records);