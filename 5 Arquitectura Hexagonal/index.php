<?php

interface NotificationPort {
    public function send(string $to, string $message): void;
}

class EmailNotification implements NotificationPort {
    public function send(string $to, string $message): void {
        echo "[EMAIL] Enviado a: {$to} | Mensaje: {$message}\n";
    }
}

class SmsNotification implements NotificationPort {
    public function send(string $to, string $message): void {
        echo " [SMS] Enviado a: {$to} | Mensaje: {$message}\n";
    }
}

class NullNotification implements NotificationPort {
    public function send(string $to, string $message): void {
    }
}

class SendWelcomeUseCase {
    public function __construct(private NotificationPort $notification) {}

    public function execute(string $to, string $name): void {
        $message = "¡Bienvenido, {$name}! Gracias por registrarte.";
        $this->notification->send($to, $message);
    }
}

$useCaseEmail = new SendWelcomeUseCase(new EmailNotification());
$useCaseEmail->execute("usuario@correo.com", "Elkin");

$useCaseSms = new SendWelcomeUseCase(new SmsNotification());
$useCaseSms->execute("+573000000000", "Elkin");

$useCaseNull = new SendWelcomeUseCase(new NullNotification());
$useCaseNull->execute("test@correo.com", "Test");