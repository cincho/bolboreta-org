<?php

declare(strict_types=1);

namespace App\Sitemap\Controller;

use Bolboreta\Framework\Exception\NotFoundHttpException;
use Bolboreta\Framework\Http\{Request, Response};
use Bolboreta\Framework\TemplateEngine;

class SitemapController
{
//     private $template_engine;
//
//     public function __construct(TemplateEngine $template_engine)
//     {
//         $this->template_engine = $template_engine;
//     }
//
//     public function localisedXml(Request $request, Response $response, array $args): Response
//     {
//         $lang = $args['lang'] ?? 'en';
//
//         if (!$lang) {
//             $lang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
//         }
//
//         if (!in_array($lang, ['en', 'es', 'gl'])) {
//             throw new NotFoundHttpException();
//         }
//
//         $template = sprintf("%s/sitemap.xml", $lang);
//
//         $html = $this->template_engine->render($template);
//
//         $response->setHeader('Content-Type', 'application/xml; charset=utf-8');
//         $response->setBody($html);
//
//         return $response;
//     }
//
//     public function xml(Request $request, Response $response, array $args): Response
//     {
//         $xml = $this->template_engine->render('sitemap.xml');
//
//         $response->setHeader('Content-Type', 'application/xml; charset=utf-8');
//         $response->setBody($xml);
//
//         return $response;
//     }
}
