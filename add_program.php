<?php
require_once "inc/header.php"; 
$success = get_message('success');
$error = get_message('error');

$program_options = [
    'Beginner Tumbling', 'Intermediate Bars', 'Advanced Floor Routine', 'Youth Balance', 'Jump Start Vault'
];
$coach_options = [
    ['name'=>'Samantha Lee', 'email'=>'samantha.lee@gymmail.com'],
    ['name'=>'Miguel Alvarez', 'email'=>'miguel.alvarez@gymmail.com'],
    ['name'=>'Heather Kim', 'email'=>'heather.kim@gymmail.com'],
    ['name'=>'Jordan Patel', 'email'=>'jordan.patel@gymmail.com'],
    ['name'=>'Riley Johnson', 'email'=>'riley.johnson@gymmail.com'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = [
        'name' => sanitize($_POST['prog_name']),
        'description' => sanitize($_POST['prog_desc']),
        'coach' => sanitize($_POST['prog_coach']),
        'contact' => sanitize($_POST['prog_contact']),
        'duration' => sanitize($_POST['prog_duration']),
        'level' => sanitize($_POST['prog_level']),
    ];
    $errs = validateProgram($in);
    if ($errs) {
        set_message('error', implode("<br>", $errs));
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO programs (name, description, coach, email, duration, level) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "ssssds",
            $in['name'], $in['description'], $in['coach'], $in['contact'], $in['duration'], $in['level']
        );
        if ($stmt->execute()) {
            set_message('success', "Program added successfully.");
        } else {
            set_message('error', "Database error: " . $conn->error);
        }
        $stmt->close();
        header("Location: add_program.php");
        exit;
    }
    header("Location: add_program.php");
    exit;
}

if ($success) echo "<div class='msg success'>$success</div>";
if ($error) echo "<div class='msg error'>$error</div>";
?>
<h2>Add New Program</h2>



<form method="POST" autocomplete="off">
    <select name="prog_name" required>
        <option value="">Program Name</option>
        <?php foreach ($program_options as $prog) {
            echo '<option value="'.htmlspecialchars($prog).'">'.htmlspecialchars($prog).'</option>';
        }?>
    </select>
    <input type="text" name="prog_desc" size="45" placeholder="Description" required>
    <select name="prog_coach" id="prog_coach" required>
        <option value="">Coach Name</option>
        <?php foreach ($coach_options as $c) {
            echo '<option value="'.htmlspecialchars($c['name']).'">'.htmlspecialchars($c['name']).'</option>';
        }?>
    </select>
    <select name="prog_contact" id="prog_contact" required>
        <option value="">Coach Email</option>
        <?php foreach ($coach_options as $c) {
            echo '<option value="'.htmlspecialchars($c['email']).'">'.htmlspecialchars($c['email']).'</option>';
        }?>
    </select>
    <input type="number" name="prog_duration" min="1" placeholder="Duration (weeks)" required>
    <select name="prog_level" required>
        <option value="">Skill Level</option>
        <option>Beginner</option>
        <option>Intermediate</option>
        <option>Advanced</option>
    </select>
    <button name="add_program" value="1">Add Program</button>
    <!-- Enrol a Gymnast button -->
<a href="enrol_gymnast.php" style="
    display:inline-block;
    margin-bottom:20px;
    padding:10px 24px;
    background:#2864a8;
    color:white;
    border:none;
    border-radius:4px;
    text-decoration:none;
    font-size:16px;
    cursor:pointer;
">Enrol a Gymnast</a>
</form>
<script>
const coaches = <?php echo json_encode($coach_options); ?>;
const coachDropdown = document.getElementById('prog_coach');
const emailDropdown = document.getElementById('prog_contact');
coachDropdown.addEventListener('change', function() {
    const idx = coachDropdown.selectedIndex-1;
    if(idx >= 0) emailDropdown.selectedIndex = idx+1; else emailDropdown.selectedIndex = 0;
});
emailDropdown.addEventListener('change', function() {
    const val = emailDropdown.value;
    for(let i=0;i<coaches.length;i++) {
        if(coaches[i].email === val) { coachDropdown.selectedIndex = i+1; return; }
    }
    coachDropdown.selectedIndex = 0;
});
</script>
<?php require_once "inc/footer.php"; ?>