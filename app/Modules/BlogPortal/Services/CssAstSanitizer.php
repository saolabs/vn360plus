<?php

namespace App\Modules\BlogPortal\Services;

class CssAstSanitizer
{
    private const ALLOWED_PROPERTIES = [
        'color',
        'background',
        'background-color',
        'background-image',
        'background-position',
        'background-repeat',
        'background-size',
        'background-attachment',
        'background-clip',
        'background-origin',
        'border',
        'border-top',
        'border-right',
        'border-bottom',
        'border-left',
        'border-width',
        'border-style',
        'border-color',
        'border-radius',
        'border-top-left-radius',
        'border-top-right-radius',
        'border-bottom-left-radius',
        'border-bottom-right-radius',
        'outline',
        'outline-color',
        'outline-style',
        'outline-width',
        'box-shadow',
        'text-shadow',
        'opacity',
        'backdrop-filter',
        '-webkit-backdrop-filter',
        'filter',
        'transform',
        'transform-origin',
        'transition',
        'transition-property',
        'transition-duration',
        'transition-timing-function',
        'transition-delay',
        'animation',
        'animation-name',
        'animation-duration',
        'animation-timing-function',
        'animation-delay',
        'animation-iteration-count',
        'animation-direction',
        'animation-fill-mode',
        'cursor',
        'font-family',
        'font-size',
        'font-weight',
        'font-style',
        'line-height',
        'letter-spacing',
        'text-align',
        'text-decoration',
        'text-transform',
        'padding',
        'padding-top',
        'padding-right',
        'padding-bottom',
        'padding-left',
        'margin',
        'margin-top',
        'margin-right',
        'margin-bottom',
        'margin-left',
        'gap',
        'list-style',
        'list-style-type',
        'list-style-image',
        'list-style-position',
        'max-width',
        'min-height',
        'z-index',
        'overflow',
        'overflow-x',
        'overflow-y',
        'mix-blend-mode',
    ];

    private const ALLOWED_MEDIA_TOKENS = [
        'screen', 'all', 'and', 'not', 'only',
        'min-width', 'max-width', 'min-height', 'max-height',
        'prefers-color-scheme', 'prefers-reduced-motion',
        'light', 'dark', 'reduce', 'no-preference',
    ];

