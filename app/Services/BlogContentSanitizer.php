<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Cleans the HTML that comes out of the blog editor, so only the
 * formatting the toolbar can make is saved (no scripts, styles or event handlers).
 */
class BlogContentSanitizer
{
    /**
     * Allowed tags and the attributes each tag may keep.
     *
     * @var array<string, list<string>>
     */
    private const ALLOWED = [
        'p' => [], 'br' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [],
        'h2' => [], 'h3' => [], 'ul' => [], 'ol' => [], 'li' => [], 'blockquote' => [],
        'figure' => [], 'figcaption' => [], 'cite' => [],
        'a' => ['href'],
        'img' => ['src', 'alt'],
    ];

    /**
     * Tags that are removed together with everything inside them.
     *
     * @var list<string>
     */
    private const DROP_WITH_CONTENT = ['script', 'style', 'iframe', 'object', 'embed', 'template', 'svg', 'math'];

    public function clean(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="blog-root">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('blog-root');

        if ($root === null) {
            return '';
        }

        $this->cleanChildren($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }

        return trim($output);
    }

    private function cleanChildren(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                continue;
            }

            if (! $child instanceof DOMElement) {
                $node->removeChild($child);

                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, self::DROP_WITH_CONTENT, true)) {
                $node->removeChild($child);

                continue;
            }

            $this->cleanChildren($child);

            if (! array_key_exists($tag, self::ALLOWED)) {
                // Unknown tag (div, span, font...): keep its content, drop the tag itself.
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);

                continue;
            }

            $this->cleanAttributes($child, self::ALLOWED[$tag]);

            if ($tag === 'img' && ! $child->hasAttribute('src')) {
                $node->removeChild($child);
            }
        }
    }

    /**
     * @param  list<string>  $allowed
     */
    private function cleanAttributes(DOMElement $element, array $allowed): void
    {
        foreach (iterator_to_array($element->attributes) as $attribute) {
            $name = strtolower($attribute->nodeName);

            if (! in_array($name, $allowed, true)) {
                $element->removeAttribute($attribute->nodeName);

                continue;
            }

            if (in_array($name, ['href', 'src'], true) && ! $this->isSafeUrl($attribute->nodeValue ?? '')) {
                $element->removeAttribute($attribute->nodeName);

                continue;
            }

            if ($name === 'src') {
                $element->setAttribute('src', $this->relativeStorageUrl($attribute->nodeValue ?? ''));
            }
        }

        if ($element->tagName === 'a' && $element->hasAttribute('href')) {
            $element->setAttribute('rel', 'noopener');
        }
    }

    // Older uploads saved the full APP_URL (e.g. http://localhost:8000/storage/...), which breaks
    // when the site runs on another host or port. Turn those into /storage/... again.
    private function relativeStorageUrl(string $url): string
    {
        $prefix = rtrim((string) config('filesystems.disks.public.url'), '/').'/';

        return $prefix !== '/' && str_starts_with($url, $prefix)
            ? '/storage/'.substr($url, strlen($prefix))
            : $url;
    }

    // Only http(s), mailto and site-relative links; blocks javascript: and data: URLs.
    private function isSafeUrl(string $url): bool
    {
        $url = trim(preg_replace('/[\x00-\x20]+/', '', $url) ?? '');

        if ($url === '' || str_starts_with($url, '//')) {
            return false;
        }

        if (str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return true;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https', 'mailto'], true);
    }
}
