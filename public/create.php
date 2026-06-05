<!-- Form tao san pham moi -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tao san pham</title>
</head>
<body>
<!-- Form gui du lieu bang POST, enctype="multipart/form-data" de ho tro upload file -->
<form action="store.php" method="post" enctype="multipart/form-data">
    <div>
        <label for="name">Ten san pham</label>
        <input type="text" name="name" id="name">
    </div>
    <div>
        <label for="price">Gia</label>
        <input type="number" name="price" id="price">
    </div>
    <div>
        <label for="desc">Mo ta</label>
        <textarea name="desc" id="desc" cols="30" rows="10"></textarea>
    </div>
    <div>
        <!-- Input upload anh -->
        <label for="image_file">Tai len anh</label>
        <input type="file" name="image_file" id="image_file">
    </div>
    <button type="submit">Tao</button>
</form>
</body>
</html>