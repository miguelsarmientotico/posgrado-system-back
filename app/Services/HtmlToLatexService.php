<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class HtmlToLatexService
{
    protected $nodePath;

    public function __construct()
    {
        // Verificar si Node.js está disponible
        //$this->nodePath = shell_exec('which node') ?: 'node';
        //$this->nodePath = trim($this->nodePath);
    }

    public function convertHtmlToLatex(string $html): string
    {
        $scriptPath = resource_path('scripts/node/html-to-latex.cjs');

        if (!file_exists($scriptPath)) {
            throw new \Exception("Node.js script not found at: {$scriptPath}");
        }

        // Configurar HOME temporal
        putenv("HOME=" . sys_get_temp_dir());

        $escapedHtml = escapeshellarg($html);
        $command = "/home/inger/.asdf/installs/nodejs/22.18.0/bin/node {$scriptPath} {$escapedHtml}  2>&1";
        $output = shell_exec($command);


        if ($output === null) {
            throw new \Exception("Node.js is not installed or command failed");
        }

        // Manejar errores
        $output = trim($output);

        if (empty($output)) {
            throw new \Exception("Node.js execution returned empty output");
        }

        if (strpos($output, 'Conversion error:') !== false) {
            throw new \Exception("HTML to LaTeX conversion failed: " . $output);
        }

        if (strpos($output, 'Error:') !== false) {
            throw new \Exception("Node.js error: " . $output);
        }

        return $output;
    }

    public function isNodeAvailable(): bool
    {
        try {
            $version = shell_exec("{$this->nodePath} --version");
            return !empty($version);
        } catch (\Exception $e) {
            return false;
        }
    }
}
