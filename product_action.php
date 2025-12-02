<?php
include 'session.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin') {
    echo json_encode(['success'=>false,'message'=>'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'list') {
    $stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id ORDER BY created_at DESC");
    $products = $stmt->fetchAll();
    echo '<table>
            <tr><th>ID</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr>';
    foreach($products as $p){
        $img = $p['image'] && file_exists('uploads/'.$p['image']) ? 'uploads/'.$p['image'] : 'uploads/default.png';
        echo '<tr>
            <td>'.$p['id'].'</td>
            <td><img src="'.$img.'" class="product"></td>
            <td>'.htmlspecialchars($p['name']).'</td>
            <td>'.htmlspecialchars($p['category_name']).'</td>
            <td>'.$p['price'].'</td>
            <td>'.$p['stock'].'</td>
            <td>
                <button onclick=\'editProduct('.json_encode($p).')\'>Edit</button>
                <button onclick="deleteProduct('.$p['id'].')">Delete</button>
            </td>
        </tr>';
    }
    echo '</table>';
    exit;
}

if ($action === 'save') {
    $id = $_POST['id'] ?? 0;
    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $stock = $_POST['stock'] ?? 0;
    $cat = $_POST['category_id'] ?? null;
    $img_name = null;

    // Image upload
    if (!empty($_FILES['image']['name'])) {
        $file = $_FILES['image'];
        $allowed = ['image/jpeg','image/png','image/gif'];
        $maxSize = 2*1024*1024;

        if ($file['size'] <= $maxSize && in_array(mime_content_type($file['tmp_name']), $allowed)){
            if(!is_dir('uploads')) mkdir('uploads',0755,true);
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $img_name = uniqid('prod_',true).'.'.$ext;
            move_uploaded_file($file['tmp_name'],'uploads/'.$img_name);
        }
    }

    if($id){
        $stmt = $pdo->prepare("SELECT image FROM products WHERE id=?");
        $stmt->execute([$id]);
        $old = $stmt->fetchColumn();
        if($img_name && $old && file_exists('uploads/'.$old)) unlink('uploads/'.$old);

        $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, category_id=?, image=COALESCE(?, image) WHERE id=?");
        $stmt->execute([$name,$desc,$price,$stock,$cat,$img_name,$id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock, category_id, image) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$name,$desc,$price,$stock,$cat,$img_name]);
    }
    echo json_encode(['success'=>true,'message'=>'Product saved']);
    exit;
}

if($action === 'delete'){
    $id = (int)($_GET['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id=?");
    $stmt->execute([$id]);
    $img = $stmt->fetchColumn();
    if($img && file_exists('uploads/'.$img)) unlink('uploads/'.$img);

    $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
    $stmt->execute([$id]);
    echo json_encode(['success'=>true,'message'=>'Product deleted']);
    exit;
}
