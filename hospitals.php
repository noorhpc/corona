<?php
include 'dbconnect.php';
include 'sidebar.php'; // Sidebar already contains links and styling
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospitals Dashboard</title>
    <!-- Link CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="main-content">
    <h1>Hospitals</h1>

    <!-- Add Hospital Form -->
    <div class="form-container">
        <h3>Add New Hospital</h3>
        <form method="POST" id="addForm" onsubmit="return validateForm('addForm');">
            <input type="text" name="name" placeholder="Hospital Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="phone" placeholder="Phone" required>
            <input type="text" name="address" placeholder="Address" required>
            <input type="text" name="city" placeholder="City" required>
            <input type="text" name="location" placeholder="Location" required>
            <select name="is_approved" required>
                <option value="Pending">Pending</option>
                <option value="Approved">Approved</option>
                <option value="Rejected">Rejected</option>
            </select>
            <button type="submit" name="add_hospital">Add Hospital</button>
        </form>
    </div>

    <!-- Hospitals Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>City</th>
            <th>Location</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM hospitals");
        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>{$row['hospital_id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['address']}</td>
                    <td>{$row['city']}</td>
                    <td>{$row['location']}</td>
                    <td>{$row['is_approved']}</td>
                    <td>
                        <a href='hospitals.php?edit={$row['hospital_id']}'>Edit</a> | 
                        <a href='hospitals.php?delete={$row['hospital_id']}' onclick='return confirmDelete(\"Hospital {$row['name']}\")'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>

    <!-- Edit Form -->
    <?php
    if(isset($_GET['edit'])){
        $id = $_GET['edit'];
        $res = $conn->query("SELECT * FROM hospitals WHERE hospital_id=$id");
        $data = $res->fetch_assoc();
    ?>
    <div class="form-container">
        <h3>Update Hospital</h3>
        <form method="POST" id="editForm" onsubmit="return validateForm('editForm');">
            <input type="hidden" name="hospital_id" value="<?php echo $data['hospital_id']; ?>">
            <input type="text" name="name" value="<?php echo $data['name']; ?>" required>
            <input type="email" name="email" value="<?php echo $data['email']; ?>" required>
            <input type="password" name="password" value="<?php echo $data['password']; ?>" required>
            <input type="text" name="phone" value="<?php echo $data['phone']; ?>" required>
            <input type="text" name="address" value="<?php echo $data['address']; ?>" required>
            <input type="text" name="city" value="<?php echo $data['city']; ?>" required>
            <input type="text" name="location" value="<?php echo $data['location']; ?>" required>
            <select name="is_approved" required>
                <option value="Pending" <?php if($data['is_approved']=='Pending') echo 'selected'; ?>>Pending</option>
                <option value="Approved" <?php if($data['is_approved']=='Approved') echo 'selected'; ?>>Approved</option>
                <option value="Rejected" <?php if($data['is_approved']=='Rejected') echo 'selected'; ?>>Rejected</option>
            </select>
            <button type="submit" name="update_hospital">Update Hospital</button>
        </form>
    </div>
    <?php } ?>
</div>

<!-- JS for validation and delete confirmation -->
<script src="assets/js/script.js"></script>
</body>
</html>
