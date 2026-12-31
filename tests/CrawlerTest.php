<?php

namespace Pilipinews\Website\Abscbn;

use Pilipinews\Website\Abscbn\Fixture\Crawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class CrawlerTest extends Testcase
{
    /**
     * @var \Pilipinews\Website\Abscbn\Fixture\Crawler
     */
    protected $self;

    /**
     * Initializes the crawler instance.
     *
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new Crawler;
    }

    /**
     * Tests CrawlerInterface::crawl.
     *
     * @return void
     */
    public function test_passed_if_links_are_crawled()
    {
        $expect = array(
            'https://www.abs-cbn.com/news/nation/3',
            'https://www.abs-cbn.com/news/nation/1',
        );

        $actual = $this->self->crawl();

        $this->assertEquals($expect, $actual);
    }
}
