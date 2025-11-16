<?php
include 'dbconnect.php';
include 'sidebar.php';

// Handle CSV Export
if(isset($_POST['export_csv'])){
    $report_type = $_POST['report_type_export'];
    $start_date = $_POST['start_date_export'];
    $end_date = $_POST['end_date_export'];

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="report_'.$report_type.'_'.date("Y-m-d").'.csv"');

    $output = fopen('php://output', 'w');

    if($report_type=="covid_tests"){
        fputcsv($output, ['ID','Patient','Hospital','Test Date','Remarks','Result']);
        $sql = "SELECT c.*, p.name as patient_name, h.name as hospital_name 
                FROM covid_tests c 
                JOIN patients p ON c.patient_id=p.patient_id 
                JOIN hospitals h ON c.hospital_id=h.hospital_id
                WHERE c.created_at BETWEEN '$start_date' AND '$end_date'";
        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()){
            fputcsv($output, [$row['test_id'], $row['patient_name'], $row['hospital_name'], $row['test_date'], $row['remarks'], $row['result']]);
        }
    } else {
        fputcsv($output, ['ID','Patient','Hospital','Vaccine','Vaccination Date','Dose','Status']);
        $sql = "SELECT v.*, p.name as patient_name, h.name as hospital_name, vac.name as vaccine_name 
                FROM vaccinations v 
                JOIN patients p ON v.patient_id=p.patient_id 
                JOIN hospitals h ON v.hospital_id=h.hospital_id 
                JOIN vaccines vac ON v.vaccine_id=vac.vaccine_id
                WHERE v.created_at BETWEEN '$start_date' AND '$end_date'";
        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()){
            fputcsv($output, [$row['vaccination_id'], $row['patient_name'], $row['hospital_name'], $row['vaccine_name'], $row['vaccination_date'], $row['dose_number'], $row['status']]);
        }
    }

    fclose($output);
    exit();
}
?>

<div class="main-content">
    <h1>Reports</h1>

    <div class="form-container">
        <h3>Filter Reports</h3>
        <form method="POST" onsubmit="return validateForm('filterForm');" id="filterForm">
            <select name="report_type" required>
                <option value="">Select Report Type</option>
                <option value="covid_tests">Covid Tests</option>
                <option value="vaccinations">Vaccinations</option>
            </select>
            <label>Start Date:</label>
            <input type="date" name="start_date" required>
            <label>End Date:</label>
            <input type="date" name="end_date" required>
            <button type="submit" name="filter">Filter</button>
        </form>
    </div>

    <!-- Export Form -->
    <div class="form-container">
        <h3>Export Reports</h3>
        <form method="POST">
            <select name="report_type_export" required>
                <option value="">Select Report Type</option>
                <option value="covid_tests">Covid Tests</option>
                <option value="vaccinations">Vaccinations</option>
            </select>
            <label>Start Date:</label>
            <input type="date" name="start_date_export" required>
            <label>End Date:</label>
            <input type="date" name="end_date_export" required>
            <button type="submit" name="export_csv">Export CSV</button>
        </form>
    </div>
</div>
