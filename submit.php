<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars($_POST["name"] ?? "");
    $email = htmlspecialchars($_POST["email"] ?? "");
    $number = htmlspecialchars($_POST["number"] ?? "");
    $message = htmlspecialchars($_POST["message"] ?? "");

    // Save to a file (append mode)
    $entry = date('Y-m-d H:i:s') . " | Name: $name | Email: $email | Number: $number | Message: $message\n";
    file_put_contents("C:\Users\admin\Downloads\Mubarak\contacts.txt", $entry, FILE_APPEND);

    // Optionally, you can send an email here as well
    // mail('your@email.com', 'New Contact Form Submission', $entry);

    echo "<h2>Thank you for contacting us!</h2><p>We have received your message.</p><a href='index.html'>Back to Home</a>";
} else {
    header("Location: index.html");
    exit();
}
?>