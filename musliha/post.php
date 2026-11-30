<html>
<body>
<form method="post" action="">
Name: <input name="name">
<button type="submit">Send</button>
</form>
<?php
$name = $_POST['name'] ?? 'Guest';
$age  = (int) ($_POST['age'] ?? 0); 
echo "Hello, " . htmlspecialchars($name);
?></body>
</html>
