<?php

namespace Pilipinews\Website\Abscbn;

use Pilipinews\Common\AbstractScraper;
use Pilipinews\Common\Article;
use Pilipinews\Common\Input;
use Pilipinews\Common\Parser;
use Pilipinews\Common\ScraperInterface;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Scraper extends AbstractScraper implements ScraperInterface
{
    /**
     * @var string[]
     */
    protected $texts = array(
        'I-refresh ang pahinang ito para sa updates.',
        'I-refresh ang page na ito para sa updates.',
        'Refresh this link for more details.',
        'I-refresh ang web page na ito para sa mga pinakahuling update.',
        'Please refresh this page for updates.',
    );

    /**
     * Returns the contents of an article.
     *
     * @param string $link
     *
     * @return \Pilipinews\Common\Article
     */
    public function scrape($link)
    {
        $response = $this->request($link);

        $json = Parser::fromJson($response);

        $article = $this->article($json);

        $title = $article->asStr('headline');

        if ($title === null)
        {
            $title = '';
        }

        $body = $article->asStr('body_html');

        if ($body === null)
        {
            $body = '';
        }

        if ($body === '')
        {
            return new Article($title, '', $link);
        }

        if (strpos($body, '<img') === false)
        {
            $body = $this->photo($article, $body);
        }

        $body = $this->image($body);

        $body = $this->tweets($body);

        $body = $this->video($body);

        $dom = Parser::newDom($body);

        $html = $this->toText($dom, $this->texts);

        $html = htmlspecialchars_decode($html);

        return new Article($title, $html, $link);
    }

    /**
     * Returns the article data from the specified response.
     *
     * @param array<int|string, mixed> $data
     *
     * @return \Pilipinews\Common\Input
     */
    protected function article($data)
    {
        $input = new Input($data);

        $props = $input->asData('props');

        $page = $props->asData('pageProps');

        $columns = $page->asArray('dataStr');

        $modules = array();

        foreach ($columns as $column)
        {
            $items = $column->asArray('columns');

            foreach ($items as $item)
            {
                $part = $item->asArray('modules');

                $modules = array_merge($modules, $part);
            }
        }

        foreach ($modules as $module)
        {
            $name = $module->asStr('name');

            if ($name !== 'articleContentOd')
            {
                continue;
            }

            return $module->asData('article');
        }

        return new Input;
    }

    /**
     * Converts embedded images into a readable string.
     *
     * @param string $body
     *
     * @return string
     */
    protected function image($body)
    {
        $callback = function (array $match)
        {
            /** @var string $src */
            $src = $match[1];

            /** @var string $cap */
            $cap = $match[2];

            $photo = 'PHOTO: ' . $src;

            $caption = trim(strip_tags($cap));

            if ($caption !== '')
            {
                $photo .= ' - ' . $caption;
            }

            return '<p>' . $photo . '</p>';
        };

        $regex = '/<span class="fr-img-caption[^"]*"[^>]*>.*?<img[^>]*src="([^"]+)"[^>]*>(.*?)<\/span>\s*<\/span>\s*<\/span>/s';

        $result = preg_replace_callback($regex, $callback, $body);

        /** @var string $result */
        return $result;
    }

    /**
     * Prepends the lead photo of the specified article to its body.
     *
     * @param \Pilipinews\Common\Input $article
     * @param string                   $body
     *
     * @return string
     */
    protected function photo($article, $body)
    {
        $assoc = $article->asData('associations');

        $thumb = $assoc->asData('Thumbnail');

        $rend = $thumb->asData('renditions');

        $orig = $rend->asData('original');

        $href = $orig->asStr('href');

        $caption = $thumb->asStr('body_text');

        if ($href === null)
        {
            $href = '';
        }

        if ($caption === null)
        {
            $caption = '';
        }

        if ($href === '')
        {
            return $body;
        }

        $upper = strtoupper($caption);

        if (strpos($upper, 'THUMBNAIL') === 0)
        {
            $caption = '';
        }

        $photo = 'PHOTO: ' . $href;

        if ($caption !== '')
        {
            $photo .= ' - ' . $caption;
        }

        return '<p>' . $photo . '</p>' . $body;
    }

    /**
     * Converts embedded tweets into a readable string.
     *
     * @param string $body
     *
     * @return string
     */
    protected function tweets($body)
    {
        $callback = function (array $match)
        {
            $id = '';

            /** @var string $subject */
            $subject = $match[0];

            $pattern = '/data-tweet-id="(\d+)"/';

            if (preg_match($pattern, $subject, $found))
            {
                $id = $found[1];
            }

            $link = 'https://twitter.com/i/status/';

            return '<p>TWEET: ' . $link . $id . '</p>';
        };

        $regex = '/<div class="twitter-tweet[^"]*".*?<\/div>/s';

        $result = preg_replace_callback($regex, $callback, $body);

        /** @var string $result */
        return $result;
    }

    /**
     * Converts embedded videos into a readable string.
     *
     * @param string $body
     *
     * @return string
     */
    protected function video($body)
    {
        $callback = function (array $match)
        {
            /** @var string $src */
            $src = $match[1];

            return '<p>VIDEO: ' . $src . '</p>';
        };

        $regex = '/<iframe[^>]*src="([^"]+)"[^>]*><\/iframe>/s';

        $result = preg_replace_callback($regex, $callback, $body);

        /** @var string $result */
        return $result;
    }
}
