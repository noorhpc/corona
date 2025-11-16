


<?php
include 'dbconnect.php';
include 'sidebar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>COVID Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="main-content">
    <h1>Dashboard</h1>
    <!-- Dashboard cards code -->
</div>

<script src="assets/js/script.js"></script>
</body>
</html>

<?php
include 'dbconnect.php';
include 'sidebar.php';

// Count totals for dashboard cards
$total_patients = $conn->query("SELECT COUNT(*) as total FROM patients")->fetch_assoc()['total'];
$total_hospitals = $conn->query("SELECT COUNT(*) as total FROM hospitals")->fetch_assoc()['total'];
$total_vaccines = $conn->query("SELECT COUNT(*) as total FROM vaccines")->fetch_assoc()['total'];
$total_appointments = $conn->query("SELECT COUNT(*) as total FROM appointments")->fetch_assoc()['total'];
$total_covid_tests = $conn->query("SELECT COUNT(*) as total FROM covid_tests")->fetch_assoc()['total'];
$total_vaccinations = $conn->query("SELECT COUNT(*) as total FROM vaccinations")->fetch_assoc()['total'];
$total_bookings = $conn->query("SELECT COUNT(*) as total FROM booking_details")->fetch_assoc()['total'];
?>

<div class="main-content">
    <h1>Dashboard</h1>

    <div class="card-container">
        <div class="card">
            <h3>Patients</h3>
            <p><?php echo $total_patients; ?></p>
        </div>
        <div class="card">
            <h3>Hospitals</h3>
            <p><?php echo $total_hospitals; ?></p>
        </div>
        <div class="card">
            <h3>Vaccines</h3>
            <p><?php echo $total_vaccines; ?></p>
        </div>
        <div class="card">
            <h3>Appointments</h3>
            <p><?php echo $total_appointments; ?></p>
        </div>
        <div class="card">
            <h3>Covid Tests</h3>
            <p><?php echo $total_covid_tests; ?></p>
        </div>
        <div class="card">
            <h3>Vaccinations</h3>
            <p><?php echo $total_vaccinations; ?></p>
        </div>
        <div class="card">
            <h3>Booking Details</h3>
            <p><?php echo $total_bookings; ?></p>
        </div>
    </div>
</div>
