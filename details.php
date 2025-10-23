
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la Formation</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <script src="script.js" defer></script>
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-blue-600 text-white py-4">
        <div class="container mx-auto text-center">
            <h1 class="text-3xl font-bold">تفاصيل الدورة التدريبية</h1>
            <nav class="mt-2">
                <a href="index.php" class="text-white hover:underline mx-2">Accueil</a>
            </nav>
        </div>
    </header>

    <!-- Course Details -->
    <div class="container mx-auto py-8">
        <?php
        include 'config.php';
        $id = $_GET['id'];
        $result = $conn->query("SELECT * FROM courses WHERE id = $id");
        $course = $result->fetch_assoc();
        ?>
        <div class="bg-white rounded-lg shadow-lg p-6 max-w-3xl mx-auto">
            <img src="uploads/<?php echo $course['photo']; ?>" alt="<?php echo $course['title']; ?>" class="w-full h-64 object-cover rounded mb-4">
            <h2 class="text-2xl font-bold mb-2"><?php echo $course['title']; ?></h2>
            <p class="text-gray-600 mb-4">Prix: <?php echo $course['price']; ?> DZD</p>
            <p class="text-gray-700 mb-4"><?php echo $course['description']; ?></p>
            <?php if ($course['audio']) { ?>
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Présentation Vocale</label>
                    <audio controls class="w-full">
                        <source src="uploads/<?php echo $course['audio']; ?>" type="audio/mpeg">
                        Votre navigateur ne supporte pas l'audio.
                    </audio>
                </div>
            <?php } else { ?>
                <p class="text-gray-500 mb-4">Aucune présentation vocale disponible.</p>
            <?php } ?>
            <a href="purchase.php?id=<?php echo $course['id']; ?>" class="inline-block bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700">Acheter maintenant</a>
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
