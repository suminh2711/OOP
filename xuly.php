<?php
interface Notification {
    public function sendNotification($message):void;
}

class EmailNotification implements Notification {
    public function sendNotification($message): void {
        echo "Bạn nhận thông báo từ: " . $message;
    }
}

class SMSNotification implements Notification {
    public function sendNotification($message): void {
        echo "Bạn nhận thông báo từ: " . $message;
    }
}

?>