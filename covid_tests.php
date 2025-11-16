<?php
include 'dbconnect.php';
include 'sidebar.php'; // Sidebar include kare
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Covid Tests Dashboard</title>
    <!-- CSS Link -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="main-content">
    <h1>Covid Tests</h1>

    <!-- Add Covid Test Form -->
    <div class="form-container">
        <h3>Add New Test</h3>
        <form method="POST" id="addTestForm" onsubmit="return validateForm('addTestForm');">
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

            <input type="date" name="test_date" required>

            <select name="result" required>
                <option value="Pending">Pending</option>
                <option value="Positive">Positive</option>
                <option value="Negative">Negative</option>
            </select>

            <input type="text" name="remarks" placeholder="Remarks">

            <button type="submit" name="add_test">Add Test</button>
        </form>
    </div>

    <!-- Covid Tests Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Hospital</th>
            <th>Test Date</th>
            <th>Result</th>
            <th>Remarks</th>
            <th>Actions</th>
        </tr>

        <?php
        $result = $conn->query("SELECT c.*, p.name as patient_name, h.name as hospital_name 
                                FROM covid_tests c 
                                JOIN patients p ON c.patient_id=p.patient_id
                                JOIN hospitals h ON c.hospital_id=h.hospital_id");

        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>{$row['test_id']}</td>
                    <td>{$row['patient_name']}</td>
                    <td>{$row['hospital_name']}</td>
                    <td>{$row['test_date']}</td>
                    <td>{$row['result']}</td>
                    <td>{$row['remarks']}</td>
                    <td>
                        <a href='covid_tests.php?edit={$row['test_id']}'>Edit</a> | 
                        <a href='covid_tests.php?delete={$row['test_id']}' onclick='return confirmDelete(\"Test ID {$row['test_id']}\")'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>

    <!-- Edit Form -->
    <?php
    if(isset($_GET['edit'])){
        $id = $_GET['edit'];
        $res = $conn->query("SELECT * FROM covid_tests WHERE test_id=$id");
        $data = $res->fetch_assoc();
    ?>
    <div class="form-container">
        <h3>Update Covid Test</h3>
        <form method="POST" id="editTestForm" onsubmit="return validateForm('editTestForm');">
            <input type="hidden" name="test_id" value="<?php echo $data['test_id']; ?>">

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

            <input type="date" name="test_date" value="<?php echo $data['test_date']; ?>" required>

            <select name="result" required>
                <option value="Pending" <?php if($data['result']=='Pending') echo 'selected'; ?>>Pending</option>
                <option value="Positive" <?php if($data['result']=='Positive') echo 'selected'; ?>>Positive</option>
                <option value="Negative" <?php if($data['result']=='Negative') echo 'selected'; ?>>Negative</option>
            </select>

            <input type="text" name="remarks" value="<?php echo $data['remarks']; ?>" placeholder="Remarks">

            <button type="submit" name="update_test">Update Test</button>
        </form>
    </div>
    <?php } ?>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
