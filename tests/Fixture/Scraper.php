<?php

namespace Pilipinews\Website\Abscbn\Fixture;

use Pilipinews\Website\Abscbn\Scraper as BaseScraper;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Scraper extends BaseScraper
{
    /**
     * Returns the __NEXT_DATA__ payload for the specified link.
     *
     * @param string $link
     *
     * @return array<int|string, mixed>
     */
    protected function data($link)
    {
        $article = array('headline' => 'Hello World');

        $body = '<span class="fr-img-caption x"><img src="https://x/a.jpg">A caption</span></span></span>';

        $body .= '<div class="twitter-tweet x" data-tweet-id="123">t</div>';

        $body .= '<iframe src="https://youtube.com/embed/v"></iframe><p>Lorem ipsum.</p>';

        if (strpos($link, 'photo-thumbnail') !== false)
        {
            $article = array(
                'headline' => 'Photo Title',
                'body_html' => '<p>Body without image.</p>',
                'associations' => array('Thumbnail' => array(
                    'renditions' => array('original' => array('href' => 'https://x/thumb.jpg')),
                    'body_text' => 'THUMBNAIL caption',
                )),
            );
        }
        elseif (strpos($link, 'photo-caption') !== false)
        {
            $article = array(
                'headline' => 'Caption Title',
                'body_html' => '<p>Body without image.</p>',
                'associations' => array('Thumbnail' => array(
                    'renditions' => array('original' => array('href' => 'https://x/thumb2.jpg')),
                    'body_text' => 'Normal caption',
                )),
            );
        }
        elseif (strpos($link, 'no-assoc') !== false)
        {
            $article = array(
                'headline' => 'No Assoc Title',
                'body_html' => '<p>Body without image.</p>',
            );
        }
        elseif (strpos($link, 'fallthrough') !== false)
        {
            $module = array('name' => 'otherModule', 'article' => array('headline' => 'x'));

            $item = array('modules' => array($module));

            $column = array('columns' => array($item));

            return array('props' => array('pageProps' => array('dataStr' => array($column))));
        }
        else
        {
            $article['body_html'] = $body;
        }

        $module = array('name' => 'articleContentOd', 'article' => $article);

        $item = array('modules' => array($module));

        $column = array('columns' => array($item, 'not-an-array'));

        return array('props' => array('pageProps' => array('dataStr' => array('bad-column', $column))));
    }

    /**
     * Returns the raw HTML of the specified link.
     *
     * @param string $link
     *
     * @return string
     */
    protected function request($link)
    {
        $data = $this->data($link);

        $json = json_encode($data);

        return '<script id="__NEXT_DATA__" type="application/json">' . $json . '</script>';
    }
}
