<?php
require 'config.php';
require 'auth.php';

$pageTitle = 'About';
require 'partials/header.php';
?>
<div class="page-header">
<h1>About This Platform</h1>
<p>Reserve library resources and study spaces from one simple schedule.</p>
</div>

<section>
<h2>Our Mission</h2>
<p>Library Resource Scheduler gives every library user a single place to reserve
rooms, equipment, study spaces, and other shared resources without
relying on manual sign-up sheets or spreadsheets that run out of seats.</p>
</section>

<section>
<h2>How It Works</h2>
<div class="card-grid">
<div class="card">
<div class="card-icon">&#128197;</div>
<h3>1. Browse Resources</h3>
<p>See every available library resource with its schedule, location, and live availability.</p>
</div>
<div class="card">
<div class="card-icon">&#127903;</div>
<h3>2. Make a Booking</h3>
<p>Choose the quantity you need; the system checks resource availability in real time.</p>
</div>
<div class="card">
<div class="card-icon">&#9989;</div>
<h3>3. Manage Bookings</h3>
<p>Change the quantity or cancel an order anytime from your homepage.</p>
</div>
</div>
</section>

<section>
<h2>Who Runs This</h2>
<p>This platform is a sample project built for the AMIT3253 Cloud Computing for Business
capstone assignment, demonstrating a simple booking/ticketing system deployed on AWS.</p>
</section>
<?php require 'partials/footer.php'; ?>
