<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
</head>
<body>
    <h2>Register Professional</h2>
    <form action="insert.php" method="post">
        <input type="text" name="first_name" placeholder="First Name" required><br><br>
        <input type="text" name="last_name" placeholder="Last Name" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="text" name="specialization" placeholder="Specialization" required><br><br>
        <input type="number" name="years_experience" placeholder="Years of Experience" required><br><br>
        <input type="text" name="preferred_language" placeholder="Preferred Language"><br><br>
        <button type="submit" name="submit">Register</button>
    </form>
</body>
</html>