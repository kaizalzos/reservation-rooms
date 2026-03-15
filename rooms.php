<?php
session_start();
include("db.php");

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$email = $_SESSION['email'];
$student_no = $_SESSION['student_no'];
$student_name = isset($_SESSION['student_name']) ? $_SESSION['student_name'] : $email;

// Handle reservation cancellation / deletion
if (isset($_GET['cancel'])) {
    $id = intval($_GET['cancel']);
    $stmt = $conn->prepare("DELETE FROM reservations WHERE id=? AND student_no=?");
    $stmt->bind_param("is", $id, $student_no);
    $stmt->execute();
    header("Location: rooms.php");
    exit;
}

// Fetch user's reservations
$stmt = $conn->prepare("
SELECT id, room, student_name, student_no, date, time_slot, status 
FROM reservations 
WHERE student_no=?
ORDER BY date
");
$stmt->bind_param("s", $student_no);
$stmt->execute();
$result = $stmt->get_result();

$reservations = [];
while ($row = $result->fetch_assoc()) {
    $reservations[] = $row;
}

// Count upcoming reservations
$upcoming_count = count($reservations);

// Define rooms
$rooms = [
    ['name' => 'Room 1', 'capacity' => 20],
    ['name' => 'Room 2', 'capacity' => 5],
    ['name' => 'Room 3', 'capacity' => 5],
    ['name' => 'Room 4', 'capacity' => 5],
    ['name' => 'Room 5', 'capacity' => 5],
    ['name' => 'Room 6', 'capacity' => 5],
    ['name' => 'Room 7', 'capacity' => 5],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home | FORUM</title>
<link rel="stylesheet" href="css/style.css">
<style>
/* Success message */
.success-msg {
    background-color:white;
    color:green;
    font-size:20px;
    text-align:center;
    padding:20px;
    margin:40px auto;
    width:fit-content;
    border-radius:8px;
    border:1px solid green;
}

/* Maximum reservations message */
.max-msg {
    background-color:#ffdddd;
    color:#a00;
    font-size:18px;
    text-align:center;
    padding:15px;
    margin:20px auto;
    width:fit-content;
    border-radius:8px;
    border:1px solid #a00;
}

/* Modals */
.modal {
    display: none;
    position: fixed;
    top:0; left:0;
    width:100%;
    height:100%;
    background-color: rgba(0,0,0,0.5);
    justify-content: center;
    align-items: center;
}
.modal-content {
    background:white;
    padding:20px;
    border-radius:8px;
    text-align:center;
}
.modal-buttons button {
    padding:8px 16px;
    margin:5px;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
#confirmLogout, #confirmCancelBtn { background:#288a0f; color:white; }
#cancelLogout, #cancelCancelBtn { background:#ccc; color:#333; }

/* Disabled rooms */
.room-card.disabled {
    pointer-events: none;
    opacity: 0.5;
}
</style>
</head>
<body>

<header>
  <h1>FORUM</h1>
  <button id="logoutBtn">Logout</button>
</header>

<main>

<!-- Success message after reservation -->
<?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
<div class="success-msg">
    Reservation successful!
</div>
<?php endif; ?>

<!-- My Upcoming Reservations -->
<section class="white-section">
  <h2>My Upcoming Reservations</h2>

  <table id="myReservations">
    <thead>
      <tr>
        <th>Room</th>
        <th>Student Name</th>
        <th>Student No</th>
        <th>Date</th>
        <th>Time Slot</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php if(count($reservations) > 0): ?>
        <?php foreach($reservations as $r): ?>
        <tr>
            <td><?php echo htmlspecialchars($r['room']); ?></td>
            <td><?php echo htmlspecialchars($r['student_name']); ?></td>
            <td><?php echo htmlspecialchars($r['student_no']); ?></td>
            <td><?php echo htmlspecialchars($r['date']); ?></td>
            <td><?php echo htmlspecialchars($r['time_slot']); ?></td>
            <td><?php echo ucfirst(htmlspecialchars($r['status'])); ?></td>
            <td>
                <?php if($r['status'] === 'pending' || $r['status'] === 'approved'): ?>
                    <button onclick="confirmCancel('<?php echo $r['id']; ?>')">Cancel</button>
                <?php elseif($r['status'] === 'rejected'): ?>
                    <button onclick="confirmCancel('<?php echo $r['id']; ?>')">Delete</button>
                <?php else: ?>
                    <span>—</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="7" style="text-align:center;">No upcoming reservations.</td>
        </tr>
    <?php endif; ?>
    </tbody>
  </table>
</section>

<!-- Available Rooms Section -->
<section class="white-section">
  <h2>Available Discussion Rooms</h2>

  <?php if($upcoming_count >= 2): ?>
    <div class="max-msg">Maximum reservations per student is 2. You cannot reserve more rooms.</div>
  <?php endif; ?>

  <div class="rooms-container">
    <?php foreach($rooms as $room): ?>
        <div class="room-card <?php echo ($upcoming_count >= 2) ? 'disabled' : ''; ?>" 
             <?php echo ($upcoming_count < 2) ? "onclick=\"window.location.href='reserve.php?room=".urlencode($room['name'])."';\"" : ''; ?>>
            <h3><?php echo htmlspecialchars($room['name']); ?></h3>
            <p>Capacity: <?php echo $room['capacity']; ?></p>
        </div>
    <?php endforeach; ?>
  </div>
</section>

</main>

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

<!-- Cancel/Delete Reservation Modal -->
<div id="cancelModal" class="modal">
  <div class="modal-content">
    <h3>Confirm Action</h3>
    <p>Are you sure you want to proceed?</p>
    <div class="modal-buttons">
      <button id="cancelCancelBtn">No</button>
      <button id="confirmCancelBtn">Yes</button>
    </div>
  </div>
</div>

<script>
const logoutModal = document.getElementById("logoutModal");
const cancelModal = document.getElementById("cancelModal");
const confirmLogout = document.getElementById("confirmLogout");
const logoutBtn = document.getElementById("logoutBtn");
const cancelLogout = document.getElementById("cancelLogout");
const confirmCancelBtn = document.getElementById("confirmCancelBtn");
const cancelCancelBtn = document.getElementById("cancelCancelBtn");

let reservationToCancel = null;

// Logout modal
logoutBtn.addEventListener("click", () => {
    logoutModal.style.display = "flex";
});
cancelLogout.addEventListener("click", () => {
    logoutModal.style.display = "none";
});
confirmLogout.addEventListener("click", () => {
    window.location.href = "logout.php";
});

// Cancel/Delete reservation modal
function confirmCancel(id){
    reservationToCancel = id;
    cancelModal.style.display = "flex";
}

confirmCancelBtn.addEventListener("click", () => {
    if(reservationToCancel){
        window.location.href = `rooms.php?cancel=${reservationToCancel}`;
    }
});

cancelCancelBtn.addEventListener("click", () => {
    reservationToCancel = null;
    cancelModal.style.display = "none";
});

// Close modals if clicking outside
window.addEventListener("click", (event) => {
    if(event.target === logoutModal) logoutModal.style.display = "none";
    if(event.target === cancelModal) cancelModal.style.display = "none";
});
</script>

</body>
</html>