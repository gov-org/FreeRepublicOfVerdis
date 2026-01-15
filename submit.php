<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $to = "freerepublicofverdis.gov.org@email.com";
    $subject = "e Residency Application";

    $message = "
    Full Name: {$_POST['fullname']}
    Email: {$_POST['email']}
    Phone: {$_POST['phone']}
    Address: {$_POST['address']}

    Date of Birth: {$_POST['dob']}
    Nationality: {$_POST['nationality']}

    ID Type: {$_POST['id_type']}
    ID Number: {$_POST['id_number']}

    Reason: {$_POST['reason']}
    
what tier of the e Resident are you applying for: {$_POST[ 'what tier of the e Resident are you applying for' ]}

    Payment Method: {$_POST['payment_method']}
    Payment Reference: {$_POST['payment_ref']}
    ";

    $headers = "From: eresident Application <noreply@yourdomain.com>";

    if (mail($to, $subject, $message, $headers)) {
        echo "<h2>Application submitted successfully.</h2>";
    } else {
        echo "<h2>Submission failed. Please try again.</h2>";
    }
}
?>