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
    <title>Admin — Appointments</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            min-height: 100vh;
            padding: 2rem;
            color: #1a1a2e;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .header h1 { font-size: 1.6rem; font-weight: 700; color: #1a1a2e; }
        .header p  { font-size: 0.9rem; color: #6b7280; margin-top: 0.2rem; }

        .back-link {
            font-size: 0.85rem;
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }
        .back-link:hover { text-decoration: underline; }

        .controls {
            display: flex;
            gap: 0.8rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .controls input,
        .controls select {
            padding: 0.6rem 0.9rem;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.9rem;
            background: #fff;
            outline: none;
            transition: border-color 0.2s;
        }

        .controls input { flex: 1; min-width: 200px; }
        .controls input:focus, .controls select:focus { border-color: #4f46e5; }

        .controls button {
            padding: 0.6rem 1.2rem;
            background: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            width: auto;
        }
        .controls button:hover { background: #4338ca; }

        .count { font-size: 0.85rem; color: #6b7280; margin-bottom: 0.8rem; }

        .alert {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 0.88rem;
            margin-bottom: 1rem;
        }
        .alert.success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert.error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        .table-wrapper {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            overflow-x: auto;
        }

        table { width: 100%; border-collapse: collapse; }

        thead { background: #4f46e5; color: #fff; }
        thead th {
            padding: 0.9rem 1.1rem;
            text-align: left;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        tbody tr { border-bottom: 1px solid #f3f4f6; transition: background 0.15s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f9fafb; }
        tbody td { padding: 0.85rem 1.1rem; font-size: 0.9rem; color: #374151; }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.65rem;
            background: #ede9fe;
            color: #4f46e5;
            border-radius: 99px;
            font-size: 0.78rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .delete-form button {
            padding: 0.35rem 0.8rem;
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            border-radius: 6px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            width: auto;
            transition: background 0.15s;
        }
        .delete-form button:hover { background: #fee2e2; }

        .empty {
            text-align: center;
            padding: 3rem;
            color: #9ca3af;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>

<div class="header">
    <div>
        <h1>Appointments</h1>
        <p>Manage all incoming bookings.</p>
    </div>
    <a href="index.php" class="back-link">← Booking Form</a>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert success"><?= htmlspecialchars($_GET['success']) ?></div>
<?php elseif (isset($_GET['error'])): ?>
    <div class="alert error"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<form method="GET" action="admin.php">
    <div class="controls">
        <input
            type="text"
            name="search"
            placeholder="Search by name or email..."
            value="<?= htmlspecialchars($search) ?>"
            oninput="this.form.submit()"
        />
        <select name="service" onchange="this.form.submit()">
            <option value="">All services</option>
            <?php
            $services = ['Web Development Consultation', 'IT Support', 'Software Demo', 'Network Setup', 'General Enquiry'];
            foreach ($services as $s):
            ?>
                <option value="<?= $s ?>" <?= $service_filter === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
        <?php if ($search || $service_filter): ?>
            <a href="admin.php" style="align-self:center; font-size:0.85rem; color:#6b7280; text-decoration:none;">✕ Clear</a>
        <?php endif; ?>
    </div>
</form>

<p class="count"><?= count($appointments) ?> appointment<?= count($appointments) !== 1 ? 's' : '' ?> found</p>

<div class="table-wrapper">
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
                        <form class="delete-form" method="POST" action="delete.php" onsubmit="return confirm('Delete this appointment?')">
                            <input type="hidden" name="id" value="<?= $a['id'] ?>" />
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
