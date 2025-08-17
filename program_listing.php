<?php
require_once "inc/header.php";

$success = get_message('success');
$error = get_message('error');

$search = isset($_GET['search']) ? strtolower(trim($_GET['search'])) : '';
$filter_level = isset($_GET['filter_level']) ? $_GET['filter_level'] : '';

// Build SQL filter
$where = [];
$params = [];
$types = "";

if ($search !== "") {
    $where[] = "(LOWER(name) LIKE CONCAT('%', ?, '%') OR LOWER(description) LIKE CONCAT('%', ?, '%') OR LOWER(coach) LIKE CONCAT('%', ?, '%'))";
    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
    $types .= "sss";
}
if ($filter_level !== "" && in_array($filter_level, ["Beginner", "Intermediate", "Advanced"])) {
    $where[] = "level = ?";
    $params[] = $filter_level;
    $types .= "s";
}
$sql = "SELECT * FROM programs";
if ($where) $sql .= " WHERE " . implode(" AND ", $where);
$sql .= " ORDER BY id DESC";
$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

?>

<h2>Programs Listing</h2>
<?php if ($success) echo "<div class='msg success'>$success</div>"; ?>
<?php if ($error) echo "<div class='msg error'>$error</div>"; ?>

<!-- Search & filter form -->
<form method="GET" style="margin-bottom:24px;">
    <input type="text" name="search" placeholder="Search programs"
        value="<?php echo htmlspecialchars($search); ?>">
    <select name="filter_level">
        <option value="">All Levels</option>
        <option <?php if($filter_level=="Beginner") echo 'selected';?>>Beginner</option>
        <option <?php if($filter_level=="Intermediate") echo 'selected';?>>Intermediate</option>
        <option <?php if($filter_level=="Advanced") echo 'selected';?>>Advanced</option>
    </select>
    <button type="submit">Search/Filter</button>
</form>

<table>
    <tr>
        <th>Program Name</th>
        <th>Description</th>
        <th>Coach</th>
        <th>Contact</th>
        <th>Duration</th>
        <th>Level</th>
        <th>Actions</th>
    </tr>
<?php
while ($prog = $result->fetch_assoc()) {
    echo "<tr>
        <td>".htmlspecialchars($prog['name'])."</td>
        <td>".htmlspecialchars($prog['description'])."</td>
        <td>".htmlspecialchars($prog['coach'])."</td>
        <td>".htmlspecialchars($prog['email'])."</td>
        <td>".htmlspecialchars($prog['duration'])."</td>
        <td>".htmlspecialchars($prog['level'])."</td>
        <td>
            <form method='POST' action='delete_program.php' 
             onsubmit=\"return confirm('Are you sure you want to delete this program?');\" 
             style='display:inline;'>
                <input type='hidden' name='id' value='" . intval($prog['id']) . "'>
                <button type='submit' style='color:red;'>Delete</button>
            </form>
        </td>
    </tr>";
}
$stmt->close();
?>
</table>
<?php require_once "inc/footer.php"; ?>