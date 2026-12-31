<?php

namespace Pilipinews\Website\Abscbn;

use Pilipinews\Website\Abscbn\Fixture\Scraper;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ScraperTest extends Testcase
{
    /**
     * @var \Pilipinews\Website\Abscbn\Fixture\Scraper
     */
    protected $self;

    /**
     * Initializes the scraper instance.
     *
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new Scraper;
    }

    /**
     * Tests ScraperInterface::scrape without an article module.
     *
     * @return void
     */
    public function test_failed_if_article_module_is_missing()
    {
        $expect = "\n\n";

        $actual = $this->self->scrape('https://www.abs-cbn.com/news/nation/fallthrough')->getPost();

        $this->assertEquals($expect, $actual);
    }

    /**
     * Tests ScraperInterface::scrape without associations.
     *
     * @return void
     */
    public function test_passed_if_article_has_no_associations()
    {
        $actual = $this->self->scrape('https://www.abs-cbn.com/news/nation/no-assoc')->getPost();

        $this->assertTrue(strpos($actual, 'NO ASSOC TITLE') !== false);

        $this->assertTrue(strpos($actual, 'Body without image.') !== false);
    }

    /**
     * Tests ScraperInterface::scrape with media content.
     *
     * @return void
     */
    public function test_passed_if_article_is_scraped()
    {
        $actual = $this->self->scrape('https://www.abs-cbn.com/news/nation/image')->getPost();

        $this->assertTrue(strpos($actual, 'HELLO WORLD') !== false);

        $this->assertTrue(strpos($actual, 'PHOTO: https://x/a.jpg - A caption') !== false);

        $this->assertTrue(strpos($actual, 'TWEET: https://twitter.com/i/status/123') !== false);

        $this->assertTrue(strpos($actual, 'VIDEO: https://youtube.com/embed/v') !== false);

        $this->assertTrue(strpos($actual, 'Lorem ipsum.') !== false);
    }

    /**
     * Tests ScraperInterface::scrape with a captioned lead photo.
     *
     * @return void
     */
    public function test_passed_if_caption_is_prepended()
    {
        $actual = $this->self->scrape('https://www.abs-cbn.com/news/nation/photo-caption')->getPost();

        $this->assertTrue(strpos($actual, 'CAPTION TITLE') !== false);

        $this->assertTrue(strpos($actual, 'PHOTO: https://x/thumb2.jpg - Normal caption') !== false);
    }

    /**
     * Tests ScraperInterface::scrape with a thumbnail lead photo.
     *
     * @return void
     */
    public function test_passed_if_thumbnail_is_prepended()
    {
        $actual = $this->self->scrape('https://www.abs-cbn.com/news/nation/photo-thumbnail')->getPost();

        $this->assertTrue(strpos($actual, 'PHOTO TITLE') !== false);

        $this->assertTrue(strpos($actual, 'PHOTO: https://x/thumb.jpg') !== false);

        $this->assertTrue(strpos($actual, 'THUMBNAIL caption') === false);
    }
}
