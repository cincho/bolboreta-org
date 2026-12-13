<?php

declare(strict_types=1);

use Bolboreta\Framework\Http\Request;
use Bolboreta\Framework\Http\Response;

// Bolboreta PHP Framework

$app->map(['GET'], '/php-framework', \App\Controller\CoreController::class.':index');
$app->map(['GET'], '/php-framework/docs', \App\Controller\CoreController::class.':documentation');

// Sitemap

$app->map(['GET'], '/{lang}/sitemap.xml', \App\Controller\SitemapController::class.':localisedXml');
$app->map(['GET'], '/sitemap.xml', \App\Controller\SitemapController::class.':xml');

// Article

$app->map(['GET'], '/{lang}/articles', \App\Controller\ArticleController::class.':index');
$app->map(['GET'], '/{lang}/articles/{slug}', \App\Controller\ArticleController::class.':show');
$app->map(['GET'], '/{lang}/articulos', \App\Controller\ArticleController::class.':index');
$app->map(['GET'], '/{lang}/articulos/{slug}', \App\Controller\ArticleController::class.':show');
$app->map(['GET'], '/{lang}/artigos', \App\Controller\ArticleController::class.':index');
$app->map(['GET'], '/{lang}/artigos/{slug}', \App\Controller\ArticleController::class.':show');

// RSS

$app->map(['GET'], '/{lang}/rss.xml', \App\Controller\ArticleController::class.':rss');

// Page

$app->map(['GET'], '/{lang}/{slug}', \App\Controller\PageController::class.':show');
$app->map(['GET'], '/{lang}', \App\Controller\PageController::class.':index');
$app->map(['GET'], '/', \App\Controller\PageController::class.':index');

