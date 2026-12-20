
<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

$fields = [
    "name" => "Full Name",
    "usn" => "USN / Registration Number",
    "email" => "Email Address",
    "phone" => "Contact Number",
    "college" => "College Name",
    "department" => "Department",
    "semester" => "Current Semester",
    "cgpa" => "CGPA",
    "interest" => "Area of Interest",
    "purpose" => "Application Purpose",
    "skills" => "Technical Skills",
    "reason" => "Reason for Application"
];

$data = [];

foreach ($fields as $key => $label) {
    $data[$key] = clean($_POST[$key] ?? "");

    if ($data[$key] === "") {
        die("Please complete all fields. Go back and try again.");
    }
}

if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^[0-9]{10}$/', $data["phone"]) ||
    !is_numeric($data["cgpa"]) ||
    $data["cgpa"] < 0 || $data["cgpa"] > 10) {
    die("Invalid application details.");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Application Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Application Submitted!</h1>
    <p>Your academic application details are shown below.</p>

    <?php foreach ($fields as $key => $label) { ?>

        <p style="text-align:left; padding:10px;
                  background:#f3f4f6; border-radius:6px;">
            <strong><?php echo $label; ?>:</strong>
            <?php echo nl2br($data[$key]); ?>
        </p>

    <?php } ?>

    <button onclick="window.print()">Print Application</button>

    <button onclick="window.location.href='index.php'">
        Back to Application
    </button>

</div>

</body>
</html>
