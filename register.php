<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
require_once 'db_connect.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role']; // Only 'participant' or 'volunteer' allowed here
    $college_id = isset($_POST['college_id']) ? intval($_POST['college_id']) : null;
    $phone = trim($_POST['phone']);

    // Basic Validation
    if (empty($full_name) || empty($email) || empty($password) || empty($role) || empty($college_id)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($role === 'admin') {
        $error = "Unauthorized registration role.";
    }

    if (empty($error)) {
        // Check if email exists
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user
            $insert_stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role, college_id, phone) VALUES (?, ?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("ssssis", $full_name, $email, $hashed_password, $role, $college_id, $phone);
            
            if ($insert_stmt->execute()) {
                $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'login.php';
                header("Location: " . $redirect);
                exit();
            } else {
                $error = "Registration failed: " . $conn->error;
            }
            $insert_stmt->close();
        }
        $stmt->close();
    }
}

// Fetch colleges for dropdown
$colleges = $conn->query("SELECT college_id, name FROM colleges ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Fest Nova</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6e45e2;
            --secondary: #88d3ce;
            --glass: rgba(255, 255, 255, 0.05);
            --border: rgba(255, 255, 255, 0.1);
            --text: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background: radial-gradient(circle at top left, #1a1a2e, #16213e, #0f3460);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow-x: hidden;
        }

        .background-blobs {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            filter: blur(80px);
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            background: var(--primary);
            opacity: 0.4;
            animation: move 20s infinite alternate;
        }

        .blob1 { width: 400px; height: 400px; top: -100px; left: -100px; background: #6e45e2; }
        .blob2 { width: 300px; height: 300px; bottom: -50px; right: -50px; background: #88d3ce; animation-delay: -5s; }

        @keyframes move {
            from { transform: translate(0, 0) scale(1); }
            to { transform: translate(100px, 50px) scale(1.1); }
        }

        .card {
            background: var(--glass);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid var(--border);
            padding: 40px;
            border-radius: 24px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            color: var(--text);
            text-align: center;
            font-size: 2rem;
            margin-bottom: 8px;
            font-weight: 600;
        }

        p.subtitle {
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-group input, .input-group select {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--text);
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }

        .input-group label {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.4);
            pointer-events: none;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .input-group input:focus, .input-group select:focus {
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 0 0 0 4px rgba(110, 69, 226, 0.1);
        }

        .input-group input:focus + label,
        .input-group input:not(:placeholder-shown) + label {
            top: -10px;
            left: 12px;
            font-size: 0.8rem;
            color: var(--primary);
            background: #16213e;
            padding: 0 6px;
            border-radius: 4px;
        }

        select option {
            background: #16213e;
            color: white;
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), #a277ff);
            color: white;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 15px -3px rgba(110, 69, 226, 0.3);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(110, 69, 226, 0.4);
            filter: brightness(1.1);
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-align: center;
        }

        .alert-error { background: rgba(255, 71, 87, 0.1); color: #ff4757; border: 1px solid rgba(255, 71, 87, 0.2); }
        .alert-success { background: rgba(46, 213, 115, 0.1); color: #2ed573; border: 1px solid rgba(46, 213, 115, 0.2); }

        .footer-link {
            text-align: center;
            margin-top: 25px;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
        }

        .footer-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
        }

        .footer-link a:hover { text-decoration: underline; }

        /* Hide select placeholder label when value is selected */
        select:focus + label, select:valid + label {
            top: -10px;
            left: 12px;
            font-size: 0.8rem;
            color: var(--primary);
            background: #16213e;
            padding: 0 6px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="background-blobs">
        <div class="blob blob1"></div>
        <div class="blob blob2"></div>
    </div>

    <div class="card">
        <h2>Fest Nova</h2>
        <p class="subtitle">Create your account to join the fest</p>

        <?php if($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="input-group">
                <input type="text" name="full_name" id="full_name" value="<?php echo isset($full_name) ? htmlspecialchars($full_name) : ''; ?>" placeholder=" " required>
                <label for="full_name">Full Name</label>
            </div>

            <div class="input-group">
                <input type="email" name="email" id="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" placeholder=" " required>
                <label for="email">Email Address</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" id="password" placeholder=" " required>
                <label for="password">Password</label>
            </div>

            <div class="input-group">
                <input type="text" name="phone" id="phone" value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>" placeholder=" " required>
                <label for="phone">Phone Number</label>
            </div>

            <div class="input-group">
                <select name="role" id="role" required>
                    <option value="" disabled selected hidden>Select Role...</option>
                    <option value="participant">Participant</option>
                    <option value="volunteer">Volunteer</option>
                </select>
                <label for="role">Role</label>
            </div>

            <div class="input-group" id="college-group">
                <select name="college_id" id="college_id" required>
                    <option value="" disabled selected>Select College...</option>
                    <?php while($c = $colleges->fetch_assoc()): ?>
                        <option value="<?php echo $c['college_id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                    <?php endwhile; ?>
                </select>
                <label for="college_id">Affiliated College</label>
            </div>

            <button type="submit" class="btn">Register Now</button>
        </form>

        <div class="footer-link">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>
</body>
</html>
