<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$email = $_SESSION['email'];
$student_no = $_SESSION['student_no'];
$room = isset($_GET['room']) ? $_GET['room'] : "—";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reserve Room</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<a href="rooms.php" class="back-btn">← Back to Rooms</a>

<main class="reservation-main">
<div class="form-summary-wrapper">

<form id="reservationForm" method="POST" action="submit_reservation.php">

<h2>Reserve Room</h2>

<input type="hidden" name="room" value="<?php echo htmlspecialchars($room); ?>">
<input type="hidden" name="student_no" value="<?php echo $student_no; ?>">
<input type="hidden" name="email" value="<?php echo $email; ?>">

<label for="studentName">Student Name</label>
<input type="text" id="studentName" name="student_name" required>

<label for="dateInput">Date</label>
<input type="date" id="dateInput" name="date" required>

<label for="timeInput">Time Slot</label>
<select id="timeInput" name="time_slot" required>
<option value="">Select Time Slot</option>
<option value="8:00 AM – 9:55 AM">8:00 AM – 9:55 AM</option>
<option value="10:00 AM – 11:55 AM">10:00 AM – 11:55 AM</option>
<option value="1:00 PM – 2:55 PM">1:00 PM – 2:55 AM</option>
<option value="3:00 PM – 4:55 PM">3:00 PM – 4:55 PM</option>
</select>

<div id="errorMsg"></div>

<button type="submit">Reserve</button>

</form>

<div id="summaryBox">
<h3>📌 Reservation Summary</h3>
<p><strong>Email:</strong> <?php echo $email; ?></p>
<p><strong>Student No:</strong> <?php echo $student_no; ?></p>
<p><strong>Room:</strong> <?php echo htmlspecialchars($room); ?></p>
<p><strong>Name:</strong> <span id="summaryName">—</span></p>
<p><strong>Date:</strong> <span id="summaryDate">—</span></p>
<p><strong>Time:</strong> <span id="summaryTime">—</span></p>
</div>

</div>
</main>

<!-- Confirm Reservation Modal -->
<div id="confirmModal" class="modal">
  <div class="modal-content">
    <h3>Confirm Reservation?</h3>

    <div class="modal-buttons">
      <button type="button" id="confirmNo">No</button>
      <button type="button" id="confirmYes">Yes</button>
    </div>

  </div>
</div>

<!-- Slot Taken Modal -->
<div id="takenModal" class="modal">
  <div class="modal-content">
    <h3>This schedule for this room is already taken.</h3>

    <div class="modal-buttons">
      <button type="button" id="takenOk">OK</button>
    </div>

  </div>
</div>

<script src="js/reserve.js?ver=4"></script>

<script>

// Show "slot taken" modal if URL has error
const urlParams = new URLSearchParams(window.location.search);

if(urlParams.get("error") === "slot_taken"){
    const takenModal = document.getElementById("takenModal");
    takenModal.style.display = "flex";
}

// Close taken modal
document.getElementById("takenOk").onclick = function(){
    document.getElementById("takenModal").style.display = "none";
}

</script>

</body>
</html>