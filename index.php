<!-- to call dbConfig.php to index.php -->
<?php require_once "Core/dbConfig.php"; // include the database connection file ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rock Concert Attendance System</title>
</head>
<body>

<!--TABLE DISPLAY -->
<h2>Attendees List</h2>
<table border="1">
<tr>
    <th>ID</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Gender</th>
    <th>Check-in Date</th>
    <th>Ticket Type</th>
</tr>

<?php
// grab all rows from the table dbobias
$stmtConcerts = $pdo->query("SELECT * FROM dbobias");

// loop through each row and show it in table
while ($row = $stmtConcerts->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['attendee_first_name']}</td>
            <td>{$row['attendee_last_name']}</td>
            <td>{$row['gender']}</td>
            <td>{$row['check_in_date']}</td>
            <td>{$row['ticket_type']}</td>
          </tr>";
}
?>
</table>

<!--FETCH_ALL demo -->
<h2>FETCH_ALL()</h2>
<div class="box">
<?php
// get all rows at once
$stmtUserTickets = $pdo->query("SELECT * FROM dbobias");

// store everything in an array
$allPurchases = $stmtUserTickets->fetchAll(PDO::FETCH_ASSOC);

// show the array like printed output
echo "<pre>";
print_r($allPurchases);
echo "</pre>";
?>
</div>

<!--FETCH demo -->
<h2>FETCH()</h2>
<div class="box">
<?php
// get just one row
$stmtFetch = $pdo->query("SELECT * FROM dbobias");

$singlePurchase = $stmtFetch->fetch(PDO::FETCH_ASSOC);

// show only one row
echo "<pre>";
print_r($singlePurchase);
echo "</pre>";
?>
</div>

<!--INSERT demo -->
<h2>INSERT DEMO</h2>
<div class="box">
<?php
// insert a new attendee into the table
$sql = "INSERT INTO dbobias 
(attendee_first_name, attendee_last_name, gender, check_in_date, ticket_type) 
VALUES ('John', 'Doe', 'Male', '2026-04-06', 'VIP')";

$stmtInsert = $pdo->query($sql);

// show success or fail message
echo $stmtInsert 
    ? "✅ Record inserted successfully!" 
    : "❌ Insert failed.";
?>
</div>

<!--DELETE demo -->
<h2>DELETE DEMO</h2>
<div class="box">
<?php
// delete the row with id = 1
$sqlDelete = "DELETE FROM dbobias WHERE id = 1";

$stmtDelete = $pdo->query($sqlDelete);

// show success or fail message
echo $stmtDelete 
    ? "❌ Record deleted successfully!" 
    : "Failed to delete.";
?>
</div>

<!--UPDATE demo -->
<h2>UPDATE DEMO</h2>
<div class="box">
<?php
// update info for the row with id = 2
$sqlUpdate = "UPDATE dbobias 
SET attendee_first_name = 'Jane',
    attendee_last_name = 'Smith',
    gender = 'Female',
    check_in_date = '2026-04-07',
    ticket_type = 'Regular'
WHERE id = 2";

$stmtUpdate = $pdo->query($sqlUpdate);

// show success or fail message
echo $stmtUpdate 
    ? "✏️ Record updated successfully!" 
    : "Failed to update.";
?>
</div>

<!--HTML TABLE RENDER simpler version -->
<h2>HTML TABLE RENDER</h2>
<div class="box">

<table style="width:100%;" border="1">
<tr>
    <th>ID</th>
    <th>First Name</th>
    <th>Last Name</th>
</tr>

<?php
// get all users again to show a simpler table
$stmtUsers = $pdo->query("SELECT * FROM dbobias");

while ($row = $stmtUsers->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['attendee_first_name']}</td>
            <td>{$row['attendee_last_name']}</td>
          </tr>";
}
?>
</table>

</div>

</body>
</html>