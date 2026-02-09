<?php $error = $error ?? ""; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <style>
  :root { --max: 920px; }
  * { box-sizing: border-box; }
  body {
    font-family: Arial, sans-serif;
    background: #f6f7fb;
    margin: 0;
    color: #111;
  }
  .container {
    max-width: var(--max);
    margin: 40px auto;
    padding: 0 16px;
  }
  .card {
    background: #fff;
    border: 1px solid #e7e7ee;
    border-radius: 12px;
    padding: 18px;
    box-shadow: 0 6px 18px rgba(0,0,0,.06);
  }
  .topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 14px;
  }
  .brand {
    font-weight: 700;
    letter-spacing: .2px;
  }
  .links a {
    text-decoration: none;
    color: #2f5cff;
    margin-left: 10px;
    font-weight: 600;
  }
  h2 { margin: 0 0 14px; }
  .muted { color: #555; font-size: 14px; }
  .error {
    background: #fff2f2;
    border: 1px solid #ffd0d0;
    color: #a40000;
    padding: 10px 12px;
    border-radius: 10px;
    margin: 10px 0 16px;
  }
  label { font-weight: 600; font-size: 14px; }
  input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d7d7df;
    border-radius: 10px;
    margin-top: 6px;
    outline: none;
    background: #fff;
  }
  input:focus { border-color: #2f5cff; }
  .row { margin-bottom: 14px; }
  .btn {
    border: 0;
    background: #2f5cff;
    color: #fff;
    padding: 10px 14px;
    border-radius: 10px;
    font-weight: 700;
    cursor: pointer;
  }
  .btn:hover { filter: brightness(.95); }
  .btn-danger { background: #d93838; }
  .btn-ghost {
    background: #eef2ff;
    color: #2f5cff;
    border: 1px solid #d7ddff;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 12px;
    border: 1px solid #e7e7ee;
    background: #fff;
  }
  th, td {
    padding: 12px 10px;
    border-bottom: 1px solid #eee;
    text-align: left;
  }
  th { background: #f2f4ff; font-size: 14px; }
  tr:last-child td { border-bottom: none; }
  .actions form { margin: 0; }
  .footer-note { margin-top: 12px; font-size: 13px; color: #666; }
</style>

</head>
<body>
  <div class="container">
    <div class="card">
      <h2>Add Student</h2>

    <p>
        <a href="index.php?action=students">Back to List</a>
        | <a href="index.php?action=logout">Logout</a>
    </p>

    <?php if ($error): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?action=createStudent">
        <div>
            <label>Student ID</label><br>
            <input type="text" name="student_id">
        </div>
        <br>
        <div>
            <label>Name</label><br>
            <input type="text" name="name">
        </div>
        <br>
        <div>
            <label>Email</label><br>
            <input type="email" name="email">
        </div>
        <br>
        <button class="btn" type="submit">Add</button>
    </form>
    </div>
  </div>
    
</body>
</html>
