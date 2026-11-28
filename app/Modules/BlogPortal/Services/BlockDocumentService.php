<?php

namespace App\Modules\BlogPortal\Services;

class BlockDocumentService
{
    public function normalizeDocument(mixed $raw): array
    {
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : [];
        }

        if (! is_array($raw)) {
            $raw = [];
        }

        $rawBlocks = is_array($raw['blocks'] ?? null) ? $raw['blocks'] : [];
        $blocks = [];

        foreach ($rawBlocks as $item) {
            if (! is_array($item)) {
                continue;
            }
            $type = (string) ($item['type'] ?? 'paragraph');
            $data = is_array($item['data'] ?? null) ? $item['data'] : [];

            switch ($type) {
                case 'heading':
                    $level = (int) ($data['level'] ?? 2);
                    if (! in_array($level, [2, 3, 4], true)) {
                        $level = 2;
                    }
                    $text = trim((string) ($data['text'] ?? ''));
                    if ($text !== '') {
                        $blocks[] = [
                            'type' => 'heading',
                            'data' => ['level' => $level, 'text' => mb_substr($text, 0, 240)],
                        ];
                    }
                    break;

                case 'quote':
                    $text = trim((string) ($data['text'] ?? ''));
                    $caption = trim((string) ($data['caption'] ?? ''));
                    if ($text !== '') {
                        $blocks[] = [
                            'type' => 'quote',
                            'data' => [
                                'text' => mb_substr($text, 0, 2000),
                                'caption' => mb_substr($caption, 0, 120),
                            ],
                        ];
                    }
                    break;

                case 'list':
                    $style = ($data['style'] ?? 'unordered') === 'ordered' ? 'ordered' : 'unordered';
                    $itemsRaw = is_array($data['items'] ?? null) ? $data['items'] : [];
                    $items = [];
                    foreach ($itemsRaw as $li) {
                        $s = trim((string) $li);
                        if ($s !== '') {
                            $items[] = mb_substr($s, 0, 500);
                        }
                    }
                    if ($items !== []) {
                        $blocks[] = [
                            'type' => 'list',
                            'data' => ['style' => $style, 'items' => array_slice($items, 0, 100)],
                        ];
                    }
                    break;

                case 'image':
                    $url = $this->sanitizeUrl((string) ($data['url'] ?? ''));
                    if ($url !== '') {
                        $width = isset($data['width']) && is_numeric($data['width']) ? max(1, min(4000, (int) $data['width'])) : null;
                        $height = isset($data['height']) && is_numeric($data['height']) ? max(1, min(4000, (int) $data['height'])) : null;
                        $blocks[] = [
                            'type' => 'image',
                            'data' => [
                                'url' => $url,
                                'caption' => mb_substr(trim((string) ($data['caption'] ?? '')), 0, 200),
                                'width' => $width,
                                'height' => $height,
                            ],
                        ];
                    }
                    break;

                case 'divider':
                    $blocks[] = ['type' => 'divider', 'data' => []];
                    break;

                case 'paragraph':
                default:
                    $text = trim((string) ($data['text'] ?? ''));
                    if ($text !== '') {
                        $blocks[] = [
                            'type' => 'paragraph',
                            'data' => ['text' => mb_substr($text, 0, 10000)],
                        ];
                    }
                    break;
            }
        }

