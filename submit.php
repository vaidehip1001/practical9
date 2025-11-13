<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Basic validation
    if (!empty($name) && !empty($email) && !empty($message)) {
        $data = "Name: $name | Email: $email | Message: $message" . PHP_EOL;
        $file = 'submissions.txt';

        // Write to file
        if (file_put_contents($file, $data, FILE_APPEND | LOCK_EX)) {
            echo "<h2>✅ Form submitted successfully!</h2>";
            echo "<p>Thank you, $name. Your data has been saved.</p>";
        } else {
            echo "<h2>❌ Error saving data. Try again later.</h2>";
        }
    } else {
        echo "<h2>⚠️ Please fill in all fields!</h2>";
    }
} else {
    echo "<h2>Invalid request method!</h2>";
}
?>