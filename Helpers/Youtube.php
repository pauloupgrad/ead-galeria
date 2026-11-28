<?php
declare(strict_types=1);

namespace Helpers;

class Youtube
{
    public static function formatarEmbed(string $url): string
    {
        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $url, $matches);

        if (count($matches) > 1) {
            $videoId = end($matches);
            return "https://youtube.com/embed/" . $videoId . "?rel=0";
        }

        return $url;
    }
}

