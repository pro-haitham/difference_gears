<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = trim($_POST["message"]);

    // Set the recipient email address
    $recipient = "your_email@example.com"; // CHANGE THIS to your email address

    // Set the email subject
    $subject = "New Contact Form Submission from " . $name;

    // Build the email content
    $email_content = "Name: $name\n";
    $email_content .= "Email: $email\n\n";
    $email_content .= "Message:\n$message\n";

    // Build the email headers
    $email_headers = "From: $name <$email>";

    // Send the email
    if (mail($recipient, $subject, $email_content, $email_headers)) {
        // Redirect to a thank-you page after successful submission
        header("Location: thank_you.html");
        exit;
    } else {
        // Display an error message
        echo "Oops! Something went wrong, and we couldn't send your message.";
    }
} else {
    // If it's not a POST request, redirect back to the form
    header("Location: index.php");
    exit;
}
?>