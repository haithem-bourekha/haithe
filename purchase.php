```php
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acheter la Formation</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-blue-600 text-white py-4">
        <div class="container mx-auto text-center">
            <h1 class="text-3xl font-bold">Acheter la Formation</h1>
            <nav class="mt-2">
                <a href="index.php" class="text-white hover:underline mx-2">Accueil</a>
            </nav>
        </div>
    </header>

    <!-- Purchase Form -->
    <div class="container mx-auto py-8">
        <div class="bg-white rounded-lg shadow-lg p-6 max-w-md mx-auto">
            <h2 class="text-2xl font-bold mb-4">Inscription</h2>
            <p class="text-gray-600 mb-4">Statut: Non confirmé</p>
            <p class="text-gray-700 mb-4">Numéro CCP: 1234567890</p>
            <p class="text-gray-700 mb-4">Instagram: <a href="https://instagram.com/formations" class="text-blue-600 underline">formations</a></p>
            <form method="POST" action="">
                <div class="mb-4">
                    <label for="name" class="block text-gray-700">Nom</label>
                    <input type="text" name="name" id="name" class="w-full p-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-gray-700">Email</label>
                    <input type="email" name="email" id="email" class="w-full p-2 border rounded" required>
                </div>
                <input type="hidden" name="course_id" value="<?php echo $_GET['id']; ?>">
                <button type="submit" name="submit" class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700">Confirmer l'achat</button>
            </form>
            <?php
            if (isset($_POST['submit'])) {
                include 'config.php';
                $name = $_POST['name'];
                $email = $_POST['email'];
                $course_id = $_POST['course_id'];

                // Insert client
                $stmt = $conn->prepare("INSERT INTO clients (name, email) VALUES (?, ?)");
                $stmt->bind_param("ss", $name, $email);
                $stmt->execute();
                $client_id = $conn->insert_id;

                // Insert registration
                $stmt = $conn->prepare("INSERT INTO registrations (client_id, course_id) VALUES (?, ?)");
                $stmt->bind_param("ii", $client_id, $course_id);
                $stmt->execute();

                echo "<p class='text-green-600 mt-4'>Inscription envoyée. En attente de confirmation.</p>";
            }
            ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-blue-600 text-white py-4">
        <div class="container mx-auto text-center">
            <p>&copy; 2025 Formations. Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>
```