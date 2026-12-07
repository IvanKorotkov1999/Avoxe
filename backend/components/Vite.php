<?php

namespace app\components;

use Yii;
use yii\base\Component;
use yii\helpers\Html;

/**
 * Resolves hashed asset names produced by the Vite build (web/dist/.vite/manifest.json).
 */
class Vite extends Component
{
    public string $manifestFile = '@webroot/dist/.vite/manifest.json';
    public string $baseUrl = '/dist/';

    private ?array $manifest = null;

    /** <link> and <script> tags for an entry such as "src/site/main.ts". */
    public function tags(string $entry): string
    {
        $chunk = $this->manifest()[$entry] ?? null;
        if ($chunk === null) {
            return "<!-- Vite entry {$entry} is not built: run \"npm run build\" in frontend/ -->";
        }

        $tags = [];
        foreach ($chunk['css'] ?? [] as $css) {
            $tags[] = Html::cssFile($this->baseUrl . $css);
        }
        $tags[] = Html::jsFile($this->baseUrl . $chunk['file'], ['type' => 'module']);

        return implode("\n", $tags);
    }

    private function manifest(): array
    {
        if ($this->manifest === null) {
            $file = Yii::getAlias($this->manifestFile);
            $this->manifest = is_file($file) ? (json_decode(file_get_contents($file), true) ?: []) : [];
        }
        return $this->manifest;
    }
}
