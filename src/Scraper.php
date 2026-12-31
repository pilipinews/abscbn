<?php

namespace Pilipinews\Website\Abscbn;

use Pilipinews\Common\Article;
use Pilipinews\Common\Parser;
use Pilipinews\Common\ScraperInterface;
use Pilipinews\Common\AbstractScraper;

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

        $article = $this->article(Parser::fromJson($response));

        $title = isset($article['headline']) && is_string($article['headline']) ? $article['headline'] : '';

        $body = isset($article['body_html']) && is_string($article['body_html']) ? $article['body_html'] : '';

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

        $html = $this->html(Parser::newDom($body), $this->texts);

        $html = htmlspecialchars_decode($html);

        return new Article($title, $html, $link);
    }

    /**
     * Returns the article data from the specified response.
     *
     * @param array<int|string, mixed> $data
     *
     * @return array<int|string, mixed>
     */
    protected function article($data)
    {
        $modules = array();

        if (isset($data['props']) && is_array($data['props'])
            && isset($data['props']['pageProps']) && is_array($data['props']['pageProps'])
            && isset($data['props']['pageProps']['dataStr']) && is_array($data['props']['pageProps']['dataStr']))
        {
            foreach ($data['props']['pageProps']['dataStr'] as $column)
            {
                if (! is_array($column) || ! isset($column['columns']) || ! is_array($column['columns']))
                {
                    continue;
                }

                foreach ($column['columns'] as $item)
                {
                    if (is_array($item) && isset($item['modules']) && is_array($item['modules']))
                    {
                        $modules = array_merge($modules, $item['modules']);
                    }
                }
            }
        }

        foreach ($modules as $module)
        {
            if (is_array($module) && isset($module['name'], $module['article']) && $module['name'] === 'articleContentOd')
            {
                return is_array($module['article']) ? $module['article'] : array();
            }
        }

        return array();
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

            $caption !== '' && $photo .= ' - ' . $caption;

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
     * @param array<int|string, mixed> $article
     * @param string                   $body
     *
     * @return string
     */
    protected function photo($article, $body)
    {
        $href = '';
        $caption = '';

        if (isset($article['associations']) && is_array($article['associations'])
            && isset($article['associations']['Thumbnail']) && is_array($article['associations']['Thumbnail']))
        {
            $thumbnail = $article['associations']['Thumbnail'];

            if (isset($thumbnail['renditions']) && is_array($thumbnail['renditions'])
                && isset($thumbnail['renditions']['original']) && is_array($thumbnail['renditions']['original'])
                && isset($thumbnail['renditions']['original']['href']) && is_string($thumbnail['renditions']['original']['href']))
            {
                $href = $thumbnail['renditions']['original']['href'];
            }

            if (isset($thumbnail['body_text']) && is_string($thumbnail['body_text']))
            {
                $caption = $thumbnail['body_text'];
            }
        }

        if ($href === '')
        {
            return $body;
        }

        if (strpos(strtoupper($caption), 'THUMBNAIL') === 0)
        {
            $caption = '';
        }

        $photo = 'PHOTO: ' . $href;

        $caption !== '' && $photo .= ' - ' . $caption;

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

            if (preg_match('/data-tweet-id="(\d+)"/', $subject, $found))
            {
                $id = $found[1];
            }

            return '<p>TWEET: https://twitter.com/i/status/' . $id . '</p>';
        };

        $result = preg_replace_callback('/<div class="twitter-tweet[^"]*".*?<\/div>/s', $callback, $body);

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

        $result = preg_replace_callback('/<iframe[^>]*src="([^"]+)"[^>]*><\/iframe>/s', $callback, $body);

        /** @var string $result */
        return $result;
    }
}
