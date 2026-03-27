<?php
$nameErr = $emailErr = $genderErr = $phoneErr = $websiteErr = $passErr = $termsErr = "";
$name = $email = $website = $comment = $gender = $phone = $password = $conf_password = "";
$submitted = false;
$attempt_count = 0;

if (isset($_POST["attempt_count"])) {
    $attempt_count = (int)$_POST["attempt_count"] + 1;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $submitted = true;


    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = test_input($_POST["name"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $nameErr = "Only letters and white space allowed";
        }
    }

   
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    
    if (empty($_POST["phone"])) {
        $phoneErr = "Phone number is required";
    } else {
        $phone = test_input($_POST["phone"]);
        if (!preg_match("/^[+]?[0-9 \-]{7,15}$/", $phone)) {
            $phoneErr = "Invalid phone format";
        }
    }

    
    if (!empty($_POST["website"])) {
        $website = test_input($_POST["website"]);
        if (!filter_var($website, FILTER_VALIDATE_URL)) {
            $websiteErr = "Invalid URL format";
            
        }
    }

   
    if (empty($_POST["password"]) || empty($_POST["conf_password"])) {
        $passErr = "Password fields cannot be empty";
    } else {
        $password = test_input($_POST["password"]);
        $conf_password = test_input($_POST["conf_password"]);
        if (strlen($password) < 8) {
            $passErr = "Password must be at least 8 characters";
        } elseif ($password !== $conf_password) {
            $passErr = "Passwords do not match";
        }
    }

    $comment = empty($_POST["comment"]) ? "" : test_input($_POST["comment"]);

    
    if (empty($_POST["gender"])) {
        $genderErr = "Gender is required";
    } else {
        $gender = test_input($_POST["gender"]);
    }

    
    if (!isset($_POST["terms"])) {
        $termsErr = "You must agree to the terms and conditions";
    }
}

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}


$formValid = $submitted && empty($nameErr) && empty($emailErr) && empty($genderErr) 
             && empty($phoneErr) && empty($websiteErr) && empty($passErr) && empty($termsErr);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern PHP Form - Lab Completed</title>
    <style>
        
        :root {
            --primary-color: #4f46e5; --primary-hover: #4338ca;
            --bg-color: #f9fafb; --card-bg: #ffffff;
            --text-main: #1f2937; --text-muted: #6b7280;
            --error-red: #ef4444; --success-green: #10b981;
            --border-color: #e5e7eb;
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-color); display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .form-container { background: var(--card-bg); padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        .field-row { margin-bottom: 20px; display: flex; flex-direction: column; }
        label { font-weight: 600; font-size: 0.875rem; margin-bottom: 6px; }
        input[type="text"], input[type="password"], textarea { width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; box-sizing: border-box; }
        .error { color: var(--error-red); font-size: 0.8rem; margin-top: 4px; }
        .radio-group { display: flex; gap: 15px; margin-top: 5px; }
        button { width: 100%; background-color: var(--primary-color); color: white; border: none; padding: 12px; border-radius: 6px; font-weight: 600; cursor: pointer; }
        .success-box { background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 20px; }
        .output-box { margin-top: 24px; padding: 16px; background: #f3f4f6; border-radius: 8px; border: 1px solid var(--border-color); }
        .attempt-tag { background: #e0e7ff; color: #3730a3; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; float: right; }
    </style>
</head>
<body>

<div class="form-container">
    <span class="attempt-tag">Submission attempt: <?= $attempt_count ?></span>
    <h2>Get in Touch</h2>
    <p style="color:var(--text-muted); font-size:0.875rem;">Fields with <span style="color:var(--error-red)">*</span> are required.</p>

    <?php if ($formValid): ?>
        <div class="success-box">Form submitted successfully!</div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>">
        <input type="hidden" name="attempt_count" value="<?= $attempt_count ?>">

        <div class="field-row">
            <label>Name <span style="color:var(--error-red)">*</span></label>
            <input type="text" name="name" value="<?= $name ?>">
            <span class="error"><?= $nameErr ?></span>
        </div>

        <div class="field-row">
            <label>E-mail <span style="color:var(--error-red)">*</span></label>
            <input type="text" name="email" value="<?= $email ?>">
            <span class="error"><?= $emailErr ?></span>
        </div>

        <div class="field-row">
            <label>Phone Number <span style="color:var(--error-red)">*</span></label>
            <input type="text" name="phone" placeholder="+1 123-456-7890" value="<?= $phone ?>">
            <span class="error"><?= $phoneErr ?></span>
        </div>

        <div class="field-row">
            <label>Website</label>
            <input type="text" name="website" value="<?= $website ?>">
            <span class="error"><?= $websiteErr ?></span>
        </div>

        <div class="field-row">
            <label>Password <span style="color:var(--error-red)">*</span></label>
            <input type="password" name="password">
        </div>
        <div class="field-row">
            <label>Confirm Password <span style="color:var(--error-red)">*</span></label>
            <input type="password" name="conf_password">
            <span class="error"><?= $passErr ?></span>
        </div>

        <div class="field-row">
            <label>Gender <span style="color:var(--error-red)">*</span></label>
            <div class="radio-group">
                <label><input type="radio" name="gender" value="Female" <?= ($gender == "Female") ? "checked" : "" ?>> Female</label>
                <label><input type="radio" name="gender" value="Male" <?= ($gender == "Male") ? "checked" : "" ?>> Male</label>
            </div>
            <span class="error"><?= $genderErr ?></span>
        </div>

        <div class="field-row">
            <label style="display:flex; align-items:center; font-weight:normal;">
                <input type="checkbox" name="terms" style="margin-right:10px;"> 
                I agree to the terms and conditions <span style="color:var(--error-red); margin-left:4px;">*</span>
            </label>
            <span class="error"><?= $termsErr ?></span>
        </div>

        <button type="submit">Send Message</button>
    </form>

    <div class="output-box">
        <?php if ($submitted && $formValid): ?>
            <h3>Your Input:</h3>
            <p><strong>Name:</strong> <?= $name ?></p>
            <p><strong>Email:</strong> <?= $email ?></p>
            <p><strong>Phone:</strong> <?= $phone ?></p>
            <p><strong>Gender:</strong> <?= $gender ?></p>
        <?php else: ?>
            <p style="margin:0; font-style: italic;">Results will appear here after a valid submission.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>