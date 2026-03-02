<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    $current_url = urlencode($_SERVER['REQUEST_URI']);
    header("Location: login.php?redirect=" . $current_url);
    exit();
}
require_once 'db_connect.php';

$user_id = $_SESSION['user_id'];
$event_id = isset($_GET['event_id']) ? intval($_GET['event_id']) : 0;
$success_msg = false;
$error_msg = "";

// Fetch Event Details
$stmt = $conn->prepare("SELECT title, reg_fee FROM events WHERE event_id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$event) {
    header("Location: view_events.php");
    exit();
}

// Handle Simulated Payment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_payment'])) {
    // Check if already registered
    $check = $conn->prepare("SELECT registration_id FROM registrations WHERE user_id = ? AND event_id = ?");
    $check->bind_param("ii", $user_id, $event_id);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $error_msg = "You are already registered for this event.";
    } else {
        $conn->begin_transaction();
        try {
            // 1. Insert into registrations
            $status = 'confirmed';
            $reg_stmt = $conn->prepare("INSERT INTO registrations (user_id, event_id, status) VALUES (?, ?, ?)");
            $reg_stmt->bind_param("iis", $user_id, $event_id, $status);
            $reg_stmt->execute();
            $registration_id = $conn->insert_id;

            // 2. Insert into payments (Simulated)
            $transaction_id = "TNX-" . strtoupper(bin2hex(random_bytes(6)));
            $amount = $event['reg_fee'];
            $method = "Demo UPI/Card";
            $p_status = "success";
            
            $pay_stmt = $conn->prepare("INSERT INTO payments (registration_id, amount, transaction_id, payment_method, payment_status) VALUES (?, ?, ?, ?, ?)");
            $pay_stmt->bind_param("idsss", $registration_id, $amount, $transaction_id, $method, $p_status);
            $pay_stmt->execute();

            $conn->commit();
            $success_msg = true;
        } catch (Exception $e) {
            $conn->rollback();
            $error_msg = "Payment failed: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Payment | Fest Nova</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #6e45e2;
            --secondary: #88d3ce;
            --bg: #0a0a12;
            --glass: rgba(255, 255, 255, 0.05);
            --border: rgba(255, 255, 255, 0.1);
            --text: #ffffff;
            --success: #2ed573;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }
        body {
            background-color: var(--bg);
            background: radial-gradient(circle at top right, #1a1a2e, #0a0a12);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .payment-card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 30px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.6s ease-out;
            text-align: center;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .checkout-header { margin-bottom: 30px; }
        .checkout-header i { font-size: 3rem; color: var(--primary); margin-bottom: 15px; }
        .checkout-header h2 { font-size: 1.8rem; letter-spacing: -0.5px; }

        .event-summary {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: left;
            border: 1px solid var(--border);
        }

        .summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .summary-row:last-child { margin-bottom: 0; padding-top: 15px; border-top: 1px solid var(--border); margin-top: 15px; }
        .label { color: rgba(255, 255, 255, 0.5); font-size: 0.9rem; }
        .value { font-weight: 600; font-size: 1rem; }
        .total-value { font-size: 1.5rem; color: var(--secondary); }

        .btn-pay {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 15px;
            background: linear-gradient(135deg, var(--primary), #a277ff);
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 10px 20px rgba(110, 69, 226, 0.3);
        }

        .btn-pay:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(110, 69, 226, 0.4); filter: brightness(1.1); }
        .btn-pay:active { transform: translateY(-1px); }

        .cancel-link { display: block; margin-top: 20px; color: rgba(255, 255, 255, 0.4); text-decoration: none; font-size: 0.9rem; transition: color 0.3s; }
        .cancel-link:hover { color: #ff4757; }

        /* Success State */
        .success-overlay {
            text-align: center;
            padding: 20px;
            animation: bounceIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); opacity: 1; }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); }
        }

        .check-icon {
            width: 80px;
            height: 80px;
            background: var(--success);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2.5rem;
            color: white;
            box-shadow: 0 0 30px rgba(46, 213, 115, 0.4);
        }

        .btn-done {
            background: var(--glass);
            border: 1px solid var(--border);
            color: white;
            padding: 12px 30px;
            border-radius: 12px;
            text-decoration: none;
            display: inline-block;
            margin-top: 30px;
            transition: all 0.3s;
        }

        .btn-done:hover { background: rgba(255,255,255,0.1); border-color: var(--secondary); }

        .alert-error {
            background: rgba(255, 71, 87, 0.1);
            color: #ff4757;
            border: 1px solid rgba(255, 71, 87, 0.2);
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="payment-card">
        <?php if (!$success_msg): ?>
            <div class="checkout-header">
                <i class="fa-solid fa-shield-halved"></i>
                <h2>Complete Registration</h2>
                <p style="color: rgba(255,255,255,0.4); font-size: 0.9rem; margin-top: 5px;">Secure Demo Checkout</p>
            </div>

            <?php if ($error_msg): ?>
                <div class="alert-error"><?php echo $error_msg; ?></div>
            <?php endif; ?>

            <div class="event-summary">
                <div class="summary-row">
                    <span class="label">Event Name</span>
                    <span class="value"><?php echo htmlspecialchars($event['title']); ?></span>
                </div>
                <div class="summary-row">
                    <span class="label">Date</span>
                    <span class="value">Upcoming Fest '24</span>
                </div>
                <div class="summary-row">
                    <span class="label">Registration Fee</span>
                    <span class="total-value">₹<?php echo number_format($event['reg_fee'], 2); ?></span>
                </div>
            </div>

            <form method="POST">
                <button type="submit" name="process_payment" class="btn-pay">
                    <i class="fa-solid fa-bolt"></i> Confirm & Pay
                </button>
            </form>

            <a href="view_events.php" class="cancel-link">Cancel and return</a>
        <?php else: ?>
            <div class="success-overlay">
                <div class="check-icon">
                    <i class="fa-solid fa-check"></i>
                </div>
                <h2 style="font-size: 2rem; margin-bottom: 10px;">Payment Successful!</h2>
                <p style="color: rgba(255,255,255,0.6); line-height: 1.6;">
                    Registration confirmed for <strong><?php echo htmlspecialchars($event['title']); ?></strong>.<br>
                    Your entry pass has been generated.
                </p>
                <div style="background: rgba(255,255,255,0.03); padding: 15px; border-radius: 10px; margin-top: 20px; font-size: 0.85rem; border: 1px dashed var(--border);">
                    Transaction ID: <span style="color: var(--secondary); font-family: monospace; font-weight: 600;"><?php echo $transaction_id; ?></span>
                </div>
                <a href="dashboard.php" class="btn-done">Go to Dashboard</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
