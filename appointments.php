<?php
include 'dbconnect.php';
include 'sidebar.php'; // Sidebar include kare, jo layout aur CSS ko handle karega
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointments Dashboard</title>
    <!-- CSS Link -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="main-content">
    <h1>Appointments</h1>

    <!-- Add Appointment Form -->
    <div class="form-container">
        <h3>Add New Appointment</h3>
        <form method="POST" id="addForm" onsubmit="return validateForm('addForm');">
            <select name="patient_id" required>
                <option value="">Select Patient</option>
                <?php
                $patients = $conn->query("SELECT patient_id, name FROM patients");
                while($p = $patients->fetch_assoc()){
                    echo "<option value='{$p['patient_id']}'>{$p['name']}</option>";
                }
                ?>
            </select>

            <select name="hospital_id" required>
                <option value="">Select Hospital</option>
                <?php
                $hospitals = $conn->query("SELECT hospital_id, name FROM hospitals");
                while($h = $hospitals->fetch_assoc()){
                    echo "<option value='{$h['hospital_id']}'>{$h['name']}</option>";
                }
                ?>
            </select>

            <input type="datetime-local" name="appointment_date" required>

            <select name="appointment_type" required>
                <option value="Covid Test">Covid Test</option>
                <option value="Vaccination">Vaccination</option>
            </select>

            <select name="status" required>
                <option value="Pending">Pending</option>
                <option value="Approved">Approved</option>
                <option value="Rejected">Rejected</option>
                <option value="Completed">Completed</option>
            </select>

            <button type="submit" name="add_appointment">Add Appointment</button>
        </form>
    </div>

    <!-- Appointments Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Hospital</th>
            <th>Date & Time</th>
            <th>Type</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php
        $result = $conn->query("SELECT a.*, p.name as patient_name, h.name as hospital_name 
                                FROM appointments a 
                                JOIN patients p ON a.patient_id=p.patient_id 
                                JOIN hospitals h ON a.hospital_id=h.hospital_id");

        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>{$row['appointment_id']}</td>
                    <td>{$row['patient_name']}</td>
                    <td>{$row['hospital_name']}</td>
                    <td>{$row['appointment_date']}</td>
                    <td>{$row['appointment_type']}</td>
                    <td>{$row['status']}</td>
                    <td>
                        <a href='appointments.php?edit={$row['appointment_id']}'>Edit</a> | 
                        <a href='appointments.php?delete={$row['appointment_id']}' onclick='return confirmDelete(\"Appointment ID {$row['appointment_id']}\")'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>

    <!-- Edit Form -->
    <?php
    if(isset($_GET['edit'])){
        $id = $_GET['edit'];
        $res = $conn->query("SELECT * FROM appointments WHERE appointment_id=$id");
        $data = $res->fetch_assoc();
    ?>
    <div class="form-container">
        <h3>Update Appointment</h3>
        <form method="POST" id="editForm" onsubmit="return validateForm('editForm');">
            <input type="hidden" name="appointment_id" value="<?php echo $data['appointment_id']; ?>">

            <select name="patient_id" required>
                <?php
                $patients = $conn->query("SELECT patient_id, name FROM patients");
                while($p = $patients->fetch_assoc()){
                    $selected = ($p['patient_id'] == $data['patient_id']) ? 'selected' : '';
                    echo "<option value='{$p['patient_id']}' $selected>{$p['name']}</option>";
                }
                ?>
            </select>

            <select name="hospital_id" required>
                <?php
                $hospitals = $conn->query("SELECT hospital_id, name FROM hospitals");
                while($h = $hospitals->fetch_assoc()){
                    $selected = ($h['hospital_id'] == $data['hospital_id']) ? 'selected' : '';
                    echo "<option value='{$h['hospital_id']}' $selected>{$h['name']}</option>";
                }
                ?>
            </select>

            <input type="datetime-local" name="appointment_date" value="<?php echo str_replace(' ', 'T', $data['appointment_date']); ?>" required>

            <select name="appointment_type" required>
                <option value="Covid Test" <?php if($data['appointment_type']=='Covid Test') echo 'selected'; ?>>Covid Test</option>
                <option value="Vaccination" <?php if($data['appointment_type']=='Vaccination') echo 'selected'; ?>>Vaccination</option>
            </select>

            <select name="status" required>
                <option value="Pending" <?php if($data['status']=='Pending') echo 'selected'; ?>>Pending</option>
                <option value="Approved" <?php if($data['status']=='Approved') echo 'selected'; ?>>Approved</option>
                <option value="Rejected" <?php if($data['status']=='Rejected') echo 'selected'; ?>>Rejected</option>
                <option value="Completed" <?php if($data['status']=='Completed') echo 'selected'; ?>>Completed</option>
            </select>

            <button type="submit" name="update_appointment">Update Appointment</button>
        </form>
    </div>
    <?php } ?>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
