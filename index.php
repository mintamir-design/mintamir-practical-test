<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Registration Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f4f7;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    form {
      background-color: #ffffff;
      padding: 25px 40px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      width: 350px;
      text-align: center;
    }

    h2 {
      color: #2c3e50;
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
      color: #34495e;
      text-align: left;
    }

    input[type="text"], input[type="number"], select {
      width: 100%;
      padding: 8px 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    button, .view-btn {
      width: 100%;
      padding: 10px;
      background-color: #27ae60;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
      text-decoration: none;
      display: inline-block;
      margin-top: 5px;
    }

    button:hover, .view-btn:hover {
      background-color: #219150;
    }

    input:focus, select:focus {
      border-color: #27ae60;
      outline: none;
    }
  </style>
</head>
<body>
  <form action="insert.php" method="POST">
    <h2>Student Registration</h2>

    <label>Student Name:</label>
    <input type="text" name="student_name" required>

    <label>Academic Year:</label>
    <input type="number" name="academic_year" min="1" required>

    <label>Department:</label>
    <select name="department" required>
      <option value="">--Select Department--</option>
      <option value="IT">IT</option>
      <option value="Solar">Solar</option>
      <option value="Videography">Videography</option>
      <option value="Music">Music</option>
    </select>

    <label>Phone Number:</label>
    <input type="text" name="phone_number" required>

    <label>Address:</label>
    <input type="text" name="address" required>

    <button type="submit">Register Student</button>
    <a class="view-btn" href="display.php">View Students</a>
  </form>
</body>
</html>

