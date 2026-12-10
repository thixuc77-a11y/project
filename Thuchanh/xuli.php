<?php
require_once "Notification.php";

class EmailNotification implements Notification {
    public function send($msg) {
        echo "Gửi Email: " . $msg;
    }
}

class SMSNotification implements Notification {
    public function send($msg) {
        echo "Gửi SMS: " . $msg;
    }
}

$msg = $_POST['msg'];
$loai = $_POST['loai'];

if ($loai == "email") {
    $tb = new EmailNotification();
} else {
    $tb = new SMSNotification();
}

$tb->send($msg);
?>
