<?php
session_start();
if (empty($_SESSION['faculty_email'])) { header('Location: ../login/login.php'); exit; }

require_once __DIR__ . '/../../backend/db.php';

$loggedInEmail = $_SESSION['student_email'];
if($loggedInEmail == 'admin@gmail.com') {
    $sql = "SELECT q.PID,q.FirstName, q.LastName, q.Email, q.Queries 
            FROM Query q"; 
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
}
  else {
// Only fetch queries where SEmail matches logged-in faculty's email
$sql = "SELECT q.PID,q.FirstName, q.LastName, q.Email, q.Queries 
        FROM Query q 
        WHERE q.SEmail = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $loggedInEmail);
$stmt->execute();
$result = $stmt->get_result();
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Feedback Table</title>
  <link rel="stylesheet" href="index.css">

</head>
<body>
  <div class="container">
    <h2>Feedback Records</h2>
    <div class="table-wrapper">
      <table>
        <thead>
              <tr>
                <th>PID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email Address</th>
                <th>Feedback</th>
                <th>Respond</th>
              </tr>
             </thead>
        <?php
          if($result->num_rows > 0) {
            while($row = $result->fetch_assoc()){
        ?>
            
            <tbody>
                <tr>
                  <td><?php echo $row["PID"]; ?></td>
                  <td><?php echo $row["FirstName"]; ?></td>
                  <td><?php echo $row["LastName"]; ?></td>
                  <td><?php echo $row["Email"]; ?></td>
                  <td class="feedback"><?php echo $row["Queries"]; ?></td>
                  <td class="feedback"><a href="feedback.php?Email=<?php echo $row["PID"]; ?>">Respond</a></td>
                </tr>
              </tbody>
              <?php
            }
            ?>
            </table>
            <?php
          } else {
            echo "<p>No feedback records found.</p>";
          }
          $conn->close();
        ?>
          </div>
        </div>
      </body>
</html>