<!-- <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = htmlspecialchars($_POST["name"]);
  $email = htmlspecialchars($_POST["email"]);
  $message = htmlspecialchars($_POST["message"]);

  $to = "yohann.falana.pro@hotmail.com";
  $subject = "Get in touch with FALANA Yohann";
  $body = "Name : $name\n Email : $email\n Message : $message";
  $headers = "From : $email";

  if (mail($to, $subject, $body, $headers)) {
    echo "Sent.";
  } else {
    echo "Something went wrong.";
  }
}
?> -->