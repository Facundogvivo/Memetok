<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';
    $file = $_FILES['file'] ?? null;

    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        $filename = uniqid() . '_' . basename($file['name']);
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            $stmt = $pdo->prepare("INSERT INTO memetok_memes (title, file_path, author) VALUES (?, ?, ?)");
            $stmt->execute([$title, $targetPath, $author]);
            header('Location: upload.php');
            exit;
        } else {
            $error = "Error al subir el archivo.";
        }
    } else {
        $error = "Archivo inválido.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Subir Meme - Memetok</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon">
    <style>
        body {
            background: #121212;
            color: #fff;
            font-family: 'Rubik', sans-serif;
            padding: 2rem;
        }

        header {
            text-align: center;
            padding: 1.5rem 1rem;
        }

        header h1 {
            font-size: 1.6rem;
            margin-bottom: 0.3rem;
        }

        header a {
            color: #00bfff;
            text-decoration: none;
            font-size: 0.95rem;
        }

        form {
            background: #1f1f1f;
            padding: 2rem;
            border-radius: 16px;
            max-width: 500px;
            margin: auto;
        }

        label {
            display: block;
            margin-top: 1rem;
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 0.5rem;
            border-radius: 8px;
            border: none;
            margin-top: 0.5rem;
            background: #2c2c2c;
            color: #fff;
        }

        button {
            margin-top: 1.5rem;
            padding: 0.75rem 1.5rem;
            background-color: #00c2c7;
            border: none;
            color: #fff;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
        }

        button:hover {
            background-color: #00aab0;
        }

        .error {
            color: red;
            margin-top: 1rem;
        }
    </style>
</head>

<body>
    <form method="POST" enctype="multipart/form-data">
        <header>
            <h1>📤 Subir Meme</h1>
            <a href="index.php">← Volver al inicio</a>
        </header>

        <label for="title">Título del Meme:</label>
        <input type="text" name="title" id="title" required>

        <label for="author">Tu Nombre o Apodo:</label>
        <input type="text" name="author" id="author" required>

        <label for="file">Archivo:</label>
        <input type="file" name="file" id="file" accept="image/*" required>

        <button type="submit">Subir meme</button>

        <?php if (!empty($error))
            echo "<div class='error'>$error</div>"; ?>
    </form>

    <script>
        // Guardar y recuperar el autor desde localStorage
        const authorInput = document.getElementById('author');

        // Si hay un nombre guardado, lo pone automáticamente
        const storedAuthor = localStorage.getItem('memetok_author');
        if (storedAuthor) {
            authorInput.value = storedAuthor;
        }

        // Al escribir, guarda el autor
        authorInput.addEventListener('input', () => {
            localStorage.setItem('memetok_author', authorInput.value);
        });
    </script>
</body>

</html>