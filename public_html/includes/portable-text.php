<?php
/**
 * UpskillsCert — Sanity Portable Text to HTML Renderer + Table of Contents Extractor
 */

function pt_heading_id(int $index, string $text): string
{
    $slug = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $text), '-'));
    return 'sec-' . $index . ($slug ? '-' . $slug : '');
}

function pt_block_plain_text(array $block): string
{
    $out = '';
    foreach (($block['children'] ?? []) as $child) {
        $out .= (string) ($child['text'] ?? '');
    }
    return trim($out);
}

/**
 * Extract H2 / H3 headings from Sanity Portable Text blocks for the Table of Contents.
 */
function extract_toc_from_portable_text($body): array
{
    if (!is_array($body)) {
        return [];
    }

    $toc = [];
    $idx = 0;
    foreach ($body as $block) {
        if (($block['_type'] ?? '') !== 'block') {
            continue;
        }
        $style = $block['style'] ?? 'normal';
        if ($style === 'h2' || $style === 'h3') {
            $text = pt_block_plain_text($block);
            if ($text !== '') {
                $idx++;
                $toc[] = [
                    'id'    => pt_heading_id($idx, $text),
                    'text'  => $text,
                    'level' => $style,
                ];
            }
        }
    }
    return $toc;
}

function pt_render_spans(array $block): string
{
    $markDefs = [];
    foreach (($block['markDefs'] ?? []) as $def) {
        if (!empty($def['_key'])) {
            $markDefs[$def['_key']] = $def;
        }
    }

    $html = '';
    foreach (($block['children'] ?? []) as $child) {
        $text = e((string) ($child['text'] ?? ''));
        $marks = $child['marks'] ?? [];

        foreach ($marks as $mark) {
            if ($mark === 'strong') {
                $text = '<strong>' . $text . '</strong>';
            } elseif ($mark === 'em') {
                $text = '<em>' . $text . '</em>';
            } elseif ($mark === 'code') {
                $text = '<code>' . $text . '</code>';
            } elseif (isset($markDefs[$mark])) {
                $def = $markDefs[$mark];
                $type = $def['_type'] ?? '';
                if ($type === 'link') {
                    $href = trim((string) ($def['href'] ?? ''));
                    if (preg_match('#^https?://#i', $href)) {
                        $blank = !isset($def['blank']) || $def['blank'];
                        $attrs = $blank ? ' target="_blank" rel="noopener noreferrer"' : '';
                        $text = '<a href="' . e($href) . '"' . $attrs . '>' . $text . '</a>';
                    }
                } elseif ($type === 'internalLink') {
                    $customPath = trim((string) ($def['customPath'] ?? ''));
                    $path = $customPath !== '' ? $customPath : trim((string) ($def['path'] ?? ''));
                    if ($path !== '' && str_starts_with($path, '/')) {
                        $text = '<a href="' . e($path) . '">' . $text . '</a>';
                    }
                }
            }
        }

        $html .= $text;
    }

    return $html;
}

/**
 * Render Sanity Portable Text (blocks, images, @sanity/table, callouts) or plain text safely.
 */
function render_portable_text($body): string
{
    if (is_string($body)) {
        return '<p>' . nl2br(e($body)) . '</p>';
    }
    if (!is_array($body) || empty($body)) {
        return '';
    }

    $html = '';
    $headingIdx = 0;
    $listType = null;

    $closeList = static function () use (&$listType, &$html) {
        if ($listType === 'bullet') {
            $html .= '</ul>';
        } elseif ($listType === 'number') {
            $html .= '</ol>';
        }
        $listType = null;
    };

    foreach ($body as $block) {
        $type = $block['_type'] ?? '';

        if ($type === 'block') {
            $listItem = $block['listItem'] ?? null;
            if ($listItem) {
                if ($listType !== $listItem) {
                    $closeList();
                    $listType = $listItem;
                    $html .= $listItem === 'number' ? '<ol>' : '<ul>';
                }
                $html .= '<li>' . pt_render_spans($block) . '</li>';
                continue;
            }

            $closeList();
            $style = $block['style'] ?? 'normal';
            $inner = pt_render_spans($block);

            if ($style === 'h2' || $style === 'h3') {
                $plain = pt_block_plain_text($block);
                $headingIdx++;
                $id = pt_heading_id($headingIdx, $plain);
                $html .= '<' . $style . ' id="' . e($id) . '">' . $inner . '</' . $style . '>';
            } elseif ($style === 'h4') {
                $html .= '<h4>' . $inner . '</h4>';
            } elseif ($style === 'blockquote') {
                $html .= '<blockquote>' . $inner . '</blockquote>';
            } else {
                $html .= '<p>' . $inner . '</p>';
            }
            continue;
        }

        $closeList();

        if ($type === 'image' && !empty($block['url'])) {
            $imgUrl = $block['url'] . '?auto=format&w=1000';
            $alt = e((string) ($block['alt'] ?? ''));
            $caption = trim((string) ($block['caption'] ?? ''));
            $html .= '<figure class="blog-figure"><img src="' . e($imgUrl) . '" alt="' . $alt . '" loading="lazy"/>';
            if ($caption !== '') {
                $html .= '<figcaption>' . e($caption) . '</figcaption>';
            }
            $html .= '</figure>';
        } elseif ($type === 'table' && !empty($block['rows'])) {
            $rows = $block['rows'];
            $html .= '<div class="blog-table-wrap"><table class="blog-table">';
            foreach ($rows as $rIdx => $row) {
                $cells = $row['cells'] ?? [];
                if ($rIdx === 0 && count($rows) > 1) {
                    $html .= '<thead><tr>';
                    foreach ($cells as $cell) {
                        $html .= '<th>' . e((string) $cell) . '</th>';
                    }
                    $html .= '</tr></thead><tbody>';
                } else {
                    if ($rIdx === 0) {
                        $html .= '<tbody>';
                    }
                    $html .= '<tr>';
                    foreach ($cells as $cell) {
                        $html .= '<td>' . e((string) $cell) . '</td>';
                    }
                    $html .= '</tr>';
                }
            }
            $html .= '</tbody></table></div>';
        } elseif ($type === 'callout') {
            $title = trim((string) ($block['title'] ?? ''));
            $text = trim((string) ($block['text'] ?? ''));
            $html .= '<div class="blog-callout">';
            if ($title !== '') {
                $html .= '<h4><i class="fas fa-lightbulb"></i> ' . e($title) . '</h4>';
            }
            if ($text !== '') {
                $html .= '<p>' . nl2br(e($text)) . '</p>';
            }
            $html .= '</div>';
        }
    }

    $closeList();
    return $html;
}
