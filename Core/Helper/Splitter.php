<?php

namespace Core\Helper;

class Splitter {
    /**
     * Summary of splitOnEmpty
     * @param string $string
     * @param int $limit
     * @return string[]|false
     */
    public static function splitOnEmpty(string $string, int $limit = PHP_INT_MAX): array|false {
        return explode("\r\n\r\n", $string, $limit);
    }

    /**
     * Summary of splitOnLinebreak
     * @param string $string
     * @param int $limit
     * @return string[]|false
     */
    public static function splitOnLinebreak(string $string, int $limit = PHP_INT_MAX): array|false {
        return explode("\r\n", $string, $limit);
    }

    public static function mergeOnLinebreak(string $string): string{
        return str_replace("\r\n", "", $string);
    }
}

trait Splitable {
    public static function splitOnEmpty(string $string): array {
        return explode("\r\n\r\n", $string);
    }

    public static function splitOnLinebreak(string $string): array {
        return explode("\r\n", $string);
    }

    public static function mergeOnLinebreak(string $string): string{
        return str_replace("\r\n", "", $string);
    }
}