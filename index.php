<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Book an Appointment</title>
    <link rel="stylesheet" href="assets/style.css" />
</head>
<body class="booking-page">

<main class="booking-shell">
    <section class="intro-panel">
        <div>
            <p class="eyebrow">Simple Services</p>
            <h1>Book an Appointment</h1>
            <p class="subtitle">Choose a service, tell us when you are free and we will confirm your slot.</p>
        </div>
    </section>

    <section class="card">
        <p class="eyebrow">Request a time</p>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert success">Appointment booked! We'll be in touch.</div>
        <?php elseif (isset($_GET['error'])): ?>
            <div class="alert error"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <form action="submit.php" method="POST" data-booking-form onsubmit="return validateBookingForm()">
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

            <button class="button full" type="submit">Book Appointment</button>
        </form>

    </section>
</main>

<footer class="booking-footer">
    <a class="nav-button" href="admin.php">Admin Dashboard</a>
</footer>

<script src="assets/app.js"></script>

</body>
</html>
