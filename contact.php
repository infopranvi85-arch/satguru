
<?php




if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get the form fields and remove whitespace.
    $name = strip_tags(trim($_POST["name"]));
     $name = str_replace(array("\r","\n"),array(" "," "),$name);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $phone = trim($_POST["phone"]);
	 $message = trim($_POST["message"]);

    if ( empty($name) OR empty($message )OR empty($phone) OR !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Oops! There was a problem with your message. Please check that all fields are filled in.";
        exit;
		
    }

    $recipient = "satguruadvertising7@gmail.com";
    $subject = "Enquiry from $name";
    $email_content = "Name: $name\n";
    $email_content .= "Email: $email\n\n";
	$email_content .= "Email: $phone\n\n";
    $email_content .= "Message:\n$message\n";
    $email_headers = "From: Enquiry <info@satguruads.in>";

    if (mail($recipient, $subject, $email_content, $email_headers)) {
        echo "Thank You! Your message has been sent.";
    } else {
        echo "Oops! Something went wrong and we couldn't send your message.";
    }

} 
else {
    echo "There was a problem with your submission, please try again.";
}

//						error_reporting(1);
//						error_reporting(E_ALL);
//						$email = $_POST['email'];
//						$name = $_POST['name'];
//						$subject = $_POST['subject'];
//						$message = $_POST['message'];
//						
//
//						$to = "ashahighflyersinfotech@gmail.com";		
//						$subject = "ronakandthinkers";
//						$headers = "From:info@modelcraft.co.in <info@modelcraft.co.in>";
//						$message = "USER INFO\n";
//						$message .= "\nemail: " . $_POST['email'];
//						$message .= "\nname: " . $_POST['name'];	
//						$message .= "\nsubject: " . $_POST['subject'];						
//						$message .= "\nmessage: " . $_POST['message'];
//						
//						
//						$sentOk = mail($to,$subject,$message,$headers);
//						
//						//mail("ashahighflyersinfotech@gmail.com","Hi","how r u","sdfsf");
//						//header("Location: contact.html");
//

header("Location: Contact.html");						
?>
