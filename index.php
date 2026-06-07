<?php
$file = __DIR__ . '/tickets.json';
if (!file_exists($file)) file_put_contents($file, '[]');
$tickets = json_decode(file_get_contents($file), true) ?: [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tickets[] = [
        'name' => trim($_POST['name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'issue' => trim($_POST['issue'] ?? ''),
        'status' => 'Open',
        'created' => date('Y-m-d H:i:s')
    ];
    file_put_contents($file, json_encode($tickets, JSON_PRETTY_PRINT));
    header('Location: index.php'); exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>PHP Ticket Support System</title><link rel="stylesheet" href="style.css"></head><body><main><h1>Support Ticket System</h1><form method="post"><input name="name" placeholder="Name" required><input name="email" placeholder="Email" required><textarea name="issue" placeholder="Describe the issue" required></textarea><button>Create Ticket</button></form><h2>Tickets</h2><?php foreach(array_reverse($tickets) as $ticket): ?><div class="ticket"><strong><?= htmlspecialchars($ticket['issue']) ?></strong><p><?= htmlspecialchars($ticket['name']) ?> - <?= htmlspecialchars($ticket['status']) ?></p><small><?= htmlspecialchars($ticket['created']) ?></small></div><?php endforeach; ?></main></body></html>
