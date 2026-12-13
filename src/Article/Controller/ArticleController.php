<?php

declare(strict_types=1);

namespace App\Article\Controller;

use App\Mapper\ArticleMapper;
use Bolboreta\Framework\Exception\NotFoundHttpException;
use Bolboreta\Framework\Http\{Request, Response};
use Bolboreta\Framework\TemplateEngine;

class ArticleController
{
//     /**
//      * Article's index page.
//      */
//     public function index(Request $request, Response $response, array $args): Response
//     {
//         $lang = $args['lang'];
//
//         if (!in_array($lang, ['en', 'es', 'gl'])) {
//             throw new NotFoundHttpException();
//         }
//
//         $template = sprintf("%s/article/index.html", $lang);
//
//         $html = $this->template_engine->render($template, [
//             'articles' => $this->mapper->findAllByLang($lang)
//         ]);
//         $response->setBody($html);
//
//         return $response;
//     }
//
//     /**
//      * Article show page.
//      */
//     public function show(Request $request, Response $response, array $args): Response
//     {
//         $article = $this->mapper->findBySlug($args['slug'], $args['lang']);
//
//         if (!$article) {
//             throw new NotFoundHttpException();
//         }
//
//         $template = sprintf("%s/article/show/%s", $args['lang'], $article->getTemplate());
//
//         $html = $this->template_engine->render($template, [
//             'article' => $article
//         ]);
//         $response->setBody($html);
//
//         return $response;
//     }
//
//     /**
//      * Article's RSS page.
//      */
//     public function rss(Request $request, Response $response, array $args): Response
//     {
//         $lang = $args['lang'];
//
//         if (!in_array($lang, ['en', 'es', 'gl'])) {
//             throw new NotFoundHttpException();
//         }
//
//         $xml = $this->template_engine->render('rss.xml', [
//             'articles' => $this->mapper->findAllByLang($lang)
//         ]);
//
//         $response->setHeader('Content-Type', 'application/xml; charset=utf-8');
//         $response->setBody($xml);
//
//         return $response;
//     }
}
