<?php
require __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');

const FIELDS = [   // field => max length
    'name' => 100, 'brand' => 50, 'model' => 50, 'price' => 10, 'ram' => 20,
    'storage' => 20, 'color' => 30, 'battery' => 20, 'stock' => 6, 'description' => 255,
];

function respond(array $data, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function fail(string $message, int $status = 422): void
{
    respond(['message' => $message], $status);
}

function productInput(): array
{
    $data = [];
    foreach (FIELDS as $field => $max) {
        $value = $_POST[$field] ?? '';
        $value = is_string($value) ? trim($value) : '';
        if ($value === '') fail(ucfirst($field) . ' is required.');
        if (preg_match_all('/./us', $value) > $max) fail(ucfirst($field) . ' is too long.');
        $data[$field] = $value;
    }
    if (!is_numeric($data['price']) || $data['price'] < 0 || $data['price'] > 99999999) fail('Enter a valid price.');
    if (!ctype_digit($data['stock'])) fail('Stock must be a whole number.');
    return $data;
}

// Save the uploaded picture; returns null when no file was chosen
function saveImage(): ?string
{
    $file = $_FILES['image'] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) fail('Picture must be 2 MB or smaller.');

    $info = @getimagesize($file['tmp_name']);
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($types[$info[2]])) fail('Picture must be JPG, PNG or WEBP.');

    $path = 'uploads/' . bin2hex(random_bytes(8)) . '.' . $types[$info[2]];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/' . $path)) fail('Could not save the picture.', 500);
    return $path;
}

function removeImage(?string $path): void
{
    // Only uploaded files are removed, the sample pictures stay
    if ($path && str_starts_with($path, 'uploads/') && is_file(__DIR__ . '/' . $path)) {
        unlink(__DIR__ . '/' . $path);
    }
}

if (empty($_SESSION['admin'])) fail('Please log in again.', 401);

$action = $_GET['action'] ?? 'list';
if ($action !== 'list') {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['token'], $token)) {
        fail('Request refused. Refresh the page.', 403);
    }
}

$newImage = null;
try {
    $pdo = db();
    $id = (int) ($_POST['id'] ?? 0);
    $current = null;
    if ($action === 'update' || $action === 'delete') {
        $stmt = $pdo->prepare('SELECT image FROM products WHERE id = ?');
        $stmt->execute([$id]);
        $current = $stmt->fetch();
        if (!$current) fail('Product not found.', 404);
    }

    switch ($action) {
        case 'list':
            respond(['data' => $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll()]);

        case 'create':
            $data = productInput();
            $newImage = saveImage();
            if (!$newImage) fail('Choose a picture.');
            $data['image'] = $newImage;
            $columns = array_keys($data);
            $pdo->prepare('INSERT INTO products (' . implode(', ', $columns) . ') VALUES (:' . implode(', :', $columns) . ')')
                ->execute($data);
            respond(['message' => 'Product added. It is now on the shop page.']);

        case 'update':
            $data = productInput();
            $newImage = saveImage();
            $data['image'] = $newImage ?? $current['image'];
            $set = implode(', ', array_map(fn($c) => "$c = :$c", array_keys($data)));
            $pdo->prepare("UPDATE products SET $set WHERE id = :id")->execute($data + ['id' => $id]);
            if ($newImage) removeImage($current['image']);
            respond(['message' => 'Product updated.']);

        case 'delete':
            $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
            removeImage($current['image']);
            respond(['message' => 'Product deleted. It is removed from the shop page.']);

        default:
            fail('Unknown action.', 400);
    }
} catch (PDOException $ex) {
    removeImage($newImage);
    if ($ex->getCode() === '23505') fail('That model already exists.', 409);
    error_log($ex->getMessage());
    fail('Database error. Is MySQL running and database.sql imported?', 500);
}
