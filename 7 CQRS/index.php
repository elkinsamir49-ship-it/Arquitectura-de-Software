<?php

class CommandBus {
    private array $handlers = [];

    public function register(string $commandClass, callable $handler): void {
        $this->handlers[$commandClass] = $handler;
    }

    public function dispatch(object $command) {
        $commandClass = get_class($command);

        if (!isset($this->handlers[$commandClass])) {
            throw new Exception("Error: No hay un handler registrado para el comando " . $commandClass);
        }

        return $this->handlers[$commandClass]($command);
    }
}

class CreateProductCommand {
    public function __construct(
        public readonly string $name,
        public readonly float $price
    ) {}
}

class UpdateProductCommand {
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly float $price
    ) {}
}

$bus = new CommandBus();

$createHandler = function(CreateProductCommand $cmd): void {
    echo " [COMMAND] Producto creado: {$cmd->name} ($ {$cmd->price})\n";
};

$updateHandler = function(UpdateProductCommand $cmd): void {
    echo " [COMMAND] Producto actualizado ID {$cmd->id}: Nuevo nombre '{$cmd->name}', Nuevo precio $ {$cmd->price}\n";
};

$bus->register(CreateProductCommand::class, $createHandler);
$bus->register(UpdateProductCommand::class, $updateHandler);

$bus->dispatch(new CreateProductCommand('Teclado', 49.99));
$bus->dispatch(new UpdateProductCommand('prod_abc123', 'Teclado Mecánico', 59.99));