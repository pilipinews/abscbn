<?php

namespace Pilipinews\Website\Abscbn;

use Pilipinews\Common\AbstractCrawler;
use Pilipinews\Common\Input;
use Pilipinews\Common\Parser;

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

        $input = new Input($data);

        $props = $input->asData('props');

        $page = $props->asData('pageProps');

        $info = $page->asData('pageInfo');

        $list = $info->asData('data');

        $items = $list->asArray('listItem');

        $urls = array();

        $base = 'https://www.abs-cbn.com/';

        foreach ($items as $item)
        {
            $slug = $item->asStr('slugline_url');

            if ($slug !== null)
            {
                $urls[] = $base . $slug;
            }
        }

        $needle = '/news/nation/';

        $news = $this->getLinks($urls, $needle);

        $news = array_filter($news);

        return array_reverse($news);
    }
}
