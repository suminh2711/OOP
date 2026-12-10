<?php
    include "xuLy.php";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $message = $_POST['name'];
        if ($message == "email") {
            $notification = new EmailNotification();
        } elseif ($message == "sms") {
            $notification = new SMSNotification();
        } else {
            echo "Vui lòng nhập 'email' hoặc 'sms' để gửi thông báo.";
            exit;
        }
        $notification->sendNotification($message);


    }
?>