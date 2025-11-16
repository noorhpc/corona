<?php
include 'dbconnect.php';
include 'sidebar.php'; // Sidebar include kare, jo layout aur CSS ko handle karega
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vaccines Dashboard</title>
    <!-- CSS Link -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="main-content">
    <h1>Vaccines</h1>

    <!-- Add Vaccine Form -->
    <div class="form-container">
        <h3>Add New Vaccine</h3>
        <form method="POST" id="addForm" onsubmit="return validateForm('addForm');">
            <input type="text" name="name" placeholder="Vaccine Name" required>
            <input type="text" name="manufacturer" placeholder="Manufacturer">
            <input type="text" name="description" placeholder="Description">
            <select name="available">
                <option value="Yes">Yes</option>
                <option value="No">No</option>
            </select>
            <button type="submit" name="add_vaccine">Add Vaccine</button>
        </form>
    </div>

    <!-- Vaccines Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Manufacturer</th>
            <th>Description</th>
            <th>Available</th>
            <th>Actions</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM vaccines");
        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>{$row['vaccine_id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['manufacturer']}</td>
                    <td>{$row['description']}</td>
                    <td>{$row['available']}</td>
                    <td>
                        <a href='vaccines.php?edit={$row['vaccine_id']}'>Edit</a> | 
                        <a href='vaccines.php?delete={$row['vaccine_id']}' onclick='return confirmDelete(\"{$row['name']}\")'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>

    <!-- Edit Form -->
    <?php
    if(isset($_GET['edit'])){
        $id = $_GET['edit'];
        $res = $conn->query("SELECT * FROM vaccines WHERE vaccine_id=$id");
        $data = $res->fetch_assoc();
    ?>
    <div class="form-container">
        <h3>Update Vaccine</h3>
        <form method="POST" id="editForm" onsubmit="return validateForm('editForm');">
            <input type="hidden" name="vaccine_id" value="<?php echo $data['vaccine_id']; ?>">
            <input type="text" name="name" value="<?php echo $data['name']; ?>" required>
            <input type="text" name="manufacturer" value="<?php echo $data['manufacturer']; ?>">
            <input type="text" name="description" value="<?php echo $data['description']; ?>">
            <select name="available">
                <option value="Yes" <?php if($data['available']=='Yes') echo 'selected'; ?>>Yes</option>
                <option value="No" <?php if($data['available']=='No') echo 'selected'; ?>>No</option>
            </select>
            <button type="submit" name="update_vaccine">Update Vaccine</button>
        </form>
    </div>
    <?php } ?>
</div>

<!-- JS for validation and delete confirmation -->
<script src="assets/js/script.js"></script>
</body>
</html>
