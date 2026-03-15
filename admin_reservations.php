<?php
session_start();
include("db.php");

// ✅ Only allow admin users
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Reject reservation
if (isset($_GET['reject'])) {
    $id = intval($_GET['reject']);
    $stmt = $conn->prepare("UPDATE reservations SET status='rejected' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Approved reservations (order by reservation date and time slot)
$approved = $conn->query("
    SELECT r.id, r.room AS room_name, r.date, r.time_slot, r.status, 
           r.student_name, r.student_no, u.email AS student_email
    FROM reservations r
    JOIN users u ON r.student_no = u.student_no
    WHERE r.status='approved'
    ORDER BY r.date ASC,
        FIELD(r.time_slot, 
            '8:00 AM – 9:55 AM', 
            '10:00 AM – 11:55 AM', 
            '1:00 PM – 2:55 PM', 
            '3:00 PM – 4:55 PM'
        )
");

// Rejected reservations (order by submission)
$rejected = $conn->query("
    SELECT r.id, r.room AS room_name, r.date, r.time_slot, r.status, 
           r.student_name, r.student_no, u.email AS student_email, r.created_at
    FROM reservations r
    JOIN users u ON r.student_no = u.student_no
    WHERE r.status='rejected'
    ORDER BY r.created_at ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Reservations</title>
    <style>
        body, table, h2, th, td, button { font-family: Arial, Helvetica, sans-serif; }
        body { padding:40px; background:#f4f4f4; }
        h2 { color:#288a0f; margin-top:40px; }
        table { border-collapse:collapse; width:100%; background:white; margin-bottom:40px; }
        th, td { padding:10px; border:1px solid #ccc; text-align:center; }
        th { background:#288a0f; color:white; }
        button { padding:6px 12px; border:none; color:white; border-radius:4px; cursor:pointer; }
        .reject { background:#dc3545; }
        #logoutBtn { background:#288a0f; margin-bottom:20px; padding:8px 16px; color:white; cursor:pointer; border:none; border-radius:4px; }
        a { text-decoration:none; }
        .modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center; }
        .modal-content { background:white; padding:20px; border-radius:8px; text-align:center; }
        .modal-buttons button { padding:8px 16px; margin:5px; border:none; border-radius:5px; cursor:pointer; }
        #confirmLogout { background:#288a0f; color:white; }
        #cancelLogout { background:#ccc; color:#333; }
    </style>
</head>
<body>

<h2>Admin Reservation Approvals</h2>
<button id="logoutBtn">Logout</button>

<!-- Approved Reservations -->
<h2>Approved Reservations (Nearest Upcoming First)</h2>
<table>
<tr>
    <th>ID</th>
    <th>Student Name</th>
    <th>Student No</th>
    <th>Student Email</th>
    <th>Room</th>
    <th>Date</th>
    <th>Time</th>
    <th>Status</th>
    <th>Action</th>
</tr>
<?php while($row = $approved->fetch_assoc()): ?>
<tr>
    <td><?php echo htmlspecialchars($row['id']); ?></td>
    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
    <td><?php echo htmlspecialchars($row['student_no']); ?></td>
    <td><?php echo htmlspecialchars($row['student_email']); ?></td>
    <td><?php echo htmlspecialchars($row['room_name']); ?></td>
    <td><?php echo htmlspecialchars($row['date']); ?></td>
    <td><?php echo htmlspecialchars($row['time_slot']); ?></td>
    <td><?php echo ucfirst(htmlspecialchars($row['status'])); ?></td>
    <td><a href="?reject=<?php echo $row['id']; ?>"><button class="reject">Reject</button></a></td>
</tr>
<?php endwhile; ?>
</table>

<!-- Rejected Reservations -->
<h2>Rejected Reservations (Ordered by Submission)</h2>
<table>
<tr>
    <th>ID</th>
    <th>Student Name</th>
    <th>Student No</th>
    <th>Student Email</th>
    <th>Room</th>
    <th>Date</th>
    <th>Time</th>
    <th>Status</th>
    <th>Action</th>
</tr>
<?php while($row = $rejected->fetch_assoc()): ?>
<tr>
    <td><?php echo htmlspecialchars($row['id']); ?></td>
    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
    <td><?php echo htmlspecialchars($row['student_no']); ?></td>
    <td><?php echo htmlspecialchars($row['student_email']); ?></td>
    <td><?php echo htmlspecialchars($row['room_name']); ?></td>
    <td><?php echo htmlspecialchars($row['date']); ?></td>
    <td><?php echo htmlspecialchars($row['time_slot']); ?></td>
    <td><?php echo ucfirst(htmlspecialchars($row['status'])); ?></td>
    <td><span>—</span></td>
</tr>
<?php endwhile; ?>
</table>

<!-- Logout Modal -->
<div id="logoutModal" class="modal">
    <div class="modal-content">
        <h3>Confirm Logout</h3>
        <p>Are you sure you want to logout?</p>
        <div class="modal-buttons">
            <button id="cancelLogout">No</button>
            <button id="confirmLogout">Yes</button>
        </div>
    </div>
</div>

<script>
const logoutModal = document.getElementById("logoutModal");
const logoutBtn = document.getElementById("logoutBtn");
const cancelLogout = document.getElementById("cancelLogout");
const confirmLogout = document.getElementById("confirmLogout");

logoutBtn.addEventListener("click", () => { logoutModal.style.display = "flex"; });
cancelLogout.addEventListener("click", () => { logoutModal.style.display = "none"; });
confirmLogout.addEventListener("click", () => { window.location.href = "logout.php"; });

window.addEventListener("click", (event) => {
    if(event.target === logoutModal){ logoutModal.style.display = "none"; }
});
</script>

</body>
</html>