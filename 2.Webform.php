<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interest Calculator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }
        button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .simple-btn {
            background-color: #4CAF50;
            color: white;
        }
        .simple-btn:hover {
            background-color: #45a049;
        }
        .compound-btn {
            background-color: #2196F3;
            color: white;
        }
        .compound-btn:hover {
            background-color: #1976D2;
        }
        .clear-btn {
            background-color: #f44336;
            color: white;
        }
        .clear-btn:hover {
            background-color: #da190b;
        }
        .result {
            background-color: #e8f5e8;
            border: 1px solid #4CAF50;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .result h3 {
            margin-top: 0;
            color: #2e7d32;
        }
        .result p {
            margin: 10px 0;
            font-size: 18px;
            font-weight: bold;
        }
        .error {
            background-color: #ffebee;
            border: 1px solid #f44336;
            color: #c62828;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Interest Calculator</h1>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="principal">Principal Amount ($):</label>
                <input type="number" id="principal" name="principal" step="0.01" min="0" 
                       value="<?php echo isset($_POST['principal']) ? htmlspecialchars($_POST['principal']) : ''; ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="rate">Annual Interest Rate (%):</label>
                <input type="number" id="rate" name="rate" step="0.01" min="0" max="100"
                       value="<?php echo isset($_POST['rate']) ? htmlspecialchars($_POST['rate']) : ''; ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="time">Time (Years):</label>
                <input type="number" id="time" name="time" step="0.1" min="0" 
                       value="<?php echo isset($_POST['time']) ? htmlspecialchars($_POST['time']) : ''; ?>" 
                       required>
            </div>
            
            <div class="button-group">
                <button type="submit" name="calculate_type" value="simple" class="simple-btn">Calculate Simple Interest</button>
                <button type="submit" name="calculate_type" value="compound" class="compound-btn">Calculate Compound Interest</button>
                <button type="reset" class="clear-btn">Clear</button>
            </div>
        </form>

        <?php
        // Simple Interest Formula: A = P(1 + rt)
        // Compound Interest Formula: A = P(1 + r/n)^(nt)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $principal = floatval($_POST['principal']);
            $rate = floatval($_POST['rate']) / 100; // Convert percentage to decimal
            $time = floatval($_POST['time']);
            $calculate_type = $_POST['calculate_type'] ?? '';

            // Validation
            $errors = [];
            if ($principal <= 0) $errors[] = "Principal must be greater than 0";
            if ($rate <= 0) $errors[] = "Interest rate must be greater than 0";
            if ($time <= 0) $errors[] = "Time must be greater than 0";

            if (empty($errors) && !empty($calculate_type)) {
                if ($calculate_type === 'simple') {
                    // Simple Interest Calculation
                    $simple_interest = $principal * $rate * $time;
                    $total_amount = $principal + $simple_interest;
                    
                    echo '<div class="result">';
                    echo '<h3>Simple Interest Calculation</h3>';
                    echo '<p>Principal: $' . number_format($principal, 2) . '</p>';
                    echo '<p>Rate: ' . number_format($_POST['rate'], 2) . '%</p>';
                    echo '<p>Time: ' . number_format($time, 2) . ' years</p>';
                    echo '<p>Simple Interest: $' . number_format($simple_interest, 2) . '</p>';
                    echo '<p><strong>Total Amount: $' . number_format($total_amount, 2) . '</strong></p>';
                    echo '</div>';
                } 
                elseif ($calculate_type === 'compound') {
                    // Compound Interest Calculation (annually compounded)
                    $total_amount = $principal * pow((1 + $rate), $time);
                    $compound_interest = $total_amount - $principal;
                    
                    echo '<div class="result">';
                    echo '<h3>Compound Interest Calculation (Annually Compounded)</h3>';
                    echo '<p>Principal: $' . number_format($principal, 2) . '</p>';
                    echo '<p>Rate: ' . number_format($_POST['rate'], 2) . '%</p>';
                    echo '<p>Time: ' . number_format($time, 2) . ' years</p>';
                    echo '<p>Compound Interest: $' . number_format($compound_interest, 2) . '</p>';
                    echo '<p><strong>Total Amount: $' . number_format($total_amount, 2) . '</strong></p>';
                    echo '</div>';
                }
            } else {
                // Display errors
                if (!empty($errors)) {
                    echo '<div class="error">';
                    echo '<h3>Validation Errors:</h3>';
                    echo '<ul>';
                    foreach ($errors as $error) {
                        echo '<li>' . $error . '</li>';
                    }
                    echo '</ul>';
                    echo '</div>';
                }
            }
        }
        ?>
    </div>
</body>
</html>