    /**
     * Sanitize user Custom CSS using Lexer -> AST -> Rule/Selector/Declaration whitelist -> AST Prefixing + @scope.
     *
     * @return array{css: string, hash: string, warnings: string[], rule_count: int}
     */
    public function sanitize(string $rawCss, int $blogId): array
    {
        $warnings = [];
        $rawCss = str_replace("\0", '', $rawCss);
        $rawCss = preg_replace('/[\x01-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $rawCss) ?? '';

        $maxBytes = (int) config('yahoo360.max_custom_css_bytes', 32768);
        if (strlen($rawCss) > $maxBytes) {
            $rawCss = substr($rawCss, 0, $maxBytes);
            $warnings[] = 'Custom CSS vượt quá giới hạn '.($maxBytes / 1024).' KB và đã được cắt bớt.';
        }

        if (trim($rawCss) === '') {
            return ['css' => '', 'hash' => hash('sha256', ''), 'warnings' => [], 'rule_count' => 0];
        }

        $tokens = $this->tokenize($rawCss);
        $ast = $this->parseStylesheet($tokens, 0);

        $maxRules = (int) config('yahoo360.max_custom_css_rules', 300);
        $ruleCount = 0;
        $keyframeRenames = [];
        $compiledBlocks = [];
        $pageDecls = [];

        // Collect valid @keyframes names first so animation-name references stay scoped per blog.
        foreach ($ast as $node) {
            if ($node['type'] === 'at-rule' && strtolower($node['name']) === 'keyframes') {
                $cleanName = $this->normalizeIdent($node['prelude']);
                if ($cleanName !== '' && preg_match('/^[a-zA-Z_-][a-zA-Z0-9_-]*$/', $cleanName)) {
                    $keyframeRenames[$cleanName] = 'y360b'.$blogId.'_'.$cleanName;
                }
            }
        }

        foreach ($ast as $node) {
            if ($ruleCount >= $maxRules) {
                $warnings[] = "Đã đạt giới hạn tối đa {$maxRules} quy tắc CSS.";
                break;
            }

            if ($node['type'] === 'at-rule') {
                $atName = strtolower($node['name']);
                if ($atName === 'media') {
                    if ($node['block'] === null) {
                        continue;
                    }
                    $mediaPrelude = $this->sanitizeMediaPrelude($node['prelude']);
                    if ($mediaPrelude === null) {
                        $warnings[] = 'Đã chặn @media không hợp lệ hoặc chứa biểu thức cấm.';
                        continue;
                    }
                    $innerRules = [];
                    foreach ($node['block'] as $child) {
                        if ($ruleCount >= $maxRules) {
                            $warnings[] = "Đã đạt giới hạn tối đa {$maxRules} quy tắc CSS.";
                            break;
                        }
                        if ($child['type'] !== 'rule') {
                            $warnings[] = 'Không cho phép lồng at-rule (@'.$child['name'].') trong @media.';
                            continue;
                        }
                        $rendered = $this->compileQualifiedRule($child, $blogId, $keyframeRenames, $warnings);
                        if ($rendered !== null) {
                            $innerRules[] = '    '.$rendered;
                            $ruleCount++;
                        }
                    }
                    if ($innerRules !== []) {
                        $compiledBlocks[] = '@media '.$mediaPrelude." {\n".implode("\n", $innerRules)."\n}";
                    }
                } elseif ($atName === 'keyframes') {
                    if ($node['block'] === null) {
                        continue;
                    }
                    $origName = $this->normalizeIdent($node['prelude']);
                    if (! isset($keyframeRenames[$origName])) {
                        $warnings[] = 'Tên @keyframes không hợp lệ.';
                        continue;
                    }
                    $frames = [];
                    foreach ($node['block'] as $step) {
                        if ($step['type'] !== 'rule') {
                            continue;
                        }
                        $stepSelector = $this->sanitizeKeyframeSelector($step['prelude']);
                        if ($stepSelector === null) {
                            continue;
                        }
                        $decls = $this->sanitizeDeclarations($step['declarations'] ?? [], $keyframeRenames, $warnings);
                        if ($decls !== []) {
                            $frames[] = '    '.$stepSelector.' { '.implode(' ', $decls).' }';
                        }
                    }
                    if ($frames !== []) {
                        $compiledBlocks[] = '@keyframes '.$keyframeRenames[$origName]." {\n".implode("\n", $frames)."\n}";
                        $ruleCount++;
                    }
                } else {
                    $warnings[] = 'Đã chặn @'.$atName.' vì lý do bảo mật (chỉ hỗ trợ @media và @keyframes).';
                }

                continue;
            }

            if ($node['type'] === 'rule') {
                $rendered = $this->compileQualifiedRule($node, $blogId, $keyframeRenames, $warnings);
                if ($rendered !== null) {
                    $compiledBlocks[] = $rendered;
                    $ruleCount++;
                    $pageDecls = [...$pageDecls, ...$this->pageBackground($node, $keyframeRenames)];
                }
            }
        }

        if ($compiledBlocks === []) {
            return [
                'css' => '',
                'hash' => hash('sha256', ''),
                'warnings' => array_values(array_unique($warnings)),
                'rule_count' => 0,
            ];
        }

        $body = implode("\n", $compiledBlocks);
        $scoped = "@scope (.y360-main) to (.platform-protected-island) {\n"
            .$body
            ."\n}";

        // Như Yahoo 360 cũ, nền khai cho `body` phủ cả trang chứ không chỉ khung blog. Nằm ngoài @scope nhưng
        // chỉ gồm thuộc tính nền: không thể ẩn, dời hay phủ khung của nền tảng; chân trang giữ nền sáng để đọc được.
        if ($pageDecls !== []) {
            $page = ".y360-shell:has(#blog-canvas[data-blog-id=\"{$blogId}\"])";
            $fixed = array_filter($pageDecls, fn (string $d) => str_contains($d, 'url(') || str_contains($d, 'gradient(')) !== [];
            // Ảnh nền cố định theo cửa sổ để phần trong và ngoài khung blog khớp liền nhau.
            if ($fixed) {
                $pageDecls[] = 'background-attachment: fixed;';
                $scoped = "#blog-canvas[data-blog-id=\"{$blogId}\"] { background-attachment: fixed; }\n".$scoped;
            }
            $scoped = $page.' { '.implode(' ', $pageDecls)." }\n".$page." .y360-footer { background: rgba(255, 255, 255, 0.92); }\n".$scoped;
        }

        return [
            'css' => $scoped,
            'hash' => hash('sha256', $scoped),
            'warnings' => array_values(array_unique($warnings)),
            'rule_count' => $ruleCount,
        ];
    }

    /**
     * Khai báo nền của quy tắc chọn đúng `body`, `html` hoặc `:root` (không kèm gì thêm).
     *
     * @return list<string>
     */
    private function pageBackground(array $rule, array $keyframeRenames): array
    {
        $selectors = $this->splitTopLevelCommas(trim($this->decodeCssEscapes((string) ($rule['prelude'] ?? ''))));
        if (array_filter($selectors, fn (string $s) => in_array(strtolower(trim($s)), ['body', 'html', ':root'], true)) === []) {
            return [];
        }
        $background = array_values(array_filter($rule['declarations'] ?? [], fn (array $d) => in_array(strtolower(trim($d['prop'])),
            ['background', 'background-color', 'background-image', 'background-repeat', 'background-size', 'background-position'], true)));
        $ignored = []; // đã cảnh báo khi biên dịch quy tắc chính

        return $this->sanitizeDeclarations($background, $keyframeRenames, $ignored);
    }

    /**
     * Tokenizer CSS chuẩn bỏ comment (nhưng giữ string) để vô hiệu hóa kỹ thuật chia tách từ khóa u/**\/rl.
     *
     * @return list<array{type: string, value: string}>
     */
    private function tokenize(string $css): array
    {
        $len = strlen($css);
        $tokens = [];
        $i = 0;

        while ($i < $len) {
            $ch = $css[$i];

            // Strip CSS comments outside quoted strings
            if ($ch === '/' && ($i + 1 < $len) && $css[$i + 1] === '*') {
                $end = strpos($css, '*/', $i + 2);
                $i = $end === false ? $len : $end + 2;

                continue;
            }

            // Quoted string
            if ($ch === '"' || $ch === "'") {
                $quote = $ch;
                $buf = $ch;
                $i++;
                while ($i < $len) {
                    $c = $css[$i];
                    $buf .= $c;
                    if ($c === '\\' && $i + 1 < $len) {
                        $buf .= $css[$i + 1];
                        $i += 2;

                        continue;
                    }
                    $i++;
                    if ($c === $quote) {
                        break;
                    }
                }
                $tokens[] = ['type' => 'string', 'value' => $buf];

                continue;
            }

            if ($ch === '{' || $ch === '}' || $ch === ';') {
                $tokens[] = ['type' => $ch, 'value' => $ch];
                $i++;

                continue;
            }

            if ($ch === '@' && $i + 1 < $len && (preg_match('/[a-zA-Z_-]/', $css[$i + 1]) || $css[$i + 1] === '\\')) {
                $start = $i;
                $i++;
                while ($i < $len && (preg_match('/[a-zA-Z0-9_-]/', $css[$i]) || $css[$i] === '\\')) {
                    if ($css[$i] === '\\' && $i + 1 < $len) {
                        $i += 2;
                    } else {
                        $i++;
                    }
                }
                $name = $this->decodeCssEscapes(substr($css, $start + 1, $i - $start - 1));
                $tokens[] = ['type' => 'at', 'value' => $name];

                continue;
            }

            // Collect raw chunk up to next structural char or quote/comment
            $buf = '';
            while ($i < $len) {
                $c = $css[$i];
                if ($c === '{' || $c === '}' || $c === ';' || $c === '"' || $c === "'") {
                    break;
                }
                if ($c === '/' && ($i + 1 < $len) && $css[$i + 1] === '*') {
                    break;
                }
                if ($c === '@' && $buf !== '') {
                    break;
                }
                if ($c === '\\' && $i + 1 < $len) {
                    // Preserve escape for decoder below
                    $buf .= $c.$css[$i + 1];
                    $i += 2;

                    continue;
                }
                $buf .= $c;
                $i++;
            }

            if ($buf === '' && $i < $len) {
                $buf = $css[$i];
                $i++;
            }

            if ($buf !== '') {
                $tokens[] = ['type' => 'raw', 'value' => $buf];
            }
        }

        return $tokens;
    }

    /**
     * Parse token stream thành cây AST (tối đa 3 tầng lồng nhau).
     *
     * @param  list<array{type: string, value: string}>  $tokens
     * @return list<array<string, mixed>>
     */
    private function parseStylesheet(array $tokens, int $depth, int &$cursor = 0): array
    {
        if ($depth > 3) {
            return [];
        }

        $nodes = [];
        $count = count($tokens);
        $prelude = '';

        while ($cursor < $count) {
            $tok = $tokens[$cursor];

            if ($tok['type'] === '}') {
                $cursor++;
                break;
            }

            if ($tok['type'] === 'at') {
                $prelude = '';
                $atName = $tok['value'];
                $cursor++;
                $atPrelude = '';
                while ($cursor < $count && ! in_array($tokens[$cursor]['type'], ['{', ';', '}'], true)) {
                    $atPrelude .= $tokens[$cursor]['value'];
                    $cursor++;
                }

                if ($cursor < $count && $tokens[$cursor]['type'] === ';') {
                    $cursor++;
                    $nodes[] = [
                        'type' => 'at-rule',
                        'name' => $atName,
                        'prelude' => trim($atPrelude),
                        'block' => null,
                    ];

                    continue;
                }

                if ($cursor < $count && $tokens[$cursor]['type'] === '{') {
                    $cursor++;
                    $children = $this->parseStylesheet($tokens, $depth + 1, $cursor);
                    $nodes[] = [
                        'type' => 'at-rule',
                        'name' => $atName,
                        'prelude' => trim($atPrelude),
                        'block' => $children,
                    ];

                    continue;
                }

                continue;
            }

            if ($tok['type'] === ';') {
                $prelude = '';
                $cursor++;

                continue;
            }

            if ($tok['type'] === '{') {
                $cursor++;
                $selector = trim($prelude);
                $prelude = '';

                // Look ahead: does block contain nested `{` or only declarations?
                [$blockNodes, $declarations] = $this->parseBlockBody($tokens, $depth + 1, $cursor);

                if ($blockNodes !== []) {
                    $nodes[] = [
                        'type' => 'rule',
                        'prelude' => $selector,
                        'block' => $blockNodes,
                        'declarations' => $declarations,
                    ];
                } else {
                    $nodes[] = [
                        'type' => 'rule',
                        'prelude' => $selector,
                        'block' => null,
                        'declarations' => $declarations,
                    ];
                }

                continue;
            }

            $prelude .= $tok['value'];
            $cursor++;
        }

        return $nodes;
    }

    /**
     * Parse nội dung bên trong `{ ... }` thành cả declarations hoặc keyframe/media nested rules.
     *
     * @param  list<array{type: string, value: string}>  $tokens
     * @return array{0: list<array<string, mixed>>, 1: list<array{prop: string, value: string}>}
     */
    private function parseBlockBody(array $tokens, int $depth, int &$cursor): array
    {
        $count = count($tokens);
        // Check depth-0 within this block to see if there is another '{' before the matching '}'
        $scan = $cursor;
        $braceDepth = 1;
        $hasNestedRules = false;
        while ($scan < $count && $braceDepth > 0) {
            if ($tokens[$scan]['type'] === '{') {
                $hasNestedRules = true;
                break;
            }
            if ($tokens[$scan]['type'] === '}') {
                $braceDepth--;
            }
            $scan++;
        }

        if ($hasNestedRules) {
            return [$this->parseStylesheet($tokens, $depth, $cursor), []];
        }

        $declarations = [];
        $buffer = '';
        while ($cursor < $count) {
            $tok = $tokens[$cursor];
            if ($tok['type'] === '}') {
                $cursor++;
                $this->pushDeclarationBuffer($buffer, $declarations);
                break;
            }
            if ($tok['type'] === ';') {
                $cursor++;
                $this->pushDeclarationBuffer($buffer, $declarations);
                $buffer = '';

                continue;
            }
            $buffer .= $tok['value'];
            $cursor++;
        }

        return [[], $declarations];
    }

    /**
     * @param  list<array{prop: string, value: string}>  $declarations
     */
    private function pushDeclarationBuffer(string $buffer, array &$declarations): void
    {
        $trimmed = trim($buffer);
        if ($trimmed === '') {
            return;
        }

        $colon = strpos($trimmed, ':');
        if ($colon === false) {
            return;
        }

        $prop = trim(substr($trimmed, 0, $colon));
        $val = trim(substr($trimmed, $colon + 1));

        if ($prop !== '' && $val !== '') {
            $declarations[] = [
                'prop' => strtolower($this->decodeCssEscapes($prop)),
                'value' => $this->decodeCssEscapes($val),
            ];
        }
    }

    /**
     * @param  array<string, mixed>  $rule
     * @param  array<string, string>  $keyframeRenames
     * @param  list<string>  $warnings
     */
    private function compileQualifiedRule(array $rule, int $blogId, array $keyframeRenames, array &$warnings): ?string
    {
        $selectors = $this->sanitizeAndPrefixSelectors((string) ($rule['prelude'] ?? ''), $blogId, $warnings);
        if ($selectors === []) {
            return null;
        }

        $decls = $this->sanitizeDeclarations($rule['declarations'] ?? [], $keyframeRenames, $warnings);
        if ($decls === []) {
            return null;
        }

        return implode(', ', $selectors).' { '.implode(' ', $decls).' }';
    }

    /**
     * Kiểm duyệt Selector & thực thi AST Prefixing + mapping BODY.blog_my/guestbook/profile_view.
     *
     * @param  list<string>  $warnings
     * @return list<string>
     */
    private function sanitizeAndPrefixSelectors(string $rawSelectorList, int $blogId, array &$warnings): array
    {
        $decoded = trim($this->decodeCssEscapes($rawSelectorList));
        if ($decoded === '') {
            return [];
        }

        $parts = $this->splitTopLevelCommas($decoded);
        $prefix = "#blog-canvas[data-blog-id=\"{$blogId}\"]";
        $safe = [];

        foreach ($parts as $sel) {
            $sel = preg_replace('/\s+/', ' ', trim($sel)) ?? '';
            if ($sel === '') {
                continue;
            }

            // Chặn tuyệt đối tác động vào Platform Shell / Protected Island
            if (preg_match('/\.(platform-shell|platform-protected-island)\b/i', $sel)) {
                $warnings[] = 'Đã chặn bộ chọn tác động vào khung bảo vệ nền tảng (.platform-shell / .platform-protected-island).';

                continue;
            }

            // Chặn toàn bộ attribute selector trừ 2 thuộc tính an toàn được phép
            if (str_contains($sel, '[')) {
                $withoutAllowed = preg_replace(
                    '/\[(data-module-type|data-page-context)\s*=\s*["\']?[a-zA-Z0-9_-]+["\']?\]/i',
                    '',
                    $sel
                ) ?? $sel;

                if (str_contains($withoutAllowed, '[')) {
                    $warnings[] = 'Đã chặn bộ chọn thuộc tính [...] để chống rò rỉ dữ liệu qua CSS.';

                    continue;
                }
            }

            if (preg_match('/[<>\\\\{};]/', $sel) || preg_match('/url\s*\(/i', $sel)) {
                $warnings[] = 'Đã loại bỏ bộ chọn chứa ký tự không an toàn.';

                continue;
            }

            // Map các selector kinh điển Yahoo! 360° Plus -> #blog-canvas context
            $mapped = $this->remapLegacyRootSelector($sel, $prefix);
            $safe[] = $mapped;
        }

        return $safe;
    }

    private function remapLegacyRootSelector(string $sel, string $prefix): string
    {
        $contextMap = [
            '/^body\.blog_my\b/i' => $prefix.'[data-page-context="home"]',
            '/^body\.guestbook\b/i' => $prefix.'[data-page-context="guestbook"]',
            '/^body\.profile_view\b/i' => $prefix.'[data-page-context="profile"]',
        ];

        foreach ($contextMap as $pattern => $replacement) {
            if (preg_match($pattern, $sel)) {
                return preg_replace($pattern, $replacement, $sel) ?? $prefix;
            }
        }

        if (preg_match('/^(?:html|body|:root)(?=\s|$|:|\.|#)/i', $sel)) {
            $replaced = preg_replace('/^(?:html|body|:root)\b/i', $prefix, $sel) ?? $prefix;

            return trim($replaced) === '' ? $prefix : $replaced;
        }

        if (preg_match('/^#blog-canvas(?=\s|$|:|\.|\[)/i', $sel)) {
            return preg_replace('/^#blog-canvas\b/i', $prefix, $sel) ?? $prefix;
        }

        return $prefix.' '.$sel;
    }

    /**
     * @param  list<array{prop: string, value: string}>  $declarations
     * @param  array<string, string>  $keyframeRenames
     * @param  list<string>  $warnings
     * @return list<string>
     */
    private function sanitizeDeclarations(array $declarations, array $keyframeRenames, array &$warnings): array
    {
        $result = [];

        foreach ($declarations as $decl) {
            $prop = strtolower(trim($decl['prop']));
            $val = trim($decl['value']);

            if (! in_array($prop, self::ALLOWED_PROPERTIES, true)) {
                $warnings[] = "Đã bỏ thuộc tính không nằm trong danh sách trắng: {$prop}.";

                continue;
            }

            // Chặn !important? Cho phép !important trên thuộc tính hợp lệ vì trong @scope vẫn bị cô lập.
            // Kiểm tra vector thực thi mã & đọc DOM
            if (preg_match('/(expression\s*\(|javascript\s*:|vbscript\s*:|behavior\s*:|-moz-binding|@import|attr\s*\(|image-set\s*\()/i', $val)) {
                $warnings[] = "Đã chặn giá trị nguy hiểm trong thuộc tính {$prop}.";

                continue;
            }

            if ($prop === 'z-index') {
                $maxZ = (int) config('yahoo360.max_custom_css_z_index', 50);
                if (! preg_match('/^(-?\d+)(?:\s*!important)?$/i', $val, $zm)) {
                    $warnings[] = 'Giá trị z-index phải là số nguyên.';

                    continue;
                }
                $num = (int) $zm[1];
                if ($num > $maxZ || $num < -10) {
                    $warnings[] = "Đã chặn z-index={$num} vượt trần an toàn (-10..{$maxZ}).";

                    continue;
                }
            }

            // Validate mọi hàm url(...) trong value
            $sanitizedVal = $this->sanitizeUrlsInValue($val, $prop, $warnings);
            if ($sanitizedVal === null) {
                continue;
            }

            if ($prop === 'animation-name' && isset($keyframeRenames[$sanitizedVal])) {
                $sanitizedVal = $keyframeRenames[$sanitizedVal];
            } elseif ($prop === 'animation') {
                foreach ($keyframeRenames as $orig => $renamed) {
                    $sanitizedVal = preg_replace('/\b'.preg_quote($orig, '/').'\b/', $renamed, $sanitizedVal) ?? $sanitizedVal;
                }
            }

            $result[] = "{$prop}: {$sanitizedVal};";
        }

        return $result;
    }

    /**
     * Chỉ cho phép url(...) trỏ tới ảnh/asset nội bộ nền tảng (/storage/, /static/saola/) hoặc trusted origin.
     *
     * @param  list<string>  $warnings
     */
    private function sanitizeUrlsInValue(string $value, string $prop, array &$warnings): ?string
    {
        if (! preg_match('/\burl\s*\(/i', $value)) {
            return $value;
        }

        $invalid = false;
        $rewritten = preg_replace_callback(
            '/\burl\s*\(\s*([^)]*)\s*\)/i',
            function (array $m) use (&$invalid): string {
                $rawInner = trim($m[1]);
                if (
                    (str_starts_with($rawInner, '"') && str_ends_with($rawInner, '"'))
                    || (str_starts_with($rawInner, "'") && str_ends_with($rawInner, "'"))
                ) {
                    $rawInner = substr($rawInner, 1, -1);
                }

                $url = trim($this->decodeCssEscapes($rawInner));
                if (! $this->isTrustedMediaUrl($url)) {
                    $invalid = true;

                    return '';
                }

                return 'url("'.str_replace('"', '', $url).'")';
            },
            $value
        );

        if ($invalid || $rewritten === null) {
            $warnings[] = "Đã chặn url(...) trỏ ra ngoài miền nội bộ trong thuộc tính {$prop}.";

            return null;
        }

        return $rewritten;
    }

    private function isTrustedMediaUrl(string $url): bool
    {
        if ($url === '' || preg_match('/[\x00-\x20]/', $url) || str_contains($url, '..') || str_starts_with($url, '//')) {
            return false;
        }

        if (str_starts_with($url, '/storage/') || str_starts_with($url, '/static/saola/')) {
            return true;
        }

        $parsed = parse_url($url);
        if (! is_array($parsed) || ! isset($parsed['scheme'], $parsed['host'])) {
            return false;
        }

        $scheme = strtolower($parsed['scheme']);
        if (! in_array($scheme, ['http', 'https'], true)) {
            return false;
        }

        $host = strtolower($parsed['host']);
        $allowedHosts = [];

        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        if (is_string($appHost) && $appHost !== '') {
            $allowedHosts[] = strtolower($appHost);
        }

        foreach ((array) config('yahoo360.trusted_media_origins', []) as $origin) {
            $originHost = parse_url((string) $origin, PHP_URL_HOST) ?: (string) $origin;
            if ($originHost !== '') {
                $allowedHosts[] = strtolower($originHost);
            }
        }

        return in_array($host, $allowedHosts, true);
    }

    private function sanitizeMediaPrelude(string $prelude): ?string
    {
        $decoded = strtolower(trim($this->decodeCssEscapes($prelude)));
        if ($decoded === '' || preg_match('/[;{}\\\\@]|url\s*\(|expression/i', $decoded)) {
            return null;
        }

        if (! preg_match('/^[a-z0-9\s(),:\-\.]+$/i', $decoded)) {
            return null;
        }

        // Verify all alphabetic identifiers belong to safe media query keywords or units
        preg_match_all('/[a-z-]+/i', $decoded, $matches);
        $allowedWithUnits = [...self::ALLOWED_MEDIA_TOKENS, 'px', 'em', 'rem'];
        foreach ($matches[0] as $word) {
            if (preg_match('/^\d+(px|em|rem)$/i', $word)) {
                continue;
            }
            if (! in_array(strtolower($word), $allowedWithUnits, true)) {
                return null;
            }
        }

        return $decoded;
    }

    private function sanitizeKeyframeSelector(string $prelude): ?string
    {
        $decoded = strtolower(trim($this->decodeCssEscapes($prelude)));
        $parts = $this->splitTopLevelCommas($decoded);
        $clean = [];
        foreach ($parts as $p) {
            $p = trim($p);
            if ($p === 'from' || $p === 'to' || preg_match('/^(?:100|\d{1,2}(?:\.\d+)?)%$/', $p)) {
                $clean[] = $p;
            } else {
                return null;
            }
        }

        return $clean === [] ? null : implode(', ', $clean);
    }

    private function normalizeIdent(string $value): string
    {
        return trim($this->decodeCssEscapes($value));
    }

    /**
     * Giải mã CSS escape (\HHHHHH[space] và \c) để chặn qua mặt bằng mã hóa Unicode như \75\72\6c.
     */
    public function decodeCssEscapes(string $input): string
    {
        $result = preg_replace_callback(
            '/\\\\([0-9a-fA-F]{1,6})[ \t\r\n\f]?/',
            static function (array $m): string {
                $codePoint = hexdec($m[1]);
                if ($codePoint <= 0 || $codePoint > 0x10FFFF || ($codePoint >= 0xD800 && $codePoint <= 0xDFFF)) {
                    return "\u{FFFD}";
                }

                return mb_chr($codePoint, 'UTF-8') ?: '';
            },
            $input
        ) ?? $input;

        return preg_replace('/\\\\([^\r\n\f0-9a-fA-F])/', '$1', $result) ?? $result;
    }

    /**
     * @return list<string>
     */
    private function splitTopLevelCommas(string $input): array
    {
        $parts = [];
        $buf = '';
        $paren = 0;
        $bracket = 0;
        $quote = null;
        $len = strlen($input);

        for ($i = 0; $i < $len; $i++) {
            $ch = $input[$i];
            if ($quote !== null) {
                $buf .= $ch;
                if ($ch === '\\' && $i + 1 < $len) {
                    $buf .= $input[++$i];
                } elseif ($ch === $quote) {
                    $quote = null;
                }

                continue;
            }
            if ($ch === '"' || $ch === "'") {
                $quote = $ch;
                $buf .= $ch;
            } elseif ($ch === '(') {
                $paren++;
                $buf .= $ch;
            } elseif ($ch === ')' && $paren > 0) {
                $paren--;
                $buf .= $ch;
            } elseif ($ch === '[') {
                $bracket++;
                $buf .= $ch;
            } elseif ($ch === ']' && $bracket > 0) {
                $bracket--;
                $buf .= $ch;
            } elseif ($ch === ',' && $paren === 0 && $bracket === 0) {
                $parts[] = $buf;
                $buf = '';
            } else {
                $buf .= $ch;
            }
        }
        $parts[] = $buf;

        return $parts;
    }
}
