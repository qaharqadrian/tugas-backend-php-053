<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = $_POST['name'] ?? '';
    $message = $_POST['message'] ?? '';

    $name = htmlspecialchars(trim($name));
    $message = htmlspecialchars(trim($message));

    $errors = [];

    if (strlen($name) < 3) {
        $errors[] = "Nama harus memiliki minimal 3 karakter.";
    }

    if (strlen($message) < 10) {
        $errors[] = "Pesan harus memiliki minimal 10 karakter.";
    }

    echo "<div style='font-family: sans-serif; padding: 20px; border: 1px solid #ccc; max-width: 600px; margin: 20px auto;'>";
    
    if (!empty($errors)) {
        echo "<h2 style='color: red;'>Terjadi Kesalahan!</h2>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li style='color: red;'>$error</li>";
        }
        echo "</ul>";
        echo "<br><a href='index.php' style='text-decoration: none; background: #ccc; padding: 10px; border-radius: 5px; color: black;'>&larr; Kembali ke Form</a>";
    } else {
        echo "<h2 style='color: green;'>Pesan Terkirim!</h2>";
        echo "<p>Terima kasih <strong>$name</strong>, pesan Anda: \"<em>$message</em>\" telah diterima.</p>";
        echo "<br><a href='index.php' style='text-decoration: none; background: #007bff; padding: 10px; border-radius: 5px; color: white;'>Kembali ke Home</a>";
    }
    
    echo "</div>";

} else {
    echo "Akses dilarang. Silakan isi form dari <a href='index.php'>halaman utama</a>.";
}
?>