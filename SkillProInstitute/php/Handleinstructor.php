<?php
require_once('./conn.php');

if (isset($_GET['ID']) && isset($_GET['status'])) {
    $ID = mysqli_real_escape_string($conn, $_GET['ID']);
    $newStatus = ($_GET['status'] == '1') ? 1 : 0;

    // Update using the correct column name 'status'
    $query = "UPDATE instructor SET status = {$newStatus} WHERE ID = '{$ID}' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $redirectStatus = ($newStatus == 1) ? 'activated' : 'deactivated';
        header("Location: Manageinstructor.php?status={$redirectStatus}");
        exit();
    } else {
        echo "Error updating player: " . mysqli_error($conn);
    }
} else {
    header("Location: Manageinstructor.php?status=invalid");
    exit();
}
?>
