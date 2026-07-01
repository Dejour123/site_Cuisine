<?php
// Tableau d'administration pour gérer les plats, réservations et commandes.
session_start();
require_once 'config.php';

$editItem = null;
if (isset($_GET['edit_id'])) {
    $editId = (int)$_GET['edit_id'];
    $editStmt = $conn->prepare('SELECT id, name, description, price, category, image_url FROM menu WHERE id = ?');
    $editStmt->bind_param('i', $editId);
    $editStmt->execute();
    $editItem = $editStmt->get_result()->fetch_assoc();
    $editStmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add_menu') {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = (float)$_POST['price'];
        $category = trim($_POST['category']);
        $imageUrl = trim($_POST['image_url']);
        $stmt = $conn->prepare('INSERT INTO menu (name, description, price, category, image_url, is_active) VALUES (?, ?, ?, ?, ?, 1)');
        $stmt->bind_param('sssss', $name, $description, $price, $category, $imageUrl);
        $stmt->execute();
        $stmt->close();
    }

    if (isset($_POST['action']) && $_POST['action'] === 'update_menu') {
        $id = (int)$_POST['id'];
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = (float)$_POST['price'];
        $category = trim($_POST['category']);
        $imageUrl = trim($_POST['image_url']);
        $stmt = $conn->prepare('UPDATE menu SET name=?, description=?, price=?, category=?, image_url=? WHERE id=?');
        $stmt->bind_param('sssssi', $name, $description, $price, $category, $imageUrl, $id);
        $stmt->execute();
        $stmt->close();
    }

    if (isset($_POST['action']) && $_POST['action'] === 'delete_menu') {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare('DELETE FROM menu WHERE id=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
}

$menuResult = $conn->query('SELECT id, name, description, price, category, image_url FROM menu ORDER BY id DESC');
$reservationsResult = $conn->query('SELECT id, client_name, email, phone, reservation_date, reservation_time, guests, status FROM reservations ORDER BY id DESC');
$ordersResult = $conn->query('SELECT id, customer_name, customer_email, customer_phone, total_amount, status, created_at FROM commandes ORDER BY id DESC');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Administration - Les Goûts Délicieux</title>
  <link rel="stylesheet" href="../css/style.css" />
  <style>
    body { background: #f5efe9; padding: 40px 20px; }
    .admin-shell { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 20px; box-shadow: var(--shadow-soft); }
    .admin-grid { display: grid; gap: 24px; grid-template-columns: 1fr 1fr; }
    .panel { border: 1px solid #eee; border-radius: 16px; padding: 20px; }
    .panel h2 { margin-bottom: 16px; }
    .admin-form .field { margin-bottom: 12px; }
    .admin-form input, .admin-form select, .admin-form textarea { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; font-size: 0.9rem; }
    .actions a, .actions button { margin-right: 8px; color: var(--bordeaux); font-size: 0.9rem; }
    .back-link { display: inline-block; margin-bottom: 20px; color: var(--bordeaux); font-weight: 600; }
    @media (max-width: 900px) { .admin-grid { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
  <div class="admin-shell">
    <a class="back-link" href="../index.html">← Retour au site</a>
    <h1>Tableau d'administration</h1>
    <div class="admin-grid">
      <div class="panel">
        <h2>Ajouter / modifier un plat</h2>
        <form class="admin-form" method="post">
          <input type="hidden" name="action" value="<?php echo $editItem ? 'update_menu' : 'add_menu'; ?>" />
          <?php if ($editItem): ?><input type="hidden" name="id" value="<?php echo (int)$editItem['id']; ?>" /><?php endif; ?>
          <div class="field"><label>Nom</label><input name="name" required value="<?php echo htmlspecialchars($editItem['name'] ?? ''); ?>" /></div>
          <div class="field"><label>Description</label><textarea name="description" required><?php echo htmlspecialchars($editItem['description'] ?? ''); ?></textarea></div>
          <div class="field"><label>Prix</label><input type="number" step="0.01" name="price" required value="<?php echo htmlspecialchars($editItem['price'] ?? ''); ?>" /></div>
          <div class="field"><label>Catégorie</label><select name="category">
            <option <?php echo (($editItem['category'] ?? '') === 'Entrées') ? 'selected' : ''; ?>>Entrées</option>
            <option <?php echo (($editItem['category'] ?? '') === 'Plats principaux') ? 'selected' : ''; ?>>Plats principaux</option>
            <option <?php echo (($editItem['category'] ?? '') === 'Desserts') ? 'selected' : ''; ?>>Desserts</option>
            <option <?php echo (($editItem['category'] ?? '') === 'Boissons') ? 'selected' : ''; ?>>Boissons</option>
          </select></div>
          <div class="field"><label>Image URL</label><input name="image_url" value="<?php echo htmlspecialchars($editItem['image_url'] ?? ''); ?>" /></div>
          <button class="btn btn-primary" type="submit"><?php echo $editItem ? 'Mettre à jour' : 'Ajouter'; ?></button>
        </form>
      </div>
      <div class="panel">
        <h2>Plats du menu</h2>
        <table>
          <thead><tr><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Actions</th></tr></thead>
          <tbody>
            <?php while ($row = $menuResult->fetch_assoc()): ?>
              <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['category']); ?></td>
                <td><?php echo number_format($row['price'], 2, ',', ' '); ?> €</td>
                <td class="actions">
                  <a href="admin.php?edit_id=<?php echo $row['id']; ?>">Modifier</a>
                  <form method="post" style="display:inline;">
                    <input type="hidden" name="action" value="delete_menu" />
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>" />
                    <button type="submit">Supprimer</button>
                  </form>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="panel" style="margin-top:24px;">
      <h2>Réservations</h2>
      <table>
        <thead><tr><th>Client</th><th>Email</th><th>Phone</th><th>Date</th><th>Heure</th><th>Personnes</th><th>Statut</th></tr></thead>
        <tbody>
          <?php while ($row = $reservationsResult->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($row['client_name']); ?></td>
              <td><?php echo htmlspecialchars($row['email']); ?></td>
              <td><?php echo htmlspecialchars($row['phone']); ?></td>
              <td><?php echo htmlspecialchars($row['reservation_date']); ?></td>
              <td><?php echo htmlspecialchars($row['reservation_time']); ?></td>
              <td><?php echo htmlspecialchars($row['guests']); ?></td>
              <td><?php echo htmlspecialchars($row['status']); ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div class="panel" style="margin-top:24px;">
      <h2>Commandes</h2>
      <table>
        <thead><tr><th>Client</th><th>Email</th><th>Téléphone</th><th>Total</th><th>Statut</th><th>Date</th></tr></thead>
        <tbody>
          <?php while ($row = $ordersResult->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
              <td><?php echo htmlspecialchars($row['customer_email']); ?></td>
              <td><?php echo htmlspecialchars($row['customer_phone']); ?></td>
              <td><?php echo number_format($row['total_amount'], 2, ',', ' '); ?> €</td>
              <td><?php echo htmlspecialchars($row['status']); ?></td>
              <td><?php echo htmlspecialchars($row['created_at']); ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
<?php
$conn->close();
?>
