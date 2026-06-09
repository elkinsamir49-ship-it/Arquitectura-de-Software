<?php

class EventBus {
    private array $listeners = [];

    public function subscribe(string $event, callable $handler): void {
        $this->listeners[$event][] = $handler;
    }

    public function publish(string $event, array $payload): void {
        foreach ($this->listeners[$event] ?? [] as $handler) {
            $handler($payload);
        }
    }

    public function unsubscribe(string $event, callable $handler): void {
        if (!isset($this->listeners[$event])) {
            return;
        }

        foreach ($this->listeners[$event] as $index => $registeredHandler) {
            if ($registeredHandler === $handler) {
                unset($this->listeners[$event][$index]);
            }
        }

        $this->listeners[$event] = array_values($this->listeners[$event]);
    }

    public function subscribeOnce(string $event, callable $handler): void {
        $wrapper = function(array $payload) use ($event, $handler, &$wrapper) {
            $this->unsubscribe($event, $wrapper);
            $handler($payload);
        };

        $this->subscribe($event, $wrapper);
    }
}

$bus = new EventBus();

$welcomeEmailListener = function(array $user) {
    echo " Email: {$user['email']}\n";
};

$dbProfileListener = function(array $user) {
    echo " DB: {$user['name']} (ID: {$user['id']})\n";
};

$analyticsListener = function(array $user) {
    echo " Analytics: ID {$user['id']}\n";
};

$bus->subscribe('user.registered', $welcomeEmailListener);
$bus->subscribe('user.registered', $dbProfileListener);
$bus->subscribe('user.registered', $analyticsListener);

$discountCouponListener = function(array $user) {
    echo " Cupón: {$user['name']}\n";
};
$bus->subscribeOnce('user.registered', $discountCouponListener);

$bus->publish('user.registered', [
    'id'    => 101,
    'email' => 'elkin@example.com',
    'name'  => 'Elkin'
]);

$bus->unsubscribe('user.registered', $analyticsListener);

$bus->publish('user.registered', [
    'id'    => 102,
    'email' => 'juan@example.com',
    'name'  => 'Juan'
]);