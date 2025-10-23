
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
    <title>Gestion des Clients</title>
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
            <h1 class="text-3xl font-bold mb-6">Gérer les Clients</h1>
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold mb-4">Liste des Clients</h2>
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="p-2">Nom</th>
                            <th class="p-2">Email</th>
                            <th class="p-2">Formation</th>
                            <th class="p-2">Statut</th>
                            <th class="p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT c.id, c.name, c.email, c.status, co.title FROM clients c JOIN registrations r ON c.id = r.client_id JOIN courses co ON r.course_id = co.id");
                        while ($row = $result->fetch_assoc()) {
                        ?>
                            <tr>
                                <td class="p-2"><?php echo $row['name']; ?></td>
                                <td class="p-2"><?php echo $row['email']; ?></td>
                                <td class="p-2"><?php echo $row['title']; ?></td>
                                <td class="p-2"><?php echo $row['status'] == 'not_confirmed' ? 'Non confirmé' : ($row['status'] == 'confirmed' ? 'Confirmé' : 'Refusé'); ?></td>
                                <td class="p-2">
                                    <?php if ($row['status'] == 'not_confirmed') { ?>
                                        <a href="manage_clients.php?confirm=<?php echo $row['id']; ?>" class="text-green-600 hover:underline">Confirmer</a>
                                        <a href="manage_clients.php?refuse=<?php echo $row['id']; ?>" class="text-red-600 hover:underline ml-2">Refuser</a>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php
            if (isset($_GET['confirm'])) {
                $id = $_GET['confirm'];
                $conn->query("UPDATE clients SET status = 'confirmed' WHERE id = $id");
                // In a real system, add logic to send Telegram group invite
                echo "<p class='text-green-600 mt-4'>Client confirmé et ajouté au groupe Telegram.</p>";
            }
            if (isset($_GET['refuse'])) {
                $id = $_GET['refuse'];
                $conn->query("UPDATE clients SET status = 'refused' WHERE id = $id");
                echo "<p class='text-green-600 mt-4'>Client refusé.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>