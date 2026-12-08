
<?php
// PHP: Process registration
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    header("Content-Type: application/json");

    $name = trim($_POST["name"] ?? "");
    $usn = trim($_POST["usn"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $semester = trim($_POST["semester"] ?? "");
    $event = trim($_POST["event"] ?? "");

    if ($name == "" || $usn == "" || $email == "" ||
        $phone == "" || $department == "" ||
        $semester == "" || $event == "") {

        echo json_encode(["status" => "error",
                          "message" => "Please fill all fields."]);
        exit;
    }

    $file = "registrations.json";

    $data = file_exists($file)
        ? json_decode(file_get_contents($file), true)
        : [];

    if (!is_array($data)) {
        $data = [];
    }

    $student = [
        "name" => $name,
        "usn" => $usn,
        "email" => $email,
        "phone" => $phone,
        "department" => $department,
        "semester" => $semester,
        "event" => $event
    ];

    $data[] = $student;

    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

    echo json_encode(["status" => "success",
                      "message" => "Registration successful!"]);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>EventEase - College Events</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="header">
        <h1>EventEase</h1>
        <p>Discover. Participate. Celebrate.</p>
    </div>

    <div class="nav">
        <a href="#home">Home</a>
        <a href="#events">Events</a>
        <a href="#register">Register</a>
    </div>

    <div class="home" id="home">
        <h2>Welcome to EventEase</h2>
        <p>Register for exciting college events and showcase your talent!</p>
    </div>

    <div class="events" id="events">
        <h2>Upcoming Events</h2>

        <div class="event">
            <h3>CodeStorm 2026</h3>
            <p>Participate in an exciting coding competition.</p>
        </div>

        <div class="event">
            <h3>Tech Fest</h3>
            <p>Explore technology, innovation and creativity.</p>
        </div>

        <div class="event">
            <h3>Sports Day</h3>
            <p>Show your talent in exciting sports activities.</p>
        </div>
    </div>

    <div class="registration" id="register">
        <h2>Student Registration</h2>

        <form id="registrationForm">

            <label>Student Name</label>
            <input type="text" name="name" required>

            <label>USN</label>
            <input type="text" name="usn" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Phone Number</label>
            <input type="tel" name="phone" required>

            <label>Department</label>
            <select name="department" required>
                <option value="">Select Department</option>
                <option>CSE</option>
                <option>ISE</option>
                <option>ECE</option>
                <option>EEE</option>
                <option>MECH</option>
                <option>CIVIL</option>
            </select>

            <label>Semester</label>
            <select name="semester" required>
                <option value="">Select Semester</option>
                <option>1</option>
                <option>2</option>
                <option>3</option>
                <option>4</option>
                <option>5</option>
                <option>6</option>
                <option>7</option>
                <option>8</option>
            </select>

            <label>Select Event</label>
            <select name="event" required>
                <option value="">Select Event</option>
                <option>CodeStorm 2026</option>
                <option>Tech Fest</option>
                <option>Sports Day</option>
            </select>

            <button type="submit">Register Now</button>

        </form>

        <p id="result"></p>
    </div>

    <div class="footer">
        <p>© 2026 EventEase | College Event Registration</p>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>

</body>
</html>
