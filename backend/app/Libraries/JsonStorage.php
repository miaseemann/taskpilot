<?php

namespace App\Libraries;

class JsonStorage
{
    protected string $path;

    public function __construct(string $filename)
    {
        $this->path = WRITEPATH . 'data/' . $filename;

        $dir = dirname($this->path);

        if (! is_dir($dir)) {
            mkdir($dir, 0750, true);
        }

        if (! file_exists($this->path)) {
            file_put_contents($this->path, json_encode([], JSON_PRETTY_PRINT));
            chmod($this->path, 0640);
        }
    }

    public function all(): array
    {
        if (! file_exists($this->path)) {
            return [];
        }

        $content = file_get_contents($this->path);

        if ($content === false || trim($content) === '') {
            return [];
        }

        $data = json_decode($content, true);

        return is_array($data) ? $data : [];
    }

    public function save(array $data): bool
    {
        $json = json_encode(
            $data,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        if ($json === false) {
            return false;
        }

        $fp = fopen($this->path, 'c+');

        if (! $fp) {
            return false;
        }

        flock($fp, LOCK_EX);
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, $json);
        fflush($fp);
        flock($fp, LOCK_UN);
        fclose($fp);

        return true;
    }

    public function nextId(): int
    {
        $items = $this->all();

        if (empty($items)) {
            return 1;
        }

        $ids = array_map(static function ($item) {
            return (int) ($item['id'] ?? 0);
        }, $items);

        return max($ids) + 1;
    }
}