<?php
// 1. DATABASE CONNECTION
$host = "localhost";
$user = "root";
$pass = "";
$db   = "school_db";

$conn = new mysqli($host, $user, $pass, $db);

// 2. REGISTRY LOGIC
$message = "";
if (isset($_POST['register'])) {
    $name   = $conn->real_escape_string($_POST['full_name']);
    $email  = $conn->real_escape_string($_POST['email']);
    $course = $conn->real_escape_string($_POST['course']);

    $sql = "INSERT INTO students (full_name, email, course) VALUES ('$name', '$email', '$course')";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='alert success'><b>Registry Updated:</b> $name successfully added to $course.</div>";
    } else {
        $message = "<div class='alert error'><b>Registry Error:</b> " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Course Registry</title>
    <style>
        :root {
            --emerald: #10b981;
            --emerald-dark: #059669;
            --slate-800: #1e293b;
            --slate-50: #f8fafc;
            --border: #e2e8f0;
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background-color: var(--slate-50);
            color: var(--slate-800);
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* --- HEADER & FOOTER --- */
        header {
            background: white;
            border-bottom: 2px solid var(--emerald);
            padding: 1rem 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 { 
            margin: 0; 
            font-size: 1.25rem; 
            color: var(--slate-800);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        header span { color: var(--emerald); font-weight: bold; }

        footer {
            background: white;
            border-top: 1px solid var(--border);
            padding: 1.5rem;
            text-align: center;
            font-size: 0.85rem;
            color: #64748b;
            margin-top: auto;
        }

        /* --- MAIN LAYOUT --- */
        .registry-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 30px;
        }

        @media (max-width: 900px) {
            .registry-container { grid-template-columns: 1fr; }
        }

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        h2 { font-size: 1.1rem; margin-top: 0; margin-bottom: 20px; color: var(--slate-800); }

        /* --- FORM --- */
        .field { margin-bottom: 16px; }
        label { display: block; font-size: 0.8rem; font-weight: 700; margin-bottom: 6px; color: #475569; }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 4px;
            font-size: 0.95rem;
            box-sizing: border-box;
        }
        input:focus { border-color: var(--emerald); outline: none; }

        .btn-reg {
            width: 100%;
            padding: 12px;
            background: var(--emerald);
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-reg:hover { background: var(--emerald-dark); }

        /* --- TABLE --- */
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; border-bottom: 2px solid var(--slate-50); color: #64748b; font-size: 0.75rem; text-transform: uppercase; }
        td { padding: 12px; border-bottom: 1px solid var(--slate-50); font-size: 0.9rem; }
        .badge {
            background: #ecfdf5;
            color: #065f46;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* --- ALERTS --- */
        .alert { padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 0.85rem; }
        .success { background: #d1fae5; color: #065f46; }
        .error { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

<header>
    <h1>Course <span>Registry</span></h1>
    <div>Admin Mode</div>
</header>

<div class="registry-container">
    
    <div class="card">
        <h2>Add to Registry</h2>
        <?php echo $message; ?>
        
        <form method="POST">
            <div class="field">
                <label>STUDENT FULL NAME</label>
                <input type="text" name="full_name" placeholder="Enter name..." required>
            </div>
            <div class="field">
                <label>OFFICIAL EMAIL</label>
                <input type="email" name="email" placeholder="email@institution.edu" required>
            </div>
            <div class="field">
                <label>DEPARTMENT / COURSE</label>
                <select name="course" required>
                    <option value="Data Science">Data Science</option>
                    <option value="Cyber Security">Cyber Security</option>
                    <option value="Economics">Economics</option>
                    <option value="Applied Physics">Applied Physics</option>
                </select>
            </div>
            <button type="submit" name="register" class="btn-reg">Finalize Registration</button>
        </form>
    </div>

    <div class="card">
        <h2>Registered Students Listing</h2>
        <table>
            <thead>
                <tr>
                    <th>Student Details</th>
                    <th>Course Registry</th>
                    <th>Enrollment</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM students ORDER BY id DESC LIMIT 10");

                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $raw_date = isset($row['reg_date']) ? $row['reg_date'] : null;
                        $formatted_date = ($raw_date) ? date('d M Y', strtotime($raw_date)) : "Pending";

                        echo "<tr>";
                        echo "<td><strong>" . htmlspecialchars($row['full_name']) . "</strong><br><small style='color:#94a3b8'>" . htmlspecialchars($row['email']) . "</small></td>";
                        echo "<td><span class='badge'>" . htmlspecialchars($row['course']) . "</span></td>";
                        echo "<td>" . $formatted_date . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' style='text-align:center; padding:40px; color:#94a3b8;'>The registry is currently empty.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</div>

<footer>
    Official Academic Registry System &copy; 2026. Data secured via MySQL.
</footer>

</body>
</html>
<?php $conn->close(); ?>