<?php
declare(strict_types=1);

/** Memetakan nama perintah CLI ke handler controller. */
final class Router
{
    /** @var array<string, callable> */
    private array $routes = [];

    public function add(string $command, callable $handler): void
    {
        $this->routes[$command] = $handler;
    }

    /** @param string[] $argv */
    public function dispatch(array $argv): int
    {
        $command = $argv[1] ?? 'help';
        if ($command === 'help') {
            $this->showHelp();
            return 0;
        }

        if (!isset($this->routes[$command])) {
            fwrite(STDERR, "Perintah tidak dikenal: {$command}" . PHP_EOL);
            $this->showHelp();
            return 1;
        }

        try {
            ($this->routes[$command])(array_slice($argv, 2));
            return 0;
        } catch (Throwable $e) {
            fwrite(STDERR, '! ' . $e->getMessage() . PHP_EOL);
            return 1;
        }
    }

    private function showHelp(): void
    {
        echo 'Perintah: php main.php waste:create <tipe> <berat-kg>' . PHP_EOL;
        echo 'Tipe: organic, plastic, paper, residue' . PHP_EOL;
    }
}
