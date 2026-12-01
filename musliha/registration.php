<?php
if(isset($_POST['submit']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $age = trim($_POST['age']);
    $phone = trim($_POST['phone']);

    $gender = $_POST['gender'] ?? '';
    $course = $_POST['course'];
    $hobby = $_POST['hobby'] ?? [];
    $address = trim($_POST['address']);
    $dob = $_POST['dob'];

    
    if(!preg_match("/^[a-zA-Z ]+$/", $name))
    {
        echo "Enter a valid name<br>";
    }

   
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        echo "Enter a valid email<br>";
    }

    
    elseif(strlen($password) < 6)
    {
        echo "Password must contain at least 6 characters<br>";
    }

    
    elseif($age < 18 || $age > 100)
    {
        echo "Enter a valid age<br>";
    }
    
    elseif(!preg_match("/^[0-9]{10}$/", $phone))
    {
        echo "Enter a valid number<br>";
    }

    
    elseif(empty($gender))
    {
        echo "Select your gender<br>";
    }

    
    elseif(empty($address))
    {
        echo "Enter your address<br>";
    }

    
    elseif(empty($dob))
    {
        echo "Select your date of birth<br>";
    }

    else
    {
        echo "Registration Successful!";
    }
}
?>

<h2>Student Registration Form</h2>

<form method="POST">

<label>Name:</label>
<input type="text" name="name">
<br><br>

<label>Email:</label>
<input type="email" name="email">
<br><br>

<label>Password:</label>
<input type="password" name="password">
<br><br>

<label>Age:</label>
<input type="number" name="age">
<br><br>

<label>phone:</label>
<input type="number" name="phone">
<br><br>


<label>Gender:</label>
<input type="radio" name="gender" value="male">Male
<input type="radio" name="gender" value="female">Female
<br><br>

<label>Course:</label>
<select name="course">
<option>MCA</option>
<option>MBA</option>
<option>M.TECH</option>
</select>
<br><br>

<label>Hobbies:</label>
<input type="checkbox" name="hobby[]" value="scrolling">Scrolling
<input type="checkbox" name="hobby[]" value="sports">Sports
<input type="checkbox" name="hobby[]" value="music">Music
<br><br>

<label>Address:</label>
<textarea name="address" rows="4" cols="30"></textarea>
<br><br>

<label>Date of birth:</label>
<input type="date" name="dob">
<br><br>

<input type="submit" name="submit" value="Register">
<input type="reset" value="Clear">

</form>
