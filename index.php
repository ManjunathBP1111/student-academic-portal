
<!DOCTYPE html>
<html>
<head>
    <title>Student Academic Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Student Academic Portal</h1>
    <p>Academic Opportunity Application Form</p>

    <form action="process.php" method="POST" id="applicationForm">

        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>USN / Registration Number</label>
        <input type="text" name="usn" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Contact Number</label>
        <input type="tel" name="phone" pattern="[0-9]{10}" required>

        <label>College Name</label>
        <input type="text" name="college" required>

        <label>Department</label>
        <select name="department" required>
            <option value="">Select Department</option>
            <option>Computer Science</option>
            <option>Information Science</option>
            <option>Electronics</option>
            <option>Mechanical</option>
            <option>Civil</option>
            <option>Commerce</option>
        </select>

        <label>Current Semester</label>
        <select name="semester" required>
            <option value="">Select Semester</option>
            <option>1st Semester</option>
            <option>2nd Semester</option>
            <option>3rd Semester</option>
            <option>4th Semester</option>
            <option>5th Semester</option>
            <option>6th Semester</option>
            <option>7th Semester</option>
            <option>8th Semester</option>
        </select>

        <label>Current CGPA</label>
        <input type="number" name="cgpa" min="0"
               max="10" step="0.01" required>

        <label>Area of Interest</label>
        <select name="interest" required>
            <option value="">Select Interest</option>
            <option>Web Development</option>
            <option>Artificial Intelligence</option>
            <option>Data Science</option>
            <option>Cloud Computing</option>
            <option>Cyber Security</option>
        </select>

        <label>Application Purpose</label>
        <select name="purpose" required>
            <option value="">Select Purpose</option>
            <option>Internship</option>
            <option>Academic Project</option>
            <option>Certification Course</option>
            <option>Higher Studies</option>
        </select>

        <label>Technical Skills</label>
        <textarea name="skills" placeholder="Enter your skills"
                  required></textarea>

        <label>Reason for Application</label>
        <textarea name="reason" placeholder="Explain your interest"
                  required></textarea>

        <button type="submit">Submit Application</button>

    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

</body>
</html>
