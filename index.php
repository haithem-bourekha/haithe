<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formations</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-transparent text-black py-4 sticky top-0 z-20 backdrop-blur-md">
        <div class="container mx-auto flex items-center justify-between px-4">
            <div class="flex items-center">
                <img src="Uploads/logo.jpg" alt="Logo" class="h-12 w-12 mr-3">
                <h1 class="text-2xl font-bold">CENTRE LEYLUX</h1>
            </div>
            <nav class="space-x-4">
                <a href="#welcome" class="hover:text-gray-800">الصفحة الرئيسية</a>
                <a href="#courses" class="hover:text-gray-800">الدورات التدريبية</a>
                <a href="#diplomas" class="hover:text-gray-800">الشهادات</a>
                <a href="#contact" class="hover:text-gray-800">اتصل بنا</a>
            </nav>
        </div>
    </header>

    <!-- Section 1: Welcome with Background Video -->
    <section id="welcome" class="py-16 relative bg-gray-900">
        <div class="absolute inset-0 overflow-hidden">
            <video autoplay muted loop class="w-full h-full object-cover video-bg">
                <source src="Uploads/section1.mp4" type="video/mp4">
                Votre navigateur ne supporte pas la vidéo.
            </video>
            <div class="absolute inset-0 bg-black opacity-50"></div>
        </div>
        <div class="container mx-auto px-4 flex flex-col md:flex-row items-center relative z-10">
            <div class="md:w-1/2 mb-8 md:mb-0 text-white">
                <h2 class="text-4xl font-bold mb-4">مرحبًا بكم في دوراتنا التدريبية</h2>
                <p class="text-lg mb-6">اكتشفوا دوراتنا الاحترافية المصممة لتعزيز مساركم المهني. انضموا إلينا لاكتساب مهارات متقدمة والحصول على شهادات معترف بها.</p>
                <a href="#courses" class="inline-block bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">عرض الدورات التدريبية</a>
            </div>
            <div class="md:w-1/2"></div>
        </div>
    </section>

    <!-- Section 2: Course Cards (Horizontal Row) -->
    <section id="courses" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">دوراتنا التدريبية</h2>
            <div class="relative">
                <div class="flex flex-row gap-6 overflow-x-auto pb-6 snap-x snap-mandatory" id="courseContainer">
                    <?php
                    include 'config.php';
                    $result = $conn->query("SELECT * FROM courses");
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $title = htmlspecialchars($row['title']);
                            $price = htmlspecialchars($row['price']);
                            $id = (int)$row['id'];
                            $photo = !empty($row['photo']) ? 'Uploads/' . htmlspecialchars($row['photo']) : 'Uploads/course1.jpg';
                    ?>
                        <div class="card flex-shrink-0 snap-center" role="article" aria-label="Carte : <?php echo $title; ?>">
                            <div class="hero" style="background-image: url('<?php echo $photo; ?>');"></div>
                            <div class="info" id="cardInfo-<?php echo $id; ?>">
                                <div class="badge" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M16 11c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3z"></path>
                                        <path d="M6 20c0-2.21 1.79-4 4-4h4c2.21 0 4 1.79 4 4"></path>
                                    </svg>
                                    <span style="font-weight:600">1M+</span>
                                </div>
                                <div class="title-wrap">
                                    <div class="subtitle" style="font-weight:500">Cours populaire</div>
                                    <div class="title"><?php echo $title; ?></div>
                                    <p class="text-blue-600 font-semibold"><?php echo number_format((float)$price, 0, ',', ' '); ?> DZD</p>
                                </div>
                                <button class="cta" id="openCard-<?php echo $id; ?>" aria-label="Voir la formation">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M5 12h14"></path>
                                        <path d="M12 5l7 7-7 7"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    <?php
                        }
                    } else {
                        echo '<p class="text-center text-gray-500 w-full">Aucune formation disponible pour le moment.</p>';
                    }
                    ?>
                </div>
                <!-- Pagination Controls -->
                <div class="pagination flex justify-center items-center gap-2 mt-4" id="pagination">
                    <button class="pagination-arrow" data-direction="left" aria-label="Previous">&lt;</button>
                    <?php
                    if ($result && $result->num_rows > 0) {
                        for ($i = 0; $i < $result->num_rows; $i++) {
                            $activeClass = $i === 0 ? 'active' : '';
                            echo "<span class='pagination-dot $activeClass' data-index='$i'></span>";
                        }
                    }
                    ?>
                    <button class="pagination-arrow" data-direction="right" aria-label="Next">&gt;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: Diplomas -->
<section id="diplomas" class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 flex flex-col md:flex-row items-center">
        <div class="md:w-1/3 mb-8 md:mb-0 text-gray-800">
            <h2 class="text-3xl font-bold mb-4">AI for Business Leaders</h2>
            <p class="mb-4">Développez l’habitude d’utiliser l’IA pour vous et votre équipe pour développer des compétences pratiques qui vous permettront d’accomplir efficacement votre rôle de leader.</p>
            <a href="#" class="inline-block bg-purple-600 text-white px-6 py-3 rounded hover:bg-purple-700">Commencez à apprendre →</a>
        </div>
        <div class="md:w-2/3 relative flex justify-center items-center">
            <div class="diploma-stack flex flex-row gap-4 perspective-1000">
                <div class="diploma-card transform-style-preserve-3d transition-transform duration-300 hover:z-10">
                    <div class="w-72 h-96 bg-gradient-to-r from-purple-600 to-indigo-500 rounded-xl flex items-center justify-center text-white text-2xl font-bold" style="background-image: url('Uploads/diploma1.jpg'); background-size: cover; background-position: center;">
                        <img src="Uploads/diploma1.jpg" alt="Diplôme 1" class="w-full h-full object-cover rounded-xl">
                    </div>
                    <div class="absolute bottom-4 right-4 bg-white rounded-full w-8 h-8 flex items-center justify-center text-gray-600">+</div>
                </div>
                <div class="diploma-card transform-style-preserve-3d transition-transform duration-300 hover:z-10" style="transform: translateZ(-20px) rotateY(5deg)">
                    <div class="w-72 h-96 bg-gradient-to-r from-gray-300 to-gray-100 rounded-xl flex items-center justify-center text-white text-2xl font-bold" style="background-image: url('Uploads/diploma2.jpg'); background-size: cover; background-position: center;">
                        <img src="Uploads/diploma2.jpg" alt="Diplôme 2" class="w-full h-full object-cover rounded-xl">
                    </div>
                    <div class="absolute bottom-4 right-4 bg-white rounded-full w-8 h-8 flex items-center justify-center text-gray-600">+</div>
                </div>
                <div class="diploma-card transform-style-preserve-3d transition-transform duration-300 hover:z-10" style="transform: translateZ(-40px) rotateY(10deg)">
                    <div class="w-72 h-96 bg-gradient-to-r from-yellow-400 to-yellow-200 rounded-xl flex items-center justify-center text-white text-2xl font-bold" style="background-image: url('Uploads/diploma3.jpg'); background-size: cover; background-position: center;">
                        <img src="Uploads/diploma3.jpg" alt="Diplôme 3" class="w-full h-full object-cover rounded-xl">
                    </div>
                    <div class="absolute bottom-4 right-4 bg-white rounded-full w-8 h-8 flex items-center justify-center text-gray-600">+</div>
                </div>
                <div class="diploma-card transform-style-preserve-3d transition-transform duration-300 hover:z-10" style="transform: translateZ(-60px) rotateY(15deg)">
                    <div class="w-72 h-96 bg-gradient-to-r from-purple-500 to-blue-500 rounded-xl flex items-center justify-center text-white text-2xl font-bold" style="background-image: url('Uploads/diploma4.jpg'); background-size: cover; background-position: center;">
                        <img src="Uploads/diploma4.jpg" alt="Diplôme 4" class="w-full h-full object-cover rounded-xl">
                    </div>
                    <div class="absolute bottom-4 right-4 bg-white rounded-full w-8 h-8 flex items-center justify-center text-gray-600">+</div>
                </div>
                <div class="diploma-card transform-style-preserve-3d transition-transform duration-300 hover:z-10" style="transform: translateZ(-80px) rotateY(20deg)">
                    <div class="w-72 h-96 bg-gradient-to-r from-indigo-500 to-teal-500 rounded-xl flex items-center justify-center text-white text-2xl font-bold" style="background-image: url('Uploads/diploma5.jpg'); background-size: cover; background-position: center;">
                        <img src="Uploads/diploma5.jpg" alt="Diplôme 5" class="w-full h-full object-cover rounded-xl">
                    </div>
                    <div class="absolute bottom-4 right-4 bg-white rounded-full w-8 h-8 flex items-center justify-center text-gray-600">+</div>
                </div>
                <div class="diploma-card transform-style-preserve-3d transition-transform duration-300 hover:z-10" style="transform: translateZ(-100px) rotateY(25deg)">
                    <div class="w-72 h-96 bg-gradient-to-r from-teal-500 to-green-500 rounded-xl flex items-center justify-center text-white text-2xl font-bold" style="background-image: url('Uploads/diploma6.jpg'); background-size: cover; background-position: center;">
                        <img src="Uploads/diploma6.jpg" alt="Diplôme 6" class="w-full h-full object-cover rounded-xl">
                    </div>
                    <div class="absolute bottom-4 right-4 bg-white rounded-full w-8 h-8 flex items-center justify-center text-gray-600">+</div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Footer -->
    <footer id="contact" class="bg-blue-700 text-white py-8">
        <div class="container mx-auto px-4 text-center">
            <h3 class="text-xl font-bold mb-4">Contactez-Nous</h3>
            <p class="mb-2">Email: <a href="mailto:contact@formations.com" class="underline hover:text-gray-200">contact@formations.com</a></p>
            <p class="mb-2">Instagram: <a href="https://instagram.com/formations" class="underline hover:text-gray-200">@formations</a></p>
            <p class="mt-4">&copy; 2025 Formations d'Excellence. Tous droits réservés.</p>
        </div>
    </footer>

    <script>
        document.querySelectorAll('[id^="openCard-"]').forEach(button => {
            button.addEventListener('click', function (e) {
                e.stopPropagation();
                const id = this.id.split('-')[1];
                window.location.href = `details.php?id=${id}`;
            });
        });

        document.querySelectorAll('[id^="cardInfo-"]').forEach(card => {
            card.addEventListener('click', function () {
                const id = this.id.split('-')[1];
                window.location.href = `details.php?id=${id}`;
            });
        });

        // Pagination Logic
        const container = document.getElementById('courseContainer');
        const dots = document.querySelectorAll('.pagination-dot');
        const arrows = document.querySelectorAll('.pagination-arrow');

        let scrollPosition = 0;
        const cardWidth = 360; // Width of each card (adjust if different)
        const containerWidth = container.offsetWidth;
        const maxScroll = container.scrollWidth - containerWidth;

        arrows.forEach(arrow => {
            arrow.addEventListener('click', () => {
                const direction = arrow.getAttribute('data-direction');
                if (direction === 'left' && scrollPosition > 0) {
                    scrollPosition -= cardWidth;
                } else if (direction === 'right' && scrollPosition < maxScroll) {
                    scrollPosition += cardWidth;
                }
                container.scrollTo({ left: scrollPosition, behavior: 'smooth' });

                // Update active dot
                const activeIndex = Math.round(scrollPosition / cardWidth);
                dots.forEach(dot => dot.classList.remove('active'));
                if (activeIndex < dots.length) {
                    dots[activeIndex].classList.add('active');
                }
            });
        });

        // Sync dot with scroll
        container.addEventListener('scroll', () => {
            scrollPosition = container.scrollLeft;
            const activeIndex = Math.round(scrollPosition / cardWidth);
            dots.forEach(dot => dot.classList.remove('active'));
            if (activeIndex < dots.length) {
                dots[activeIndex].classList.add('active');
            }
        });
    </script>
</body>
</html>