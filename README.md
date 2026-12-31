# ABS-CBN News

[![Latest Version on Packagist][ico-version]][link-packagist]
[![Software License][ico-license]][link-license]
[![Build Status][ico-build]][link-build]
[![Coverage Status][ico-coverage]][link-coverage]
[![Total Downloads][ico-downloads]][link-downloads]

A crawler and scraper for the [ABS-CBN News](https://www.abs-cbn.com/) website.

## Installation

Install `ABS-CBN News` via [Composer](https://getcomposer.org/):

``` bash
$ composer require pilipinews/abscbn
```

## Basic usage

```php
use Pilipinews\Website\Abscbn\Crawler;
use Pilipinews\Website\Abscbn\Scraper;

$crawler = new Crawler();
$links = $crawler->crawl(); // array of article URLs

$scraper = new Scraper();
$article = $scraper->scrape($links[0]);

echo $article->getTitle(); // the article title
echo $article->getBody();  // the article body
echo $article->getPost();  // title + body, ready to post
```

## Changelog

Please see [CHANGELOG][link-changelog] for more recent changes and latest updates.

## Contributing

See [CONTRIBUTING][link-contributing] on how to contribute to the project.

## License

The MIT License (MIT). Please see [LICENSE][link-license] for more information.

[ico-build]: https://img.shields.io/github/actions/workflow/status/pilipinews/abscbn/build.yml?style=flat-square
[ico-coverage]: https://img.shields.io/codecov/c/github/pilipinews/abscbn?style=flat-square
[ico-downloads]: https://img.shields.io/packagist/dt/pilipinews/abscbn.svg?style=flat-square
[ico-license]: https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square
[ico-version]: https://img.shields.io/packagist/v/pilipinews/abscbn.svg?style=flat-square

[link-build]: https://github.com/pilipinews/abscbn/actions
[link-changelog]: https://github.com/pilipinews/abscbn/blob/master/CHANGELOG.md
[link-contributing]: https://github.com/pilipinews/abscbn/blob/master/CONTRIBUTING.md
[link-coverage]: https://app.codecov.io/gh/pilipinews/abscbn
[link-downloads]: https://packagist.org/packages/pilipinews/abscbn
[link-license]: https://github.com/pilipinews/abscbn/blob/master/LICENSE.md
[link-packagist]: https://packagist.org/packages/pilipinews/abscbn