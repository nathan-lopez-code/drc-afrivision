<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form fields and remove whitespace.
    $name = strip_tags(trim($_POST["name"]));
    $name = str_replace(array("\r", "\n"), array(" ", " "), $name);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = trim($_POST["message"]);


    $recipient = "infosdrcafrivision@gmail.com";

    // Build the email content.
    $email_content = "Name $name\n";
    $email_content .= "Email \n$message\n";
    $email_content .= "Message \n$message\n";

    // Build the email headers.
    $email_headers = "From: $name <$email>";

    // Send the email.
    if (mail($recipient, $email_content, $email_headers)) {
        // Set a 200 (okay) response code.
        http_response_code(200);
        echo "Merci pour votre message !.";
    } else {
        // Set a 500 (internal server error) response code.
        http_response_code(500);
        echo "Oups, une erreur est survenue !";
    }

} else {
    // Not a POST request, set a 403 (forbidden) response code.
    http_response_code(403);
    echo "Une erreur est survenue, Reessayez !";
}