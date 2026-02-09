<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
    <style>
  * { box-sizing: border-box; }

  body {
    font-family: Arial, sans-serif;
    background: #f4f6fb;
    margin: 0;
  }

  .container {
    max-width: 900px;
    margin: 40px auto;
    padding: 0 16px;
  }

  .topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
  }

  .brand {
    font-size: 20px;
    font-weight: bold;
  }

  .links a {
    margin-left: 10px;
    text-decoration: none;
    color: #2563eb;
    font-weight: 600;
  }

  .card {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 12px;
  }

  th, td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: left;
  }

  th {
    background: #eef2ff;
  }

  .btn {
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
  }

  .btn-danger {
    background: #dc2626;
    color: #fff;
  }

  .btn-danger:hover {
    background: #b91c1c;
  }
</style>

</head>
<body>
    <div class="container">
    <div class="topbar">
      <div class="brand">Student Info Management</div>
      <div class="links">
        <a href="index.php?action=createStudent">Add Student</a>
        <a href="index.php?action=logout">Logout</a>
      </div>
    </div>

    <div class="card">
      <h2>Student List</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Student ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $students->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row["student_id"]); ?></td>
                <td><?php echo htmlspecialchars($row["name"]); ?></td>
                <td><?php echo htmlspecialchars($row["email"]); ?></td>
                <td>
                    <form method="POST" action="index.php?action=deleteStudent" style="margin:0;">
                        <input type="hidden" name="id" value="<?php echo (int)$row["id"]; ?>">
                        <button class="btn btn-danger" type="submit" onclick="return confirm('Delete this student?');">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
    </div>
  </div>
    
</body>
</html>
