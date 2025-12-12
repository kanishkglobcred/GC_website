<?php
if(isset($_POST['submit'])){

    //$to = "product@globcred.org";
    $to = "carindam23@gmail.com";
    $subject = $_POST['subject'];
    $message = "
    <h3>New Form Submission</h3>
    <p><strong>Name:</strong> ".$_POST['name']."</p>
    <p><strong>Email:</strong> ".$_POST['email']."</p>
    <p><strong>Phone:</strong> ".$_POST['phone']."</p>
    <p><strong>Message:</strong><br> ".$_POST['message']."</p>
    ";

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type:text/html;charset=UTF-8\r\n";
    $headers .= "From: ".$_POST['email']."\r\n";

    if(!empty($_FILES['attachment']['name'])){
        $file = $_FILES['attachment'];
        $file_tmp = $file['tmp_name'];
        $file_name = $file['name'];
        $file_size = $file['size'];
        $file_type = $file['type'];
        
        $content = chunk_split(base64_encode(file_get_contents($file_tmp)));
        $boundary = md5(time());

        $headers = "From: ".$_POST['email']."\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: multipart/mixed; boundary=\"".$boundary."\"\r\n";

        $body = "--".$boundary."\r\n";
        $body .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
        $body .= $message."\r\n";
        
        $body .= "--".$boundary."\r\n";
        $body .= "Content-Type: ".$file_type."; name=\"".$file_name."\"\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n";
        $body .= "Content-Disposition: attachment; filename=\"".$file_name."\"\r\n\r\n";
        $body .= $content."\r\n";
        $body .= "--".$boundary."--";

        mail($to, $subject, $body, $headers);
    } else {
        mail($to, $subject, $message, $headers);
    }

    echo "success";
}
?>
