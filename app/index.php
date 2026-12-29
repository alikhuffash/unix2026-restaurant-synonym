<?php
require_once 'config.php';

$word = '';
$synonym = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $word = trim($_POST['word'] ?? '');

    if ($word === '') {
        $message = 'Please enter a word.';
    } else {
        $safe_word = mysqli_real_escape_string($conn, strtolower($word));
        $sql = "SELECT synonym FROM words WHERE word = '$safe_word' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $synonym = $row['synonym'];
        } else {
            $message = 'No synonym was found for this word.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Synonym Finder</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
        }
        .container {
            width: 90%;
            max-width: 650px;
            margin: 70px auto;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.12);
        }
        h1 { margin-top: 0; }
        p { line-height: 1.5; }
        input[type=text] {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin: 10px 0 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            padding: 12px 20px;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            border-radius: 6px;
            background: #e8f5e9;
        }
        .message {
            margin-top: 20px;
            padding: 15px;
            border-radius: 6px;
            background: #fff3cd;
        }
        .example {
            color: #555;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Restaurant Synonym Finder</h1>
        <p>Enter a restaurant-related word and the application will return its synonym from the database.</p>

        <form method="post" action="index.php">
            <label for="word">Word</label>
            <input type="text" id="word" name="word"
                   value="<?php echo htmlspecialchars($word); ?>"
                   placeholder="Example: tasty" required>
            <button type="submit">Find Synonym</button>
        </form>

        <p class="example">Try: tasty, delicious, cheap, expensive, fresh, good, friendly, clean.</p>

        <?php if ($synonym !== ''): ?>
            <div class="result">
                <strong>Synonym:</strong> <?php echo htmlspecialchars($synonym); ?>
            </div>
        <?php endif; ?>

        <?php if ($message !== ''): ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
