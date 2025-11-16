<?php
include 'dbconnect.php';
include 'sidebar.php'; // Sidebar include
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Details Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css"> <!-- CSS link -->
</head>
<body>

<div class="main-content">
    <h1>Booking Details</h1>

    <!-- Add Booking Form -->
    <div class="form-container">
        <h3>Add New Booking</h3>
        <form method="POST" enctype="multipart/form-data" id="addForm" onsubmit="return validateForm('addForm');">
            <select name="appointment_id" required>
                <option value="">Select Appointment</option>
                <?php
                $appointments = $conn->query("SELECT a.appointment_id, p.name as patient_name, h.name as hospital_name, a.appointment_date 
                                              FROM appointments a 
                                              JOIN patients p ON a.patient_id=p.patient_id 
                                              JOIN hospitals h ON a.hospital_id=h.hospital_id");
                while($app = $appointments->fetch_assoc()){
                    echo "<option value='{$app['appointment_id']}'>ID {$app['appointment_id']} | {$app['patient_name']} - {$app['hospital_name']} ({$app['appointment_date']})</option>";
                }
                ?>
            </select>

            <input type="text" name="remarks" placeholder="Remarks" required>
            <input type="file" name="report_file" accept=".pdf,.jpg,.png">

            <button type="submit" name="add_booking">Add Booking</button>
        </form>
    </div>

    <!-- Booking Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Hospital</th>
            <th>Appointment Date</th>
            <th>Remarks</th>
            <th>Report File</th>
            <th>Actions</th>
        </tr>

        <?php
        $result = $conn->query("SELECT b.*, p.name as patient_name, h.name as hospital_name, a.appointment_date 
                                FROM booking_details b 
                                JOIN appointments a ON b.appointment_id=a.appointment_id 
                                JOIN patients p ON a.patient_id=p.patient_id 
                                JOIN hospitals h ON a.hospital_id=h.hospital_id");

        while($row = $result->fetch_assoc()){
            $reportLink = $row['report_file'] ? "<a href='images/{$row['report_file']}' target='_blank'>View</a>" : "N/A";
            echo "<tr>
                    <td>{$row['booking_id']}</td>
                    <td>{$row['patient_name']}</td>
                    <td>{$row['hospital_name']}</td>
                    <td>{$row['appointment_date']}</td>
                    <td>{$row['remarks']}</td>
                    <td>{$reportLink}</td>
                    <td>
                        <a href='booking_details.php?edit={$row['booking_id']}'>Edit</a> | 
                        <a href='booking_details.php?delete={$row['booking_id']}' onclick='return confirmDelete(\"Booking ID {$row['booking_id']}\")'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>

    <!-- Edit Booking Form -->
    <?php
    if(isset($_GET['edit'])){
        $id = $_GET['edit'];
        $res = $conn->query("SELECT * FROM booking_details WHERE booking_id=$id");
        $data = $res->fetch_assoc();
    ?>
    <div class="form-container">
        <h3>Update Booking</h3>
        <form method="POST" enctype="multipart/form-data" id="editForm" onsubmit="return validateForm('editForm');">
            <input type="hidden" name="booking_id" value="<?php echo $data['booking_id']; ?>">

            <select name="appointment_id" required>
                <?php
                $appointments = $conn->query("SELECT a.appointment_id, p.name as patient_name, h.name as hospital_name, a.appointment_date 
                                              FROM appointments a 
                                              JOIN patients p ON a.patient_id=p.patient_id 
                                              JOIN hospitals h ON a.hospital_id=h.hospital_id");
                while($app = $appointments->fetch_assoc()){
                    $selected = ($app['appointment_id'] == $data['appointment_id']) ? 'selected' : '';
                    echo "<option value='{$app['appointment_id']}' $selected>ID {$app['appointment_id']} | {$app['patient_name']} - {$app['hospital_name']} ({$app['appointment_date']})</option>";
                }
                ?>
            </select>

            <input type="text" name="remarks" value="<?php echo $data['remarks']; ?>" required>
            <input type="file" name="report_file" accept=".pdf,.jpg,.png">
            <?php if($data['report_file']) echo "<p>Current File: <a href='images/{$data['report_file']}' target='_blank'>View</a></p>"; ?>

            <button type="submit" name="update_booking">Update Booking</button>
        </form>
    </div>
    <?php } ?>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
