<?php
session_start();
$pid = val($_POST["Pid"]);
$email = val($_POST["email"]);
$upassword = val($_POST["password"]);
  function val($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
  }

require_once __DIR__ . '/../../backend/db.php';

if (!$email || !$upassword) {
    die("Missing fields");
}
if($pid)
    {
        $sql = "SELECT * FROM Student WHERE PID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $pid);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            // Compare password
            if ($email == $user['Email'] && $pid == $user['PID'] && $upassword == $user['SPassword']) {
                echo "Login successful! Welcome " . $user['Email'];
                if($user['Department'] == "Computer Science"){
                    $_SESSION['student_email'] = $user['Email'];
                     $_SESSION['student_committee'] = trim($user['Committee'] ?? '');
                    header("Location: ../Student-Department-1/index.php?semail=" . urlencode($user['Email']));
                    echo '<meta http-equiv="refresh" content="5;url=../Student-Department-1/index.php">';
                }
                else if($user['Department'] == "MECH"){
                    $_SESSION['student_email'] = $user['Email'];
                    header("Location: ../Student-Department-2/index.php?semail=" . urlencode($user['Email']));
                    echo '<meta http-equiv="refresh" content="5;url=../Student-Department-2/index.php">';
                }
            }else {
                    echo "Wrong password!";
                    echo '<meta http-equiv="refresh" content="5;url=./login.php">';
    }
}    
    }
    else{
$sql = "SELECT * FROM Users WHERE Email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    // Compare password
    if ($email == $user['Email'] && $upassword == $user['APassword']) {
         $_SESSION['faculty_email'] = $user['Email'];
        header("Location: ../Admin/index.php?semail=" . urlencode($user['Email']));
        echo "Login successful! Welcome " . $user['Email'];
        echo '<meta http-equiv="refresh" content="5;url=../Admin/index.php">';
        exit();
    } else {
        echo "Wrong password!";
        echo '<meta http-equiv="refresh" content="5;url=./login.php">';
        exit();
    }
}

$sql = "SELECT * FROM Faculty WHERE Email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    // Compare password
    if ($email == $user['Email'] && $upassword == $user['UPassword']) {
                echo "Login successful! Welcome " . $user['Email'];
                if($user['Department'] == "Computer Science"){
                    $_SESSION['student_email'] = $user['Email'];
                     $_SESSION['student_committee'] = trim($user['Committee'] ?? '');
                    header("Location: ../Faculty-Department-1/index.php?semail=" . urlencode($user['Email']));
                    echo '<meta http-equiv="refresh" content="5;url=../Faculty-Department-1/index.php">';
                }
                else if($user['Department'] == "MECH"){
                    $_SESSION['student_email'] = $user['Email'];
                    header("Location: ../Faculty-Department-2/index.php?semail=" . urlencode($user['Email']));
                    echo '<meta http-equiv="refresh" content="5;url=../Faculty-Department-2/index.php">';
                }
            }else {
                    echo "Wrong password!";
                    echo '<meta http-equiv="refresh" content="5;url=./login.php">';
    }
} else{
    echo "No user found with that email!";
    echo '<meta http-equiv="refresh" content="5;url=../Home/index.php">';
}
    }
$stmt->close();
$conn->close();
?>


