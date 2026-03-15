<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

// Include database connection
include "db.php";

// Process reservation
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $room = $_POST['room'];
    $student_no = $_POST['student_no'];
    $student_name = $_POST['student_name'];
    $date = $_POST['date'];
    $time_slot = $_POST['time_slot'];

    // FIRST: Check if the slot is already reserved
    $check_stmt = $conn->prepare("
        SELECT id FROM reservations
        WHERE room = ? AND date = ? AND time_slot = ? AND status = 'approved'
    ");
    $check_stmt->bind_param("sss", $room, $date, $time_slot);
    $check_stmt->execute();
    $check_stmt->store_result();

    // If a reservation already exists
    if ($check_stmt->num_rows > 0) {

        $check_stmt->close();

        // Redirect with error message
        header("Location: reserve.php?room=" . urlencode($room) . "&error=slot_taken");
exit;

    }

    $check_stmt->close();

    // SECOND: Insert reservation (auto-approved)
    $stmt = $conn->prepare("
        INSERT INTO reservations (room, student_no, student_name, date, time_slot, status, created_at)
        VALUES (?, ?, ?, ?, ?, 'approved', NOW())
    ");

    $stmt->bind_param("sssss", $room, $student_no, $student_name, $date, $time_slot);

    if ($stmt->execute()) {

        // Success
        header("Location: rooms.php?success=1");
        exit;

    } else {

        echo "Error: " . $stmt->error;

    }

    $stmt->close();
}

$conn->close();
?>