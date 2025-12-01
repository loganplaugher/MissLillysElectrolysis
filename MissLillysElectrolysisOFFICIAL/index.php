
<!DOCTYPE html>

<html>
<head>
<title>Miss Lilly's Electrolysis</title>
<link href="style.css" rel="stylesheet"/>
</head>
<body>
<?php include('nav.php'); ?>
<div class="centered-container"><img alt="Banner" class="small-image" src="banner.jpg"/><h1>Welcome to Miss Lilly's Electrolysis</h1><p>Professional electrolysis hair removal services. Submit your consultation request below to be added to the <a href="waitlist_status.php">waitlist.</a>.</p><form action="submit_request.php" method="POST">
<label>Name:</label><br/>
<input name="name" required="" type="text"/><br/>
<label>Email:</label><br/>
<input name="email" required="" type="email"/><br/>
<label>Phone:</label><br/>
<input name="phone" required="" type="text"/><br/>
<label>Message:</label><br/>
<textarea name="message" required=""></textarea><br/>
<input type="submit" value="Submit Request"/>
</form><p><a href="admin_login.php">Admin Login</a></p></div></body>


    <p style="text-align: center;">©Miss Lilly's Electrolysis 2025</p>


</html>