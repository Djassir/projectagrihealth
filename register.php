<!DOCTYPE html>
<html>
<head>
<title>Create Account</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="register-box">

<h2>Create a new account</h2>

<form action="process_register.php" method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email address" required>

<input type="password" name="password" placeholder="Password" required>

<select name="role">

<option value="farmer">Farmer</option>
<option value="buyer">Buyer</option>

</select>

<button>Create Account</button>

</form>

<a href="index.php">Already have an account?</a>

</div>

</body>
</html>