<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;

class ScanBladeText extends Command {

    protected $signature = 'scan:blades';
    protected $description = 'Scan Blade files for hardcoded text and export to lang file';

    public function handle() {
        $directory = base_path('resources/views');
        $bladeFiles = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($directory)
        );

        $translations = [];

        foreach ($bladeFiles as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) !== 'php')
                continue;

            $contents = file_get_contents($file);
            $lines = explode("\n", $contents);

            foreach ($lines as $lineNumber => $line) {
                // Skip lines that already use translation
                if (preg_match('/(__|@lang)\s*\(/', $line))
                    continue;

                // Match text between HTML tags
                if (preg_match_all('/>([^<>{}@]+)</', $line, $matches)) {
                    foreach ($matches[1] as $text) {
                        $text = trim($text);
                        if ($text && strlen($text) > 1) {
                            $key = $this->generateKey($text);
                            $translations[$key] = $text;

                            $this->info("Detected: \"$text\" (suggested key: $key)");
                        }
                    }
                }
            }
        }

        if (!empty($translations)) {
            $this->exportTranslations($translations);
            $this->info("\n✅ Translation file written to: resources/lang/en/auto.php");
        } else {
            $this->info("No new hardcoded strings found.");
        }
    }

    protected function generateKey($text) {
        // Convert text to a key: "Welcome to our site" → welcome_to_our_site
        $key = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $text));
        return trim($key, '_');
    }

    protected function exportTranslations($translations) {
        $output = "<?php\n\nreturn [\n";
        foreach ($translations as $key => $value) {
            $escaped = addslashes($value);
            $output .= "    '$key' => '$escaped',\n";
        }
        $output .= "];\n";

        file_put_contents(resource_path('lang/en/auto.php'), $output);
    }

    protected function stringreplacewithautokeyword() {


        $viewsDir = __DIR__ . '/resources/views';
        $langFile = __DIR__ . '/resources/lang/en/auto.php';

// Load translations from the generated file
        $translations = include $langFile;

        $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($viewsDir)
        );

        foreach ($files as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) !== 'php')
                continue;

            $contents = file_get_contents($file);

            foreach ($translations as $key => $text) {
                // Escape special chars for regex
                $escapedText = preg_quote($text, '/');

                // Regex: find the exact text between > and <
                // This matches: >Some Text<
                $pattern = '/>(\s*)' . $escapedText . '(\s*)</';

                // Replace with >{{ __('auto.key') }}<
                $replacement = '>{{ __(\'auto.' . $key . '\') }}<';

                $contents = preg_replace($pattern, $replacement, $contents);
            }

            file_put_contents($file, $contents);
        }
    }
}
