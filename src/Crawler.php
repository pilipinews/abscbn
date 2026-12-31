<?php

namespace Pilipinews\Website\Abscbn;

use Pilipinews\Common\Parser;
use Pilipinews\Common\AbstractCrawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Crawler extends AbstractCrawler
{
    /**
     * @var string
     */
    protected $link = 'https://www.abs-cbn.com/news/nation';

    /**
     * Returns an array of articles to scrape.
     *
     * @return string[]
     */
    public function crawl()
    {
        $response = $this->request($this->link);

        $data = Parser::fromJson($response);

        $items = array();

        if (isset($data['props']) && is_array($data['props'])
            && isset($data['props']['pageProps']) && is_array($data['props']['pageProps'])
            && isset($data['props']['pageProps']['pageInfo']) && is_array($data['props']['pageProps']['pageInfo'])
            && isset($data['props']['pageProps']['pageInfo']['data']) && is_array($data['props']['pageProps']['pageInfo']['data'])
            && isset($data['props']['pageProps']['pageInfo']['data']['listItem']) && is_array($data['props']['pageProps']['pageInfo']['data']['listItem']))
        {
            $items = $data['props']['pageProps']['pageInfo']['data']['listItem'];
        }

        $callback = function ($item)
        {
            if (! is_array($item) || ! isset($item['slugline_url']) || ! is_string($item['slugline_url']))
            {
                return null;
            }

            return 'https://www.abs-cbn.com/' . $item['slugline_url'];
        };

        $news = $this->filterLinks(array_map($callback, $items), '/news/nation/');

        return array_reverse(array_filter($news));
    }
}
