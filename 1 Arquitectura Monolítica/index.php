<?php
// index.php — todo en un solo archivo/proyecto (arquitectura monolítica)

class BlogApp {
    // Simulación en memoria (sin BD real)
    private array $posts = [
        ['id' => 1, 'title' => 'Primer post', 'body' => 'Contenido inicial.', 'status' => 'published'],
        ['id' => 2, 'title' => 'Borrador',     'body' => 'Aún no publicado.',  'status' => 'draft'],
    ];
    private int $nextId = 3;

    // UI: renderiza HTML/texto
    public function render(array $posts): void {
        if (empty($posts)) {
            echo "  (sin posts publicados)\n";
            return;
        }
        foreach ($posts as $post) {
            echo "  <h2>{$post['title']}</h2>\n";
        }
    }

    // Lógica de negocio
    public function getPublishedPosts(): array {
        return array_values(
            array_filter($this->posts, fn($p) => $p['status'] === 'published')
        );
    }

    public function createPost(string $title, string $body): bool {
        $trimmedTitle = trim($title);
        if (empty($trimmedTitle)) {
            throw new Exception("Error de validación: El título no puede estar vacío.");
        }
        if (strlen($trimmedTitle) > 100) {
            throw new Exception("Error de validación: El título debe tener menos de 100 caracteres.");
        }

        $this->posts[] = [
            'id'     => $this->nextId++,
            'title'  => $trimmedTitle,
            'body'   => $body,
            'status' => 'published',
        ];
        return true;
    }

    public function deletePost(int $id): bool {
        foreach ($this->posts as $index => $post) {
            if ($post['id'] === $id) {
                unset($this->posts[$index]);
                $this->posts = array_values($this->posts);
                return true;
            }
        }
        return false;
    }
}

$app = new BlogApp();

try {
    echo "Posts publicados iniciales:\n";
    $app->render($app->getPublishedPosts());

    echo "\nCreando nuevo post...\n";
    $app->createPost("Mi nuevo post en Laravel 12", "Contenido del post...");

    echo "Eliminando post con ID 1...\n";
    $app->deletePost(1);

    echo "\nPosts publicados tras los cambios:\n";
    $app->render($app->getPublishedPosts());

    // Validación: título vacío
    echo "\nIntentando crear post con título vacío...\n";
    $app->createPost("", "Sin título");

} catch (Exception $e) {
    echo "Se produjo un error: " . $e->getMessage() . "\n";
}
