<?php
include 'dbconnect.php';
include 'sidebar.php'; // Sidebar include
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vaccinations Dashboard</title>
    <!-- CSS Link -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="main-content">
    <h1>Vaccinations</h1>

    <!-- Add Vaccination Form -->
    <div class="form-container">
        <h3>Add New Vaccination</h3>
        <form method="POST" id="addVaccinationForm" onsubmit="return validateForm('addVaccinationForm');">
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

            <select name="vaccine_id" required>
                <option value="">Select Vaccine</option>
                <?php
                $vaccines = $conn->query("SELECT vaccine_id, name FROM vaccines");
                while($v = $vaccines->fetch_assoc()){
                    echo "<option value='{$v['vaccine_id']}'>{$v['name']}</option>";
                }
                ?>
            </select>

            <input type="date" name="vaccination_date" required>

            <select name="status" required>
                <option value="Pending">Pending</option>
                <option value="Completed">Completed</option>
            </select>

            <input type="number" name="dose_number" placeholder="Dose Number" min="1" required>

            <button type="submit" name="add_vaccination">Add Vaccination</button>
        </form>
    </div>

    <!-- Vaccinations Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Hospital</th>
            <th>Vaccine</th>
            <th>Date</th>
            <th>Status</th>
            <th>Dose</th>
            <th>Actions</th>
        </tr>

        <?php
        $result = $conn->query("SELECT v.*, p.name as patient_name, h.name as hospital_name, vc.name as vaccine_name
                                FROM vaccinations v
                                JOIN patients p ON v.patient_id=p.patient_id
                                JOIN hospitals h ON v.hospital_id=h.hospital_id
                                JOIN vaccines vc ON v.vaccine_id=vc.vaccine_id");

        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>{$row['vaccination_id']}</td>
                    <td>{$row['patient_name']}</td>
                    <td>{$row['hospital_name']}</td>
                    <td>{$row['vaccine_name']}</td>
                    <td>{$row['vaccination_date']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['dose_number']}</td>
                    <td>
                        <a href='vaccinations.php?edit={$row['vaccination_id']}'>Edit</a> | 
                        <a href='vaccinations.php?delete={$row['vaccination_id']}' onclick='return confirmDelete(\"Vaccination ID {$row['vaccination_id']}\")'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>

    <!-- Edit Form -->
    <?php
    if(isset($_GET['edit'])){
        $id = $_GET['edit'];
        $res = $conn->query("SELECT * FROM vaccinations WHERE vaccination_id=$id");
        $data = $res->fetch_assoc();
    ?>
    <div class="form-container">
        <h3>Update Vaccination</h3>
        <form method="POST" id="editVaccinationForm" onsubmit="return validateForm('editVaccinationForm');">
            <input type="hidden" name="vaccination_id" value="<?php echo $data['vaccination_id']; ?>">

            <select name="patient_id" required>
                <?php
                $patients = $conn->query("SELECT patient_id, name FROM patients");
                while($p = $patients->fetch_assoc()){
                    $selected = ($p['patient_id']==$data['patient_id']) ? 'selected' : '';
                    echo "<option value='{$p['patient_id']}' $selected>{$p['name']}</option>";
                }
                ?>
            </select>

            <select name="hospital_id" required>
                <?php
                $hospitals = $conn->query("SELECT hospital_id, name FROM hospitals");
                while($h = $hospitals->fetch_assoc()){
                    $selected = ($h['hospital_id']==$data['hospital_id']) ? 'selected' : '';
                    echo "<option value='{$h['hospital_id']}' $selected>{$h['name']}</option>";
                }
                ?>
            </select>

            <select name="vaccine_id" required>
                <?php
                $vaccines = $conn->query("SELECT vaccine_id, name FROM vaccines");
                while($v = $vaccines->fetch_assoc()){
                    $selected = ($v['vaccine_id']==$data['vaccine_id']) ? 'selected' : '';
                    echo "<option value='{$v['vaccine_id']}' $selected>{$v['name']}</option>";
                }
                ?>
            </select>

            <input type="date" name="vaccination_date" value="<?php echo $data['vaccination_date']; ?>" required>

            <select name="status" required>
                <option value="Pending" <?php if($data['status']=='Pending') echo 'selected'; ?>>Pending</option>
                <option value="Completed" <?php if($data['status']=='Completed') echo 'selected'; ?>>Completed</option>
            </select>

            <input type="number" name="dose_number" value="<?php echo $data['dose_number']; ?>" min="1" required>

            <button type="submit" name="update_vaccination">Update Vaccination</button>
        </form>
    </div>
    <?php } ?>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
