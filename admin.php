<?php
require 'db.php';

$search = trim($_GET['search'] ?? '');
$service_filter = trim($_GET['service'] ?? '');

$query = 'SELECT * FROM appointments WHERE 1=1';
$params = [];

if ($search) {
    $query .= ' AND (name LIKE ? OR email LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($service_filter) {
    $query .= ' AND service = ?';
    $params[] = $service_filter;
}

$query .= ' ORDER BY appointment_time ASC';

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="assets/style.css" />
</head>
<body>

<main class="page">
    <div class="topbar">
        <div>
            <p class="eyebrow">Admin dashboard</p>
            <h1>Appointments</h1>
            <p class="subtitle">Review, search and manage incoming bookings.</p>
        </div>
        <a class="nav-button" href="index.php">Booking Form</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert success"><?= htmlspecialchars($_GET['success']) ?></div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert error"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <form method="GET" action="admin.php">
        <div class="filters">
            <input
                type="text"
                name="search"
                placeholder="Search by name or email..."
                value="<?= htmlspecialchars($search) ?>"
            />
            <select name="service" data-auto-submit>
                <option value="">All services</option>
                <?php
                $services = ['Web Development Consultation', 'IT Support', 'Software Demo', 'Network Setup', 'General Enquiry'];
                foreach ($services as $s):
                ?>
                    <option value="<?= $s ?>" <?= $service_filter === $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
            <button class="button" type="submit">Search</button>
            <?php if ($search || $service_filter): ?>
                <a href="admin.php" class="clear-link">Clear</a>
            <?php endif; ?>
        </div>
    </form>

    <p class="count"><?= count($appointments) ?> appointment<?= count($appointments) !== 1 ? 's' : '' ?> found</p>

    <section class="table-panel">
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Service</th>
                        <th>Appointment Time</th>
                        <th>Booked At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($appointments)): ?>
                        <tr><td colspan="7" class="empty">No appointments found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($appointments as $i => $a): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($a['name']) ?></td>
                                <td><?= htmlspecialchars($a['email']) ?></td>
                                <td><span class="badge"><?= htmlspecialchars($a['service']) ?></span></td>
                                <td><?= date('d M Y, g:ia', strtotime($a['appointment_time'])) ?></td>
                                <td><?= date('d M Y, g:ia', strtotime($a['created_at'])) ?></td>
                                <td>
                                    <form class="delete-form" method="POST" action="delete.php" onsubmit="return confirm('Are you sure you want to delete this appointment?')">
                                        <input type="hidden" name="id" value="<?= $a['id'] ?>" />
                                        <button class="button danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<script src="assets/app.js"></script>

</body>
</html>
