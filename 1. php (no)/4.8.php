<!DOCTYPE HTML>
<html>
<head>
    <style>
        .error {color: #FF0000;}
    </style>
</head>
<body>

<?php
// Inisialisasi variabel error dan input
$nameErr = $emailErr = $genderErr = $websiteErr = $commentErr = "";
$name = $email = $gender = $comment = $website = "";

// Fungsi membersihkan input
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Validasi setelah submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validasi Nama
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = test_input($_POST["name"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $nameErr = "Only letters and white space allowed";
        }
    }

    // Validasi Email
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    // Validasi Website harus diawali dengan www.
    if (!empty($_POST["website"])) {
        $website = test_input($_POST["website"]);
        if (!preg_match("/^www\.[a-z0-9\-]+\.[a-z]{2,6}$/i", $website)) {
            $websiteErr = "Website must start with www. and be a valid domain (e.g. www.example.com)";
        }
    }

    // Validasi Komentar minimal 10 karakter jika diisi
    if (!empty($_POST["comment"])) {
        $comment = test_input($_POST["comment"]);
        if (strlen($comment) < 10) {
            $commentErr = "Comment must be at least 10 characters";
        }
    }

    // Validasi Gender
    if (empty($_POST["gender"])) {
        $genderErr = "Gender is required";
    } else {
        $gender = test_input($_POST["gender"]);
    }
}
?>

<h2>PHP Form Validation Example</h2>
<p><span class="error">* required field</span></p>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    Name: <input type="text" name="name" value="<?php echo $name; ?>">
    <span class="error">* <?php echo $nameErr; ?></span>
    <br><br>

    E-mail: <input type="text" name="email" value="<?php echo $email; ?>">
    <span class="error">* <?php echo $emailErr; ?></span>
    <br><br>

    Website: <input type="text" name="website" value="<?php echo $website; ?>">
    <span class="error"><?php echo $websiteErr; ?></span>
    <br><br>

    Comment: <textarea name="comment" rows="5" cols="40"><?php echo $comment; ?></textarea>
    <span class="error"><?php echo $commentErr; ?></span>
    <br><br>

    Gender:
    <input type="radio" name="gender" value="female" <?php if ($gender == "female") echo "checked";?>> Female
    <input type="radio" name="gender" value="male" <?php if ($gender == "male") echo "checked";?>> Male
    <span class="error">* <?php echo $genderErr; ?></span>
    <br><br>

    <input type="submit" name="submit" value="Submit">
</form>

<?php
// Tampilkan input jika semua data valid
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    empty($nameErr) && empty($emailErr) && empty($websiteErr) &&
    empty($genderErr) && empty($commentErr)) {
    echo "<h2>Your Input:</h2>";
    echo "Name: " . $name . "<br>";
    echo "Email: " . $email . "<br>";
    echo "Website: " . $website . "<br>";
    echo "Comment: " . $comment . "<br>";
    echo "Gender: " . $gender . "<br>";
}
?>

</body>
</html>