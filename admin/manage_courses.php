<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit();
}
include '../config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Formations</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
</head>
<body class="bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-blue-800 text-white h-screen p-4">
            <h2 class="text-2xl font-bold mb-4">Admin</h2>
            <nav>
                <a href="manage_courses.php" class="block py-2 px-4 hover:bg-blue-700 rounded">Gérer les formations</a>
                <a href="manage_clients.php" class="block py-2 px-4 hover:bg-blue-700 rounded">Gérer les clients</a>
                <a href="logout.php" class="block py-2 px-4 hover:bg-blue-700 rounded">Déconnexion</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <h1 class="text-3xl font-bold mb-6">Gérer les Formations</h1>

            <!-- Add Course Form -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
                <h2 class="text-2xl font-bold mb-4">Ajouter une Formation</h2>
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label for="title" class="block text-gray-700">Titre</label>
                        <input type="text" name="title" id="title" class="w-full p-2 border rounded" required>
                    </div>
                    <div class="mb-4">
                        <label for="price" class="block text-gray-700">Prix (DZD)</label>
                        <input type="number" name="price" id="price" class="w-full p-2 border rounded" required>
                    </div>
                    <div class="mb-4">
                        <label for="description" class="block text-gray-700">Description</label>
                        <textarea name="description" id="description" class="w-full p-2 border rounded" required></textarea>
                    </div>
                    <div class="mb-4">
                        <label for="photo" class="block text-gray-700">Photo</label>
                        <input type="file" name="photo" id="photo" class="w-full p-2 border rounded" accept="image/*">
                    </div>
                    <div class="mb-4">
                        <label for="audio" class="block text-gray-700">Audio</label>
                        <input type="file" name="audio" id="audio" class="w-full p-2 border rounded" accept="audio/*">
                    </div>
                    <div class="mb-4">
                        <label for="telegram_link" class="block text-gray-700">Lien Telegram</label>
                        <input type="url" name="telegram_link" id="telegram_link" class="w-full p-2 border rounded">
                    </div>
                    <button type="submit" name="add_course" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">Ajouter</button>
                </form>
                <?php
                if (isset($_POST['add_course'])) {
                    $title = $_POST['title'];
                    $price = $_POST['price'];
                    $description = $_POST['description'];
                    $telegram_link = $_POST['telegram_link'];

                    $photo = $_FILES['photo']['name'] ? $_FILES['photo']['name'] : null;
                    $audio = $_FILES['audio']['name'] ? $_FILES['audio']['name'] : null;

                    if ($photo) {
                        move_uploaded_file($_FILES['photo']['tmp_name'], '../uploads/' . $photo);
                    }
                    if ($audio) {
                        move_uploaded_file($_FILES['audio']['tmp_name'], '../uploads/' . $audio);
                    }

                    $stmt = $conn->prepare("INSERT INTO courses (title, price, description, photo, audio, telegram_link) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("sdssss", $title, $price, $description, $photo, $audio, $telegram_link);
                    $stmt->execute();
                    echo "<p class='text-green-600 mt-4'>Formation ajoutée avec succès.</p>";
                }
                ?>
            </div>

            <!-- Course List -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold mb-4">Liste des Formations</h2>
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="p-2">Titre</th>
                            <th class="p-2">Prix</th>
                            <th class="p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM courses");
                        while ($row = $result->fetch_assoc()) {
                        ?>
                            <tr>
                                <td class="p-2"><?php echo $row['title']; ?></td>
                                <td class="p-2"><?php echo $row['price']; ?> DZD</td>
                                <td class="p-2">
                                    <a href="manage_courses.php?edit=<?php echo $row['id']; ?>" class="text-blue-600 hover:underline">Modifier</a>
                                    <a href="manage_courses.php?delete=<?php echo $row['id']; ?>" class="text-red-600 hover:underline ml-2" onclick="return confirm('Voulez-vous vraiment supprimer cette formation ?');">Supprimer</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <!-- Edit Course Form -->
            <?php
            if (isset($_GET['edit'])) {
                $id = $_GET['edit'];
                $result = $conn->query("SELECT * FROM courses WHERE id = $id");
                $course = $result->fetch_assoc();
            ?>
                <div class="bg-white rounded-lg shadow-lg p-6 mt-8">
                    <h2 class="text-2xl font-bold mb-4">Modifier la Formation</h2>
                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $course['id']; ?>">
                        <div class="mb-4">
                            <label for="title" class="block text-gray-700">Titre</label>
                            <input type="text" name="title" id="title" class="w-full p-2 border rounded" value="<?php echo $course['title']; ?>" required>
                        </div>
                        <div class="mb-4">
                            <label for="price" class="block text-gray-700">Prix (DZD)</label>
                            <input type="number" name="price" id="price" class="w-full p-2 border rounded" value="<?php echo $course['price']; ?>" required>
                        </div>
                        <div class="mb-4">
                            <label for="description" class="block text-gray-700">Description</label>
                            <textarea name="description" id="description" class="w-full p-2 border rounded" required><?php echo $course['description']; ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label for="photo" class="block text-gray-700">Photo</label>
                            <input type="file" name="photo" id="photo" class="w-full p-2 border rounded" accept="image/*">
                            <p>Actuel: <?php echo $course['photo']; ?></p>
                        </div>
                        <div class="mb-4">
                            <label for="audio" class="block text-gray-700">Audio</label>
                            <input type="file" name="audio" id="audio" class="w-full p-2 border rounded" accept="audio/*">
                            <p>Actuel: <?php echo $course['audio']; ?></p>
                        </div>
                        <div class="mb-4">
                            <label for="telegram_link" class="block text-gray-700">Lien Telegram</label>
                            <input type="url" name="telegram_link" id="telegram_link" class="w-full p-2 border rounded" value="<?php echo $course['telegram_link']; ?>">
                        </div>
                        <button type="submit" name="update_course" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">Mettre à jour</button>
                    </form>
                </div>
            <?php
                if (isset($_POST['update_course'])) {
                    $id = $_POST['id'];
                    $title = $_POST['title'];
                    $price = $_POST['price'];
                    $description = $_POST['description'];
                    $telegram_link = $_POST['telegram_link'];

                    $photo = $_FILES['photo']['name'] ? $_FILES['photo']['name'] : $course['photo'];
                    $audio = $_FILES['audio']['name'] ? $_FILES['audio']['name'] : $course['audio'];

                    if ($_FILES['photo']['name']) {
                        move_uploaded_file($_FILES['photo']['tmp_name'], '../uploads/' . $photo);
                    }
                    if ($_FILES['audio']['name']) {
                        move_uploaded_file($_FILES['audio']['tmp_name'], '../uploads/' . $audio);
                    }

                    $stmt = $conn->prepare("UPDATE courses SET title = ?, price = ?, description = ?, photo = ?, audio = ?, telegram_link = ? WHERE id = ?");
                    $stmt->bind_param("sdssssi", $title, $price, $description, $photo, $audio, $telegram_link, $id);
                    $stmt->execute();
                    echo "<p class='text-green-600 mt-4'>Formation mise à jour avec succès.</p>";
                }
            }
            ?>

            <?php
            if (isset($_GET['delete'])) {
                $id = $_GET['delete'];
                $conn->query("DELETE FROM courses WHERE id = $id");
                echo "<p class='text-green-600 mt-4'>Formation supprimée avec succès.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>
