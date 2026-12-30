<?php

include "connection.php";

if (isset($_POST['add'])) {

    $name = trim($_POST['name']);
    $age = (int) $_POST['age'];
    $rank = (int) $_POST['rank'];

    // التحقق من رفع الصورة
    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        die("فشل رفع الصورة");
    }

    $tmp_name = $_FILES['image']['tmp_name'];

    // التحقق من حجم الصورة
    if ($_FILES['image']['size'] > 2 * 1024 * 1024) {
        die("حجم الصورة يجب ألا يتجاوز 2MB");
    }

    // أنواع الصور المسموح بها
    $allowed = [
        "image/jpeg" => "jpg",
        "image/png"  => "png",
        "image/webp" => "webp"
    ];

    // التحقق من أن الملف صورة حقيقية
    $info = getimagesize($tmp_name);

    if (!$info || !isset($allowed[$info['mime']])) {
        die("يجب اختيار صورة بصيغة JPG أو PNG أو WEBP");
    }

    // إنشاء اسم عشوائي وفريد للصورة
    $image = bin2hex(random_bytes(16)) . "." . $allowed[$info['mime']];

    // حفظ الصورة داخل مجلد uploads
    if (!move_uploaded_file($tmp_name, "uploads/" . $image)) {
        die("فشل حفظ الصورة");
    }

    // تجهيز استعلام الإضافة
    $sql = "INSERT INTO students (name, age, rank, image)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("فشل تجهيز الاستعلام");
    }

    // ربط البيانات بالاستعلام
    mysqli_stmt_bind_param($stmt, "siis", $name, $age, $rank, $image);

    // تنفيذ الإضافة
    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit();
    } else {
        echo "حدث خطأ: " . mysqli_stmt_error($stmt);
    }
}

// جلب البيانات من قاعدة البيانات
$sql = "SELECT * FROM students ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة الطلاب</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h2>إضافة طالب</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>الاسم:</label>
        <input type="text" name="name" required>

        <label>العمر:</label>
        <input type="number" name="age" min="1" required>

        <label>الترتيب:</label>
        <input type="number" name="rank" min="1" required>

        <label>الصورة:</label>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required>

        <button type="submit" name="add">إضافة</button>

    </form>

    <div class="container">

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <div class="card">

                <h3>
                    <?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>
                </h3>

                <p>
                    العمر:
                    <?php echo (int) $row['age']; ?>
                </p>

                <p>
                    الترتيب:
                    <?php echo (int) $row['rank']; ?>
                </p>

                <img
                    src="uploads/<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'); ?>"
                    width="150"
                    alt="صورة الطالب"
                >

            </div>

        <?php } ?>

    </div>

</body>
</html>