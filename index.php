<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Book an Appointment</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            padding: 2.5rem;
            width: 100%;
            max-width: 480px;
        }

        h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 0.3rem;
        }

        .subtitle {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 1.8rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.4rem;
        }

        input, select {
            width: 100%;
            padding: 0.65rem 0.9rem;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.95rem;
            color: #1a1a2e;
            background: #f9fafb;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus, select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
            background: #fff;
        }

        button {
            width: 100%;
            padding: 0.75rem;
            background: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: background 0.2s;
        }

        button:hover { background: #4338ca; }

        .alert {
            padding: 0.8rem 1rem;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 1.2rem;
        }

        .alert.success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert.error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        .admin-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.85rem;
            color: #6b7280;
        }

        .admin-link a { color: #4f46e5; text-decoration: none; font-weight: 600; }
        .admin-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="card">
    <h1>Book an Appointment</h1>
    <p class="subtitle">Fill in your details and we'll confirm your slot.</p>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert success">Appointment booked! We'll be in touch.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert error"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <form action="submit.php" method="POST" onsubmit="return validateForm()">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="e.g. Jane Smith" required />
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="e.g. jane@email.com" required />
        </div>

        <div class="form-group">
            <label for="service">Service</label>
            <select id="service" name="service" required>
                <option value="">Select a service...</option>
                <option value="Web Development Consultation">Web Development Consultation</option>
                <option value="IT Support">IT Support</option>
                <option value="Software Demo">Software Demo</option>
                <option value="Network Setup">Network Setup</option>
                <option value="General Enquiry">General Enquiry</option>
            </select>
        </div>

        <div class="form-group">
            <label for="appointment_time">Preferred Date & Time</label>
            <input type="datetime-local" id="appointment_time" name="appointment_time" required />
        </div>

        <button type="submit">Book Appointment</button>
    </form>

    <div class="admin-link">
        <a href="admin.php">Admin Dashboard →</a>
    </div>
</div>

<script>
function validateForm() {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const service = document.getElementById('service').value;
    const time = document.getElementById('appointment_time').value;

    if (!name || !email || !service || !time) {
        alert('Please fill in all fields.');
        return false;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Please enter a valid email address.');
        return false;
    }

    const selected = new Date(time);
    if (selected < new Date()) {
        alert('Please select a future date and time.');
        return false;
    }

    return true;
}
</script>

</body>
</html>
