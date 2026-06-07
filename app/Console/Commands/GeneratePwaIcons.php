<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GeneratePwaIcons extends Command
{
    protected $signature = 'Mata3em:generate-pwa-icons';

    protected $description = 'Generate default PWA icons (orange circle with M)';

    public function handle(): int
    {
        if (! extension_loaded('gd')) {
            $this->error('GD extension is required.');

            return self::FAILURE;
        }

        $dir = public_path('pwa');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        foreach ([192, 512] as $size) {
            $this->drawIcon($dir.'/icon-'.$size.'.png', $size);
            $this->info("Created icon-{$size}.png");
        }

        return self::SUCCESS;
    }

    protected function drawIcon(string $path, int $size): void
    {
        $img = imagecreatetruecolor($size, $size);
        imagealphablending($img, true);
        imagesavealpha($img, true);

        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
        imagefill($img, 0, 0, $transparent);

        $orange = imagecolorallocate($img, 249, 115, 22);
        $white = imagecolorallocate($img, 255, 255, 255);

        $margin = (int) ($size * 0.08);
        imagefilledellipse($img, (int) ($size / 2), (int) ($size / 2), $size - $margin * 2, $size - $margin * 2, $orange);

        $fontSize = (int) ($size * 0.45);
        $bbox = imagettfbbox($fontSize, 0, $this->fontPath(), 'M');
        if ($bbox === false) {
            $x = (int) ($size / 2) - (int) ($size * 0.15);
            $y = (int) ($size / 2) + (int) ($size * 0.12);
            imagestring($img, 5, $x, $y - 20, 'M', $white);
        } else {
            $textWidth = abs($bbox[2] - $bbox[0]);
            $textHeight = abs($bbox[7] - $bbox[1]);
            $x = (int) (($size - $textWidth) / 2) - $bbox[0];
            $y = (int) (($size + $textHeight) / 2) - $bbox[1];
            imagettftext($img, $fontSize, 0, $x, $y, $white, $this->fontPath(), 'M');
        }

        imagepng($img, $path);
        imagedestroy($img);
    }

    protected function fontPath(): string
    {
        $candidates = [
            'C:\\Windows\\Fonts\\arialbd.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            '/System/Library/Fonts/Supplemental/Arial Bold.ttf',
        ];

        foreach ($candidates as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        return $candidates[0];
    }
}
