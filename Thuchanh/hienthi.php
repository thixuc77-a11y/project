<?php
interface Notification {
    public function send(msg: string): void;
}

class EmailNotification implements Notification {
    public function send(msg: string): void {
        echo "Gửi email thông báo: " . $msg . "<br>";
    }
}

class SMSNotification implements Notification {
    public function send(msg: string): void {
        echo "Gửi tin nhắn SMS thông báo: " . $msg . "<br>";
    }
}

