<?php
session_start();
$data = $_SESSION['data'];

$dir = "upload/images/";

$id = $dir . $_FILES['id']['name'];
$selfie = $dir . $_FILES['selfie']['name'];
$video = $dir . $_FILES['video']['name'];

move_uploaded_file($_FILES['id']['tmp_name'],$id);
move_uploaded_file($_FILES['selfie']['tmp_name'],$selfie);
move_uploaded_file($_FILES['video']['tmp_name'],$video);

$message = "NEW APPLICATION\n";
$message .= "Name: ".$data['fullname']."\n";
$message .= "Email: ".$data['email']."\n";
$message .= "Phone: ".$data['phone']."\n";
$message .= "Income: ".$data['income']."\n\n";
$message .= "ID: $id\nSelfie: $selfie\nVideo: $video";

/*
IMPORTANT:
mail() may not work on all servers.
For guaranteed delivery use Gmail SMTP (PHPMailer).
*/

mail("amyngoc774@gmail.com","Application",$message);

echo "Submitted successfully";
?>
