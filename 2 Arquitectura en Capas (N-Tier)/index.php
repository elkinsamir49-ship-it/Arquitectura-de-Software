<?php
// 1. Capa de Dominio
class Product {
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly float $price
    ) {}
}

// 2. Capa de Infraestructura
class ProductRepository {
    private array $storage = []; // Simulación en memoria (sin BD real)

    public function findAll(): array {
        return $this->storage;
    }

    public function save(Product $product): bool {
        $this->storage[$product->id] = $product;
        return true;
    }
}

// 3. Capa de Aplicación
class CreateProductUseCase {
    public function __construct(private ProductRepository $repo) {}

    public function execute(int $id, string $name, float $price): Product {
        if ($price <= 0) {
            throw new InvalidArgumentException("Error de validación: El precio del producto debe ser mayor a 0.");
        }

        $product = new Product($id, $name, $price);
        $this->repo->save($product);

        return $product;
    }
}

// 4. Capa de Presentación
class ProductController {
    private ProductRepository $repository;

    public function __construct() {
        $this->repository = new ProductRepository();
    }

    public function store(array $data): array {
        $useCase = new CreateProductUseCase($this->repository);
        $product = $useCase->execute(
            (int)$data['id'],
            (string)$data['name'],
            (float)$data['price']
        );
        return [
            'status' => 'success',
            'data'   => [
                'id'    => $product->id,
                'name'  => $product->name,
                'price' => $product->price
            ]
        ];
    }

    public function index(): array {
        $products = $this->repository->findAll();
        return array_map(fn(Product $p) => [
            'id'    => $p->id,
            'name'  => $p->name,
            'price' => $p->price
        ], $products);
    }
}

// --- Punto de entrada ---
$controller = new ProductController();

try {
    $result1 = $controller->store(['id' => 1, 'name' => 'Laptop',   'price' => 999.99]);
    $result2 = $controller->store(['id' => 2, 'name' => 'Monitor',  'price' => 349.50]);
    $result3 = $controller->store(['id' => 3, 'name' => 'Teclado',  'price' => 49.99]);

    echo "Productos creados:\n";
    foreach ([$result1, $result2, $result3] as $r) {
        echo "  [{$r['status']}] ID {$r['data']['id']}: {$r['data']['name']} - \${$r['data']['price']}\n";
    }

    echo "\nListado de productos:\n";
    foreach ($controller->index() as $p) {
        echo "  ID {$p['id']}: {$p['name']} - \${$p['price']}\n";
    }

    // Validación: precio inválido
    $controller->store(['id' => 4, 'name' => 'Gratis', 'price' => -10.0]);

} catch (InvalidArgumentException $e) {
    echo "\n" . $e->getMessage() . "\n";
}