        return [
            'version' => 1,
            'blocks' => array_slice($blocks, 0, 200),
        ];
    }

    /**
     * Render JSON AST -> HTML an toàn tuyệt đối qua escape htmlspecialchars (không bao giờ lưu HTML/XSS thô).
     */
    public function renderToSafeHtml(array $document): string
    {
        $doc = $this->normalizeDocument($document);
        $parts = [];

        foreach ($doc['blocks'] as $block) {
            $type = $block['type'];
            $data = $block['data'];

            if ($type === 'heading') {
                $lvl = (int) $data['level'];
                $text = htmlspecialchars((string) $data['text'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $parts[] = "<h{$lvl}>{$text}</h{$lvl}>";
            } elseif ($type === 'quote') {
                $text = nl2br(htmlspecialchars((string) $data['text'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), false);
                $caption = trim((string) ($data['caption'] ?? ''));
                $capHtml = $caption !== ''
                    ? '<footer style="margin-top:6px;font-size:0.85em;opacity:0.8;">— '.htmlspecialchars($caption, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</footer>'
                    : '';
                $parts[] = "<blockquote><p>{$text}</p>{$capHtml}</blockquote>";
            } elseif ($type === 'list') {
                $tag = $data['style'] === 'ordered' ? 'ol' : 'ul';
                $lis = '';
                foreach ($data['items'] as $li) {
                    $lis .= '<li>'.htmlspecialchars((string) $li, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</li>';
                }
                $parts[] = "<{$tag}>{$lis}</{$tag}>";
            } elseif ($type === 'image') {
                $url = htmlspecialchars((string) $data['url'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $cap = htmlspecialchars((string) ($data['caption'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $dims = '';
                if (! empty($data['width']) && ! empty($data['height'])) {
                    $w = (int) $data['width'];
                    $h = (int) $data['height'];
                    $dims = " width=\"{$w}\" height=\"{$h}\" style=\"aspect-ratio:{$w}/{$h};max-width:100%;height:auto;\"";
                }
                $alt = $cap !== '' ? $cap : 'Ảnh bài viết';
                $capTag = $cap !== '' ? "<figcaption>{$cap}</figcaption>" : '';
                $parts[] = "<figure><img src=\"{$url}\" alt=\"{$alt}\"{$dims} loading=\"lazy\">{$capTag}</figure>";
            } elseif ($type === 'divider') {
                $parts[] = '<hr>';
            } else {
                $text = nl2br(htmlspecialchars((string) $data['text'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), false);
                $parts[] = "<p>{$text}</p>";
            }
        }

        return implode("\n", $parts);
    }

    public function toMarkdown(array $document): string
    {
        $doc = $this->normalizeDocument($document);
        $lines = [];

        foreach ($doc['blocks'] as $block) {
            $type = $block['type'];
            $data = $block['data'];

            if ($type === 'heading') {
                $lines[] = str_repeat('#', (int) $data['level']).' '.$data['text'];
            } elseif ($type === 'quote') {
                $lines[] = '> '.$data['text'];
            } elseif ($type === 'list') {
                foreach ($data['items'] as $idx => $item) {
                    $prefix = $data['style'] === 'ordered' ? (($idx + 1).'. ') : '- ';
                    $lines[] = $prefix.$item;
                }
            } elseif ($type === 'image') {
                $cap = (string) ($data['caption'] ?? '');
                $lines[] = "![{$cap}]({$data['url']})";
            } elseif ($type === 'divider') {
                $lines[] = '---';
            } else {
                $lines[] = (string) $data['text'];
            }
        }

        return implode("\n\n", $lines);
    }

    public function fromLegacyText(string $text): array
    {
        $lines = preg_split('/\r?\n\r?\n/', trim($text)) ?: [];
        $blocks = [];
        foreach ($lines as $line) {
            $t = trim($line);
            if ($t !== '') {
                $blocks[] = ['type' => 'paragraph', 'data' => ['text' => $t]];
            }
        }

        return $this->normalizeDocument(['version' => 1, 'blocks' => $blocks]);
    }

    private function sanitizeUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '' || preg_match('/[\x00-\x20]/', $url)) {
            return '';
        }
        if (str_starts_with($url, '/storage/') || str_starts_with($url, '/static/saola/')) {
            return $url;
        }
        $parsed = parse_url($url);
        if (is_array($parsed) && in_array(strtolower((string) ($parsed['scheme'] ?? '')), ['http', 'https'], true) && ! empty($parsed['host'])) {
            return $url;
        }

        return '';
    }
}
