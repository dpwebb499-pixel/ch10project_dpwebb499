<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

</head>
<body>
    <h1>Building a dynamic form with php</h1>
    <p>Dylan webb</p>
    <p>date: <?php echo date("Y-m-d"); ?></p>

<h1>My PHP form</h1> 	
		<form action='name_reflector.php' method="post">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required><br>
            <label for="email">Email:</label>
  			<input type="email" id="email" name="email" required><br>
            <label for="message">Message:</label>
            <textarea id="message" name="message" required></textarea><br>
  			<input type="submit" value="Submit">
            
		</form>
</body>
</html>