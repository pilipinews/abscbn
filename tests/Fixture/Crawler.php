<?php

namespace Pilipinews\Website\Abscbn\Fixture;

use Pilipinews\Website\Abscbn\Crawler as BaseCrawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Crawler extends BaseCrawler
{
    /**
     * Returns the raw HTML of the specified link.
     *
     * @param string $link
     *
     * @return string
     */
    protected function request($link)
    {
        /** @var string */
        $json = file_get_contents(__DIR__ . '/Plates/index.json');

        return '<script id="__NEXT_DATA__" type="application/json">' . $json . '</script>';
    }
}
