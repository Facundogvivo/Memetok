<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Memetok - Tu dosis diaria de memes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        :root {
            --bg: #121212;
            --card: #1f1f1f;
            --accent: #00c2c7;
            --text: #ffffff;
            --text-muted: #cccccc;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'Rubik', sans-serif;
            height: 100%;
            overflow: hidden;
        }

        .swiper {
            height: 100vh;
        }

        .swiper-slide {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            scroll-snap-align: start;
            background-color: var(--bg);
            padding: 0;
        }

        .meme-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .meme-wrapper img {
            max-height: 85vh;
            max-width: 100%;
            object-fit: contain;
            border-radius: 16px;
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.4);
        }

        .meme-title {
            position: absolute;
            top: 20px;
            left: 20px;
            font-size: 1rem;
            background: rgba(0, 194, 199, 0.85);
            padding: 6px 12px;
            border-radius: 8px;
            color: #fff;
            font-weight: 500;
            z-index: 10;
        }

        header {
            display: none;
        }

        .upload-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 56px;
            height: 56px;
            background-color: var(--accent);
            color: #fff;
            font-size: 32px;
            font-weight: bold;
            text-align: center;
            line-height: 56px;
            border-radius: 50%;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
            z-index: 9999;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .upload-button:hover {
            background-color: #00aab0;
            transform: scale(1.05);
        }

        .meme-author {
            position: absolute;
            top: 56px;
            left: 16px;
            font-size: 0.85rem;
            background: rgba(0, 194, 199, 0.5);
            padding: 4px 10px;
            border-radius: 8px;
            color: #fff;
            font-weight: 400;
        }
    </style>
</head>

<body>
    <div class="swiper">
        <div class="swiper-wrapper">
            <?php
            $stmt = $pdo->query("SELECT * FROM memetok_memes ORDER BY RAND()");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo '<div class="swiper-slide">';
                echo "<div class='meme-title'>" . htmlspecialchars($row['title']) . "</div>";
                if (!empty($row['author'])) {
                    echo "<div class='meme-author'>por: " . htmlspecialchars($row['author']) . "</div>";
                }
                echo "<div class='meme-wrapper'>";
                echo "<img src='" . htmlspecialchars($row['file_path']) . "' alt='" . htmlspecialchars($row['title']) . "'>";
                echo "</div>";
                echo '</div>';
            }
            ?>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const swiper = new Swiper('.swiper', {
            direction: 'vertical',
            slidesPerView: 1,
            loop: true,
            spaceBetween: 0,
            mousewheel: true,
            keyboard: { enabled: true },
            threshold: 10,
        });
    </script>

    <a href="upload.php" class="upload-button" title="Subir Meme">+</a>
</body>

</html>