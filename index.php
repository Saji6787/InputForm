<?php
// koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ecommerce_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// proses simpan data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username   = $_POST['username'];
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT); // enkripsi password
    $product    = $_POST['product_name'];
    $category   = $_POST['category'];
    $condition  = $_POST['condition'];
    $features   = isset($_POST['features']) ? implode(',', $_POST['features']) : '';
    $desc       = $_POST['description'];

    // simpan user baru
    $conn->query("INSERT INTO users(username, password) VALUES('$username','$password')");
    $user_id = $conn->insert_id;

    // simpan produk
    $sql = "INSERT INTO products(product_name, category, condition_type, features, description, created_by) 
            VALUES ('$product', '$category', '$condition', '$features', '$desc', '$user_id')";

    if ($conn->query($sql) === TRUE) {
        echo "Data produk berhasil disimpan!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form E-commerce Elektronik</title>
</head>
<body>
    <h2>Form Input Produk Elektronik</h2>
    <form method="post">
        <!-- Text -->
        Username: <input type="text" name="username" required><br><br>

        <!-- Password -->
        Password: <input type="password" name="password" required><br><br>

        <!-- Text -->
        Nama Produk: <input type="text" name="product_name" required><br><br>

        <!-- Dropdown -->
        Kategori: 
        <select name="category">
            <option value="Laptop">Laptop</option>
            <option value="Smartphone">Smartphone</option>
            <option value="Audio">Audio</option>
            <option value="Komponen PC">Komponen PC</option>
            <option value="Smart Home">Smart Home</option>
        </select><br><br>

        <!-- Radio -->
        Kondisi: 
        <input type="radio" name="condition" value="Baru" checked> Baru
        <input type="radio" name="condition" value="Bekas"> Bekas
        <br><br>

        <!-- Checkbox -->
        Fitur Tambahan:<br>
        <input type="checkbox" name="features[]" value="Garansi"> Garansi<br>
        <input type="checkbox" name="features[]" value="COD"> COD<br>
        <input type="checkbox" name="features[]" value="Gratis Ongkir"> Gratis Ongkir<br>
        <input type="checkbox" name="features[]" value="Asuransi"> Asuransi<br><br>

        <!-- Textarea -->
        Deskripsi:<br>
        <textarea name="description" rows="4" cols="40"></textarea><br><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>
