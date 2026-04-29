<?php session_start(); $_SESSION['data'] = $_POST; ?>
<!DOCTYPE html>
<html>
<head><title>ID Verify</title></head>
<body>
<h2>ID Verification</h2>

<form method="POST" action="submit.php" enctype="multipart/form-data">

<p>ID Card</p>
<input type="file" name="id"><br><br>

<p>Selfie</p>
<input type="file" name="selfie"><br><br>

<p>Video</p>
<input type="file" name="video"><br><br>

<button type="submit">Submit</button>
</form>

</body>
</html>
