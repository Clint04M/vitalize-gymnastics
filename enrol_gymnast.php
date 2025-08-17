<?php
require_once "inc/header.php";
$success = get_message('success');
$error = get_message('error');

// Fetch programs for dropdown
$programs = [];
$result = $conn->query("SELECT * FROM programs ORDER BY name");
while($row = $result->fetch_assoc()) $programs[] = $row;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enrol_gymnast'])) {
    $in = [
        'program_id' => $_POST['program_id'],
        'gymnast_name' => sanitize($_POST['gymnast_name']),
        'gymnast_age' => sanitize($_POST['gymnast_age']),
        'experience' => sanitize($_POST['gymnast_experience'])
    ];
    $errs = validateEnrolment($in);
    if ($errs) {
        set_message('error', implode("<br>", $errs));
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO gymnasts (program_id, name, age, experience) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("isis", $in['program_id'], $in['gymnast_name'], $in['gymnast_age'], $in['experience']);
        if ($stmt->execute()) {
            set_message('success', "Enrolment successful! Saved to database.");
        } else {
            set_message('error', "Database error: " . $conn->error);
        }
        $stmt->close();
        header("Location: enrol_gymnast.php");
        exit;
    }
    header("Location: enrol_gymnast.php");
    exit;
}
if ($success) echo "<div class='msg success'>$success</div>";
if ($error) echo "<div class='msg error'>$error</div>";
?>
<h2>Enroll Gymnast</h2>
<form method="POST">
    <select name="program_id" required>
        <option value="">Select Program</option>
        <?php foreach ($programs as $prg)
            echo "<option value='{$prg['id']}'>" . htmlspecialchars($prg['name']) . "</option>"; ?>
    </select>
    <input name="gymnast_name" placeholder="Gymnast Name" required>
    <input name="gymnast_age" type="number" min="4" max="70" placeholder="Age" required>
    <select name="gymnast_experience" required>
        <option>Beginner</option>
        <option>Intermediate</option>
        <option>Advanced</option>
    </select>
    <button name="enrol_gymnast" value="1">Enrol</button>
</form>
<?php require_once "inc/footer.php"; ?>