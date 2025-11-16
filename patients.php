<?php
include 'dbconnect.php';
include 'sidebar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patients Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="main-content">
    <h1>Patients</h1>
    <!-- Patients table & forms -->
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
   
   
   
   
   
   <?php
include 'dbconnect.php';
?>

<?php
// Handle Add Patient
if(isset($_POST['add_patient'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $city = $_POST['city'];

    $sql = "INSERT INTO patients (role_id, name, email, password, phone, gender, age, address, city) 
            VALUES (3,'$name','$email','$password','$phone','$gender','$age','$address','$city')";
    if($conn->query($sql)){
        echo "<script>alert('Patient added successfully');</script>";
    } else {
        echo "Error: ".$conn->error;
    }
}

// Handle Update Patient
if(isset($_POST['update_patient'])){
    $id = $_POST['patient_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $city = $_POST['city'];

    $sql = "UPDATE patients SET name='$name', email='$email', password='$password', phone='$phone', 
            gender='$gender', age='$age', address='$address', city='$city' WHERE patient_id=$id";
    if($conn->query($sql)){
        echo "<script>alert('Patient updated successfully');</script>";
    } else {
        echo "Error: ".$conn->error;
    }
}

// Handle Delete Patient
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $sql = "DELETE FROM patients WHERE patient_id=$id";
    if($conn->query($sql)){
        echo "<script>alert('Patient deleted successfully');window.location='patients.php';</script>";
    } else {
        echo "Error: ".$conn->error;
    }
}
?>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <h1>Patients</h1>

    <!-- Add Patient Form -->
    <div class="form-container">
        <h3>Add New Patient</h3>
        <form method="POST" onsubmit="return validateForm('addForm');" id="addForm">
            <input type="text" name="name" placeholder="Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="password" placeholder="Password" required>
            <input type="text" name="phone" placeholder="Phone">
            <select name="gender">
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
            <input type="number" name="age" placeholder="Age">
            <input type="text" name="address" placeholder="Address">
            <input type="text" name="city" placeholder="City">
            <button type="submit" name="add_patient">Add Patient</button>
        </form>
    </div>

    <!-- Patients Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Gender</th>
            <th>Age</th>
            <th>Address</th>
            <th>City</th>
            <th>Actions</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM patients");
        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>{$row['patient_id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['age']}</td>
                    <td>{$row['address']}</td>
                    <td>{$row['city']}</td>
                    <td>
                        <a href='patients.php?edit={$row['patient_id']}'>Edit</a> | 
                        <a href='patients.php?delete={$row['patient_id']}' onclick='return confirmDelete(\"{$row['name']}\")'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>

    <?php
    // Edit form
    if(isset($_GET['edit'])){
        $id = $_GET['edit'];
        $res = $conn->query("SELECT * FROM patients WHERE patient_id=$id");
        $data = $res->fetch_assoc();
    ?>
    <div class="form-container">
        <h3>Update Patient</h3>
        <form method="POST" onsubmit="return validateForm('editForm');" id="editForm">
            <input type="hidden" name="patient_id" value="<?php echo $data['patient_id']; ?>">
            <input type="text" name="name" value="<?php echo $data['name']; ?>" required>
            <input type="email" name="email" value="<?php echo $data['email']; ?>" required>
            <input type="text" name="password" value="<?php echo $data['password']; ?>" required>
            <input type="text" name="phone" value="<?php echo $data['phone']; ?>">
            <select name="gender">
                <option value="Male" <?php if($data['gender']=='Male') echo 'selected'; ?>>Male</option>
                <option value="Female" <?php if($data['gender']=='Female') echo 'selected'; ?>>Female</option>
                <option value="Other" <?php if($data['gender']=='Other') echo 'selected'; ?>>Other</option>
            </select>
            <input type="number" name="age" value="<?php echo $data['age']; ?>">
            <input type="text" name="address" value="<?php echo $data['address']; ?>">
            <input type="text" name="city" value="<?php echo $data['city']; ?>">
            <button type="submit" name="update_patient">Update Patient</button>
        </form>
    </div>
    <?php } ?>
</div>
