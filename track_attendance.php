<?php
require_once "inc/header.php";

$success = get_message('success');
$error = get_message('error');

// Handle attendance update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_attendance'])) {
    $gymnast_id = intval($_POST['enrolment_id']);
    $session_num = intval($_POST['session_num']);
    $attended = isset($_POST['attended']) ? 1 : 0;
    $note = sanitize($_POST['progress_note']);

    $q = $conn->prepare("SELECT id FROM attendance WHERE gymnast_id=? AND session_num=?");
    $q->bind_param("ii", $gymnast_id, $session_num);
    $q->execute();
    $q->store_result();
    if ($q->num_rows > 0) {
        $q->bind_result($att_id);
        $q->fetch();
        $upd = $conn->prepare("UPDATE attendance SET attended=?, progress_note=?, marked_at=NOW() WHERE id=?");
        $upd->bind_param("isi", $attended, $note, $att_id);
        if ($upd->execute()) set_message('success','Attendance/progress updated.');
        else set_message('error','Error saving: ' . $conn->error);
        $upd->close();
    } else {
        $ins = $conn->prepare("INSERT INTO attendance (gymnast_id, session_num, attended, progress_note) VALUES (?, ?, ?, ?)");
        $ins->bind_param("iiis", $gymnast_id, $session_num, $attended, $note);
        if ($ins->execute()) set_message('success','Attendance/progress updated.');
        else set_message('error','Error saving: ' . $conn->error);
        $ins->close();
    }
    $q->close();
    header("Location: track_attendance.php");
    exit;
}

if ($success) echo "<div class='msg success'>$success</div>";
if ($error) echo "<div class='msg error'>$error</div>";
?>

<h2>Track Attendance & Progress</h2>

<?php
$gyms = $conn->query("SELECT g.*, p.name as prog_name, p.duration as duration FROM gymnasts g JOIN programs p ON g.program_id = p.id ORDER BY g.id");

while ($enr = $gyms->fetch_assoc()) {
    $gymnast_id = $enr['id'];
    $duration = intval($enr['duration']);

    $sessions = [];
    $attended_count = 0;
    for ($s = 1; $s <= $duration; $s++) {
        $att_res = $conn->prepare("SELECT attended, progress_note FROM attendance WHERE gymnast_id=? AND session_num=?");
        $att_res->bind_param("ii", $gymnast_id, $s);
        $att_res->execute();
        $att_res->store_result();
        $att = 0; $prog_note = '';
        if ($att_res->num_rows > 0) {
            $att_res->bind_result($att, $prog_note);
            $att_res->fetch();
            if ($att) $attended_count++;
        }
        $sessions[] = [
            'session' => $s,
            'attended' => $att,
            'progress_note' => $prog_note
        ];
        $att_res->close();
    }
    ?>
    <div class="gymnast-banner-row">
    <div class="banner-info">
        <div style="margin-bottom:0.6em;">
            <b><?php echo htmlspecialchars($enr['name']); ?></b>
            <span style="font-size:0.93em; color:#777;">(Age: <?php echo htmlspecialchars($enr['age']); ?>)</span>
        </div>
        <div style="margin-bottom:0.6em;">
            <b>Program:</b> <?php echo htmlspecialchars($enr['prog_name']); ?>
        </div>
        <div style="display:flex;align-items:center;">
            <div class="progressbar-bg" style="width:120px;margin-right:10px;">
                <div class="progressbar-fg" style="width:<?php echo round(120 * ($duration ? $attended_count / $duration : 0)); ?>px;"></div>
            </div>
            <span class="progress-label"><?php echo round($duration ? 100*$attended_count/$duration : 0); ?>%</span>
        </div>

       
        <button class="toggle-sessions" data-target="sessions-<?php echo $gymnast_id; ?>" style="margin-top:8px;">
            View Sessions
        </button>
    </div>

    
    <div id="sessions-<?php echo $gymnast_id; ?>" class="sessions-flex-row" style="display:none; margin-top:10px;">
        <?php foreach ($sessions as $sess) { ?>
            <form method="POST" class="session-form" style="margin-right:12px; border:1px solid #ddd; padding:6px; border-radius:6px;">
                <input type="hidden" name="enrolment_id" value="<?php echo $gymnast_id; ?>">
                <input type="hidden" name="session_num" value="<?php echo $sess['session']; ?>">

                <div style="font-size:0.96em;margin-bottom:0.3em;color:#234d79;">
                    Session <?php echo $sess['session']; ?>
                </div>

                <label>
                    <input type="checkbox" name="attended" <?php if ($sess['attended']) echo "checked"; ?>> Attend
                </label>

                <input
                    type="text"
                    name="progress_note"
                    value="<?php echo htmlspecialchars($sess['progress_note']); ?>"
                    placeholder="Enter notes"
                    style="margin:6px 0; width:110px; font-size:0.97em;"
                >

                <button name="mark_attendance" value="1" style="font-size:0.93em;">Update</button>
            </form>
        <?php } ?>
    </div>
</div>

    <?php
}
?>

<?php require_once "inc/footer.php"; ?>