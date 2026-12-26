<?php

namespace App\Services;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/** Limpa o HTML do editor antes de salvar: só passam as marcações de texto. */
class HtmlCleaner
{
    public function clean(string $html): string
    {
        // O editor usa h1 para subtítulos; na página, o h1 é o título do post.
        $html = preg_replace('#<(/?)h1\b#i', '<$1h2', $html);

        $config = (new HtmlSanitizerConfig)
            ->withMaxInputLength(500_000)
            ->allowLinkSchemes(['https', 'http', 'mailto'])
            ->forceAttribute('a', 'rel', 'noopener')
            ->allowElement('a', ['href']);

        foreach (['h2', 'h3', 'p', 'div', 'br', 'strong', 'em', 'del', 'ul', 'ol', 'li', 'blockquote', 'pre'] as $element) {
            $config = $config->allowElement($element);
        }

        return trim((new HtmlSanitizer($config))->sanitize($html));
    }
}
