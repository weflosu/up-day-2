<?php
trait Formatter {
    public static $uppercase = true;

    public function format($text)
    {
        $formatted = "[" . date("d.m.Y H:i") . "] " . $text;
        return self::$uppercase ? mb_strtoupper($formatted) : $formatted;
    }
}

interface Notifiable {
    public function send($message);
    public function getChannel();
}

abstract class Notification implements Notifiable {
    use Formatter;

    protected $recipient;

    public function __construct($recipient) {
        $this->recipient = $recipient;
    }

    public function log($message) {
        $channel = $this->getChannel();
        $logMessage = "Канал: {$channel} | Получатель: {$this->recipient} | Текст: {$message}";
        echo $this->format($logMessage) . "<br>";
    }
    abstract public function send($message);
}

class EmailNotification extends Notification {
    public function getChannel()
    {
        return "Email";
    }

    public function send($message)
    {
        echo "Письмо отправлено на {$this->recipient}: {$message}" . "<br>";
    }
}
class SmsNotification extends Notification {
    public function getChannel()
    {
        return "SMS";
    }

    public function send($message)
    {
        echo "SMS отправлено на номер {$this->recipient}: {$message}" . "<br>";
    }
}
class PushNotification extends Notification {
    public function getChannel()
    {
        return "Push";
    }

    public function send($message)
    {
        echo "Push-уведомление отправлено устройству {$this->recipient}: {$message}" . "<br>";
    }
}

function notifyAll(array $channels, $message) {
    foreach ($channels as $channel) {
        $channel->send($message);
        $channel->log($message);
        echo "<br>";
    }
}


$message = "Завтра переносится пара по информатике";
$notifications = [
    new EmailNotification("eva@chrt.ru"),
    new SmsNotification("+88005553535"),
    new PushNotification("Device_ID_3400")
];

echo "Рассылка" . "<br>";
notifyAll($notifications, $message);