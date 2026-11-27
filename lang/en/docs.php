<?php

return array (
  'router' => 
  array (
    'meta' => 
    array (
      'title' => 'Router & PageCache - Seamless Client Navigation | Saola Docs',
      'description' => 'Saola router and PageCache subsystem: Instant page transitions without reload, view state retention, and browser history management.',
      'keywords' => 'saola router, pagecache, spa navigation, client routing, history state',
    ),
    'hero' => 
    array (
      'kicker' => 'RUNTIME',
      'title' => 'Router & PageCache.',
      'desc' => 'Three entry paths converge into a single route dispatch handler: initial page load, SPA link clicks, and browser history events. LRU PageCache and layout diffing ensure smooth transitions without unnecessary re-renders.',
    ),
    'section1' => 
    array (
      'kicker' => 'Routing & caching',
      'title' => 'Back navigation makes no network calls.',
      'desc' => 'Three entry paths converge into one route handler: first boot, link interceptor, and browser history events. The router checks PageCache before attempting any render or fetch.',
      'card1_title' => 'LRU PageCache',
      'card1_desc' => 'The cache key is the request URI consisting of path and query, excluding fragments. A <code>pop</code> navigation hitting a cache entry restores DOM, resumes state, and completes without fetch or re-render.',
      'card2_title' => 'Layout chain diffing',
      'card2_desc' => 'The incoming layout hierarchy is compared against the currently mounted chain. Shared layout segments are retained as-is, replacing only mutated subtrees.',
      'card3_title' => 'beforeEach · afterEach',
      'card3_desc' => 'Navigation guards execute after route match and before DOM mount, allowing cancellation or programmatic redirection.',
      'card4_title' => 'Link bypass escapes',
      'card4_desc' => 'Targets other than <code>_self</code>, <code>download</code> attributes, custom protocols, or <code>data-nav="disabled"</code> let the browser handle navigation naturally.',
    ),
    'section2' => 
    array (
      'kicker' => 'Programmatic Control',
      'title' => 'Core methods of <code>App.Router</code>',
      'desc' => 'Within controllers or event handlers, you can programmatically navigate or intercept transitions:',
      'push' => 'Navigates to a new URL, pushes to browser history, and triggers view fetch/render.',
      'replace' => 'Replaces current URL in location bar without pushing an extra history entry.',
      'back' => 'Navigates back, prioritizing restoration from LRU PageCache.',
      'before_each' => 'Registers a global navigation guard receiving <code>(to, from)</code>, returning <code>false</code> to abort or a URL string to redirect.',
      'after_each' => 'Fires after a view has successfully mounted or resumed (ideal for scroll restore, analytics, or TOC highlight sync).',
      'current' => 'Returns active route descriptor: <code>path</code>, <code>params</code>, <code>query</code>.',
    ),
    'note' => 'Beyond Router, Saola runtime includes shared client services such as <code>App.Event</code>, <code>App.Store</code>, <code>App.Storage</code>, <code>App.Http</code>, and <code>App.Head</code>. Explore the full catalog in the next section.',
    'next' => 
    array (
      'label' => 'Next up',
      'title' => 'Client services',
      'button' => 'Continue reading →',
    ),
  ),
  'status' => 
  array (
    'meta' => 
    array (
      'title' => 'Project Status & Known Limitations - Saola Docs',
      'description' => 'Current implementation status of Saola Ecosystem: Completed capabilities, known constraints, and upcoming roadmap.',
      'keywords' => 'saola status, project status, known limitations, roadmap, saola ecosystem status',
    ),
    'hero' => 
    array (
      'kicker' => 'STATUS',
      'title' => 'Known limitations.',
      'desc' => 'The project is currently establishing its core foundation. This document explicitly outlines what is ready and what is currently incomplete to save you investigative time.',
    ),
    'section' => 
    array (
      'kicker' => 'Clear status',
      'title' => 'What is working, what is in progress.',
      'desc' => 'The framework is in foundational architecture stages. The items below detail verified capabilities alongside active limitations.',
      'completed_title' => 'Fully operational',
      'item1' => 'Blade SSR with hydration, layout hierarchies, and block outlets.',
      'item2' => 'Marker-based reactive updates: conditionals, loops, output interpolation, and two-way binding.',
      'item3' => 'Foreach slot reconciliation with DOM element cleanup upon removal.',
      'item4' => 'SPA routing with layout diffing and LRU PageCache back/forward navigation.',
      'item5' => 'Full view lifecycle tracking and ref-counted resource cleanup.',
      'item6' => 'Four contexts with decoupled routes, registries, and asset bundles.',
      'limits_title' => 'Known limitations',
      'note' => 'This list is sourced directly from verified test fixtures and the runtime contract. Solved items are removed systematically.',
    ),
    'next' => 
    array (
      'label' => 'Next up',
      'title' => 'Component library',
      'button' => 'Continue reading →',
    ),
    'limits' => 
    array (
      'l1_key' => '<code class="directive-token">foreach</code> reference change',
      'l1_desc' => 'Slots are only reused when item references remain unchanged, so refetches reconstruct rows. Workaround: loop over stable IDs and pass data via props.',
      'l2_key' => 'Nested <code class="directive-token">bind</code>',
      'l2_desc' => '<code>bind(a.b)</code> reads values but does not reverse-bind or react to mutations — setters and subscriptions exist exclusively at flat root keys.',
      'l3_key' => 'Whitespace boundaries at @ssr / @verbatim',
      'l3_desc' => 'JavaScript output preserves indentation, line breaks, and empty lines identically to Blade, ensuring parity between SSR and CSR re-render. Boundary offsets remain only around <code>@ssr</code> (server-only by design) and <code>@verbatim</code> blocks stripped prior to parsing.',
      'l4_key' => '<code>&lt;style scoped&gt;</code> on initial paint',
      'l4_desc' => 'Scoped styles are not embedded in server-delivered HTML; they are injected during client hydration even though elements already possess scope classes. Above-the-fold content may flash unstyled briefly. Use global CSS for above-the-fold until SSR asset manifests arrive.',
      'l5_key' => 'Character <code>&gt;</code> inside <code class="directive-token">class</code>',
      'l5_desc' => 'Expressions containing greater-than symbols prematurely close tags in Blade output. Rewriting with alternative comparisons bypasses the issue.',
      'l6_key' => '<code class="directive-token">show</code> collision with Blade',
      'l6_desc' => 'Laravel natively defines <code>@show</code> to close a section and yield immediately, intercepting Saola directive and corrupting section stacks. Use <code>@class</code> with visibility helper classes instead.',
      'l7_key' => '<code class="directive-token">computed</code> during SSR',
      'l7_desc' => 'This directive is emitted exclusively in JavaScript; Blade has no declaration causing undefined variables in server render. Use inline derived template expressions instead.',
      'l8_key' => 'Modifiers in Blade output',
      'l8_desc' => 'Event modifiers emit correctly only on JavaScript output; Blade output may produce redundant attributes.',
      'l9_key' => '<code class="directive-token">yield</code> nested in inline tags',
      'l9_desc' => 'Only accepted as direct children of container elements. Nested inside <code>&lt;p&gt;&lt;span&gt;</code>, Blade resolves correctly while JS outputs raw text <code>@yield(\'name\')</code>.',
      'l10_key' => '<code class="directive-token">forelse</code> unimplemented',
      'l10_desc' => 'Documented but compiler does not implement: preserved as raw text in both branches, generating invalid PHP and 500 errors. Use <code>@foreach</code> with a conditional empty block instead.',
      'l11_key' => 'Block names with hyphens',
      'l11_desc' => '<code>@useBlock(\'lab-aside\')</code> is parsed by Blade but skipped by JS, turning into raw text and dropping outlets on CSR. Hyphenated <code>@yield</code> works fine. Use hyphen-free block names.',
      'l12_key' => 'Dot notation on array state',
      'l12_desc' => '<code>row.id</code> compiles to <code>$row-&gt;id</code> in Blade, but state in <code>@states</code> is a PHP array — crashing SSR while CSR functions. Bracket notation (<code>row[\'id\']</code>) works reliably on both sides.',
      'l13_key' => '<code class="directive-token">yield</code> on layout reuse',
      'l13_desc' => 'SPA navigation between pages sharing a layout constructs a duplicate yield marker pair rather than claiming the existing one, causing old section contents to linger alongside new content.',
      'l14_key' => 'Unmarked fragments',
      'l14_desc' => 'Compiler does not emit markers for fragments in Blade, preventing hydration. Component markers have stable IDs.',
      'l15_key' => 'Unified API prefix',
      'l15_desc' => 'Context owns API prefixing; Laravel registers endpoints under <code>/api/...</code>.',
    ),
  ),
  'build' => 
  array (
    'meta' => 
    array (
      'title' => 'Build, CLI and Configuration - Saola Docs',
      'description' => 'Guide to Saola tooling and CLI: sao-compile commands, watch mode, context bundles, CSS/JS optimization, and configuration.',
      'keywords' => 'saola build, saola cli, sao-compile, build pipeline, bundler, saola config',
    ),
    'hero' => 
    array (
      'kicker' => 'OPERATIONS',
      'title' => 'Build, CLI and configuration.',
      'desc' => 'Two decoupled phases: view compilation then asset bundling, backed by four configuration files, a 3-tier test harness, and unified dev scripts.',
    ),
    'section1' => 
    array (
      'kicker' => 'Two stages, one command',
      'title' => 'Compile views, then bundle.',
      'desc' => 'Stage 1 compiles <code>.sao</code> into Blade and TypeScript. Stage 2 runs Vite to package TypeScript into context-specific bundles. Template tweaks avoid full bundle rebuilds.',
      'pipeline_title' => 'Lifecycle of a file',
      'pipeline_map_comment' => '(view map: name -> component)',
      'pipeline_bundle_comment' => '(context bundle: Vite/Rollup)',
      'pipeline_desc' => 'The starter serves views from <code>web/themes/default/views</code> and logic from <code>web/app</code>. Layouts, modules, and components derive automatically from active context base paths.',
      'config_title' => 'Configuration files',
    ),
    'section2' => 
    array (
      'kicker' => 'Testing & infrastructure',
      'title' => 'Contracts are verified against themselves.',
      'card1_title' => 'Vitest on jsdom',
      'card1_desc' => 'Runtime unit tests verify foreach reconciliation, hydration marker claiming, and teardown cleanup on virtual DOM.',
      'card2_title' => 'Real compile and DOM assertion',
      'card2_desc' => 'Fixture <code>.sao</code> files are compiled using the real PHP compiler and asserted in jsdom. This represents the ultimate source of truth.',
      'card3_title' => 'Layered PHPUnit tests',
      'card3_desc' => 'Separated Unit and Feature suites verify controller outputs, response shapes, and HTTP status codes.',
      'card4_tag' => 'Infra',
      'card4_title' => 'Docker Compose',
      'card4_desc' => 'PostgreSQL 15 and Redis 7 with two admin GUIs, provisioned in a single command for local development.',
      'tip' => 'Test fixtures preserve the <em>actual compiler output</em>. Handcrafted expectations blind tests to the very code generation step they protect.',
    ),
    'commands' => 
    array (
      'sao_compile' => 'Compile views of a context; <code>all</code> for every context',
      'sao_watch' => 'Watch mode during development',
      'npm_build' => 'Compile views then vite build into <code>public/static/saola/web/js</code>',
      'npm_dev' => 'Concurrently run artisan serve, vite and client watcher',
    ),
    'pipeline_box_title' => 'one view, two outputs',
    'configs' => 
    array (
      'sao_config' => 'Paths and context declarations for CLI compiler',
      'config_sao' => 'PHP-side configuration: contexts, options, feature flags',
      'config_spa' => 'SPA runtime configuration: mode, debug, router',
      'vite_config' => 'Entry points, aliases, and output directory',
    ),
    'pipeline_map_comment' => '(view map: name -> component)',
    'pipeline_bundle_comment' => '(context bundle: Vite/Rollup)',
  ),
  'client_services' => 
  array (
    'meta' => 
    array (
      'title' => 'Client Services - Saola Docs',
      'description' => 'Collection of built-in client services in Saola: HttpService, StorageService, EventBus, HeadService and component usage.',
      'keywords' => 'saola client services, httpservice, storage, eventbus, headservice, client runtime services',
    ),
    'hero' => 
    array (
      'kicker' => 'RUNTIME',
      'title' => 'Client services.',
      'desc' => 'The runtime exposes all shared services under the global <code>App</code> namespace. They are directly callable in any view <code>&lt;script setup&gt;</code> without imports.',
    ),
    'table' => 
    array (
      'kicker_badge' => 'REFERENCE TABLE',
      'kicker' => 'Inside App',
      'title' => 'Thirteen dedicated services.',
      'cat_comm' => 'communication',
      'cat_state' => 'state',
      'cat_storage' => 'storage',
      'cat_net' => 'network',
      'cat_nav' => 'navigation',
      'cat_view' => 'view',
      'cat_doc' => 'document',
      'cat_hydrate' => 'hydration',
      'cat_util' => 'utility',
      'event_desc' => 'Pub/sub bus. The sole channel for child views to notify parents without cross-references.',
      'store_desc' => 'In-memory reactive key-value store shared across views. Unlike view state, it persists across view transitions.',
      'storage_desc' => 'Wraps <code>localStorage</code>: supports TTL, change events, and full store import/export.',
      'http_desc' => 'HTTP client built on <code>fetch</code>.',
      'api_desc' => 'Layer above <code>App.Http</code> with knowledge of api context prefixes and response contracts.',
      'router_desc' => 'SPA navigation: path to component matching, history pushing, and page caching.',
      'view_desc' => 'Resolves and builds views by path for manual mounting.',
      'registry_desc' => 'Map of view paths to factories generated by the compiler at build time.',
      'head_desc' => 'Sole authority for mutating <code>&lt;head&gt;</code>: title, meta, link tags. Automatically reverts prior page tags on transition.',
      'marker_desc' => 'Marker registry: comment nodes designating reactive regions for hydration anchors.',
      'helper_desc' => 'JavaScript port of PHP helpers, ensuring expressions execute identically on both sides.',
      'logger_desc' => 'Leveled logger, disabled in production.',
      'devtools_desc' => 'Emits internal debug events: state changes, view mounts, marker reconciliation.',
    ),
    'section2' => 
    array (
      'kicker_badge' => 'IN PRACTICE',
      'kicker' => 'Child to parent',
      'title' => '<code>App.Event</code> is the sole upward path.',
      'desc' => 'Props flow strictly down from parent to child. Upward notifications use the bus — parent subscribes on mount and disposes on destroy.',
      'note' => '<code>on()</code> returns an unsubscribe function. Failing to call it on destroy keeps listeners alive after page transitions, causing silent memory leaks.',
    ),
    'comparison' => 
    array (
      'title' => 'When to use what',
      'item1_key' => 'View-scoped private data',
      'item1_val' => '<code>@states</code> — dies with view, as intended',
      'item2_key' => 'Shared across views, discarded on reload',
      'item2_val' => '<code>App.Store</code>',
      'item3_key' => 'Must survive page reloads',
      'item3_val' => '<code>App.Storage</code>',
      'item4_key' => 'Fire-and-forget event notification',
      'item4_val' => '<code>App.Event</code>',
    ),
    'internal' => 
    array (
      'kicker_badge' => 'INTERNAL SERVICES',
      'kicker' => 'Hidden from App',
      'title' => 'Running behind the scenes via internal mechanisms.',
      'desc' => 'Several heavy-lifting services are intentionally kept private from views. They operate through lifecycle hooks, generated compiler calls, or specialized tags.',
      'asset' => '<code>AssetManager</code> lazy loads css/js',
      'block' => '<code>BlockManager</code> merges layout slots',
      'section' => '<code>SectionManager</code> collects named content',
      'dom' => '<code>DomService</code> patches DOM during hydration',
      'foreach' => '<code>ForeachSlotCache</code> reuses looped DOM slots',
      'element' => '<code>ElementManager</code> wraps native elements',
    ),
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'Build, CLI & Configuration',
      'button' => 'Read Next →',
    ),
  ),
  'runtime' => 
  array (
    'meta' => 
    array (
      'title' => 'Runtime, DOM Ownership & Lifecycle - Saola Docs',
      'description' => 'Saola runtime principles: DOM ownership over SSR markup, non-destructive hydration claiming, and deterministic resource release.',
      'keywords' => 'saola runtime, dom ownership, hydration, client lifecycle, memory management',
    ),
    'hero' => 
    array (
      'kicker' => 'DOM ownership & lifecycle',
      'title' => 'Never re-render what already exists.',
      'desc' => 'Hydration is verified mounting: claiming server-delivered DOM, attaching reactive behaviors, and isolated patching for mismatches.',
    ),
    'phases' => 
    array (
      'ssr_title' => 'Blade delivers complete initial HTML.',
      'ssr_desc' => 'Layouts, blocks, inclusions, and children are in place. The boot payload supplies view ID, route metadata, and context configs.',
      'reactive_title' => 'State updates wake only dependent markers.',
      'reactive_desc' => 'Mutations are batched per animation frame. Reactive subtrees re-render within their bounding markers and clean up displaced DOM.',
      'cache_title' => 'Back navigation skips unnecessary fetching.',
      'cache_desc' => 'Views pause, detach from the DOM into PageCache, retain internal state, and resume with restored scroll position on popstate.',
      'claim_title' => 'Runtime claims existing DOM in place.',
      'claim_desc' => 'Markers and stable identities are reconciled. State, event listeners, and subscriptions attach once without tree replacement.',
    ),
    'lifecycle' => 
    array (
      'kicker' => 'Bounded resource lifecycles',
      'title' => 'An observable state machine.',
      'created' => 'Declarations of state, render factories, and component chains.',
      'active' => 'Mounted in DOM, active event listeners and subscriptions.',
      'paused' => 'DOM detached, marked dirty for resumption.',
      'destroyed' => 'Aborted events, cancelled timers/RAF, and released DOM nodes.',
    ),
    'contracts' => 
    array (
      'c1_title' => 'Every node has an anchor point',
      'c1_desc' => 'Wrappers, expressions, components, and children mount through insertion points to eliminate unanchored appends.',
      'c2_title' => 'Views clean up their owned nodes',
      'c2_desc' => 'Child views, block contents, and scoped assets align strictly with owner lifecycles.',
      'c3_title' => 'Mismatches are locally isolated',
      'c3_desc' => 'Hydration issues trigger targeted re-renders rather than destructive whole-document resets.',
      'c4_title' => 'Registries bind per-request',
      'c4_desc' => 'Route-to-component mappings resolve within active requests, immune to cross-request state pollution under Octane workers.',
    ),
    'next' => 
    array (
      'label' => 'Next up',
      'title' => 'Lifecycle & markers',
      'button' => 'Continue reading →',
    ),
  ),
  'services' => 
  array (
    'meta' => 
    array (
      'title' => 'Services & Business Layer - Saola Docs',
      'description' => 'Service layer architecture in Saola: Encapsulating business logic, sharing between Web and API controllers, and dependency injection.',
      'keywords' => 'saola service, business logic, service layer, dependency injection laravel, service controller',
    ),
    'hero' => 
    array (
      'kicker' => 'BACKEND',
      'title' => 'Services and business layer.',
      'desc' => 'Controllers handle HTTP requests and responses. All business rules live inside Services, and Services never query tables directly — they delegate to Repositories.',
    ),
    'section1' => 
    array (
      'kicker' => 'Four layers, distinct responsibilities',
      'title' => 'Each tier only knows the one directly below.',
      'desc' => 'Request flow strictly follows this hierarchy. Skipping layers breeds technical debt: controllers calling models, or services hand-rolling SQL queries.',
      'controller' => 'Receives request, invokes service, returns response. Zero business logic.',
      'service' => 'Business rules, orchestrating multiple repositories, emitting events.',
      'repository' => 'All data persistence and queries. The sole layer aware of models.',
      'model' => 'Tables, relations, casting. Pure Eloquent augmented with core traits.',
    ),
    'section2' => 
    array (
      'kicker' => 'Interfaces first, implementation second',
      'title' => 'Modules bind their own interfaces.',
      'desc' => 'Controllers inject <code>UserServiceInterface</code> via constructors, never concrete classes. Swapping implementations requires changing one line in the service provider.',
    ),
    'section3' => 
    array (
      'kicker' => 'Where business logic lives',
      'title' => 'Services receive repositories, never raw models.',
      'desc' => '<code>Saola\\Core\\Services\\Service</code> comes equipped with three traits: <code>EventMethods</code> for <code>on()</code>/<code>trigger()</code>, <code>MagicMethods</code> for dynamic access, and <code>SmartInit</code> for concise dependency initialization.',
      'note' => '<code>static::on()</code> registers hooks by event NAME, not object instance — allowing external modules to listen to <code>user.created</code> without knowing <code>UserService</code> exists. This is how modules decouple cleanly.',
      'built_in_title' => 'Built-in Core Services',
      'base_service' => 'Service bundled with <code>CRUDMethods</code> for standard CRUD requirements.',
      'module_service' => 'Inspects module registry: slugs, prefixes, permissions, and display titles.',
      'view_service' => 'Resolves view paths for the current rendering context.',
      'theme_service' => 'Resolves active themes and asset URLs.',
      'note_return' => 'Services <strong>never</strong> return raw models upward. Return Masks or sanitized arrays — see Mask &amp; collections.',
    ),
  ),
  'compiler' => 
  array (
    'meta' => 
    array (
      'title' => 'Saola Compiler - One AST, Two Synchronized Outputs',
      'description' => 'Discover the Saola compiler: parses .sao templates into a single AST and generates perfectly synchronized Blade SSR and TypeScript CSR code.',
      'keywords' => 'saola compiler, ast, blade generator, typescript generator, ssr csr sync, single source',
    ),
    'hero' => 
    array (
      'kicker' => 'Source synchronization',
      'title' => 'One AST.<br><em>Two synchronized outputs.</em>',
      'desc' => 'The compiler does more than translate syntax. It preserves the semantic integrity of the view between Blade SSR and the JavaScript runtime.',
    ),
    'semantics' => 
    array (
      'kicker' => 'Easily Confused Concepts',
      'title' => 'Include creates views.<br>Children creates positions.',
      'include_title' => 'Mounting another view',
      'include_desc' => '<code class="directive-token">include</code> resolves a component from the registry, creates a child ViewController, and manages its lifecycle.',
      'include_li1' => 'Distinct view identity',
      'include_li2' => 'Independent data and props',
      'include_li3' => 'Can be nested recursively',
      'children_title' => 'Deferring render placement',
      'children_desc' => '<code class="directive-token">children</code> acts as a lazy outlet. Content is not appended eagerly; it renders when traversal encounters the directive.',
      'children_li1' => 'Retains caller context',
      'children_li2' => 'Preserves DOM order',
      'children_li3' => 'Hydrates and rerenders with identical contracts',
      'root_title' => 'Outermost view remains a view',
      'root_desc' => 'Root AST nodes do not automatically become children. When resolved by route or include, they form a view with proper wrappers and lifecycles.',
      'root_li1' => 'Direct route mounting',
      'root_li2' => 'Composable child mounting',
      'root_li3' => 'Unambiguous ownership boundaries',
    ),
    'directives' => 
    array (
      'kicker' => 'Identical Meaning Across Both Ends',
      'title' => 'Templates are contracts,<br>not raw HTML strings.',
      'extends' => 'Resolves layout hierarchy chain',
      'block' => 'Registers and mounts content into layout outlet',
      'include' => 'Instantiates child view from active registry',
      'children' => 'Renders lazy child content at declared slot',
      'if_for' => 'Creates reactive region with stable comment markers',
      'click_bind' => 'Binds DOM events and state dependencies',
    ),
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'Structure of .sao Files',
      'button' => 'Read Next →',
    ),
  ),
  'core_kit' => 
  array (
    'meta' => 
    array (
      'title' => 'Core Kit - Saola Docs',
      'description' => 'Fundamental infrastructure of Saola: Router, Service Container, Event Dispatcher, Middleware, and core package ecosystem.',
      'keywords' => 'saola core kit, laravel core, service container, event dispatcher',
    ),
    'hero' => 
    array (
      'kicker' => 'BACKEND',
      'title' => 'Core Infrastructure.',
      'desc' => 'Beyond the four application layers, core ships with foundational engines: view engine, cache, queues, email, i18n, HTTP client, files, and async tasks.',
    ),
    'engines' => 
    array (
      'kicker' => 'Where views resolve',
      'title' => 'Engines power every request.',
      'desc' => 'This subsystem runs underneath every request. <code>ViewContextManager</code> provisions system variable tables, while <code>ViewPathResolver</code> turns <code>__layout__ + \'docs\'</code> into real file paths.',
      'vc_manager' => 'Maintains context configuration and constructs path variable tables',
      'vc_registry' => 'Request-scoped context registry — prevents Octane state leaks',
      'vp_resolver' => 'Resolves view path variables to physical files',
      'view_engine' => 'Renders views and manages server-side lifecycle',
      'view_data' => 'Aggregates view data payload including hydration state',
      'cache_engine' => 'Domain-scoped normalized caching — powers repository <code>CacheAction</code>',
      'shortcode' => 'User content shortcodes: <code>add</code>, <code>remove</code>, <code>apply</code>',
      'dcrypt' => 'Two-way encryption/decryption for sensitive reversible data',
      'jsondata' => 'Read/write JSON structures as lightweight data stores',
    ),
    'async' => 
    array (
      'kicker' => 'Out-of-request processing',
      'title' => 'Queues, mail, and asynchronous workflows.',
      'queue' => '<code>add()</code> enqueues jobs, <code>delay()</code> defers execution, <code>setTimeout()</code> bounds runtime, <code>enabled()</code> disables queue in workerless environments',
      'queue_work' => 'Atomic unit of work processed by workers',
      'email' => 'Build and send email: <code>addAddress()</code> then dispatch; calls forward to underlying mailer',
      'mailer_job' => 'Dispatches mail via queue instead of blocking requests',
      'await' => 'Awaits async outcomes inside synchronous PHP execution flow',
      'promise' => 'Composes concurrent tasks and collects results',
      'note' => '<code>Queue::enabled()</code> allows the same codebase to run in development environments without queue workers: tasks execute synchronously without code branches.',
    ),
    'outbound' => 
    array (
      'kicker' => 'Network, files, localization',
      'title' => 'The remaining three groups.',
      'http_client' => 'Outgoing API client; <code>HttpPromise</code> for concurrent requests',
      'base_api' => 'Base class to wrap external APIs into first-class services',
      'crawler' => 'Fetches and parses external web content',
      'file' => '<code>setPath</code>, <code>setContent</code>, <code>pull</code>, <code>push</code>, <code>update</code> — OOP file management',
      'converter' => 'Converts formats and detects file types',
      'uploaded' => 'Handles uploaded files — pairs with model <code>ModelFileMethods</code>',
      'locale' => '<code>set</code>, <code>get</code>, <code>setDefault</code>, <code>setCurrent</code> — request active locale',
      'locale_desc' => 'Strings like <code>@text:admin.users.module.title</code> route directly through this <code>Locale</code> layer — enabling translated titles without branch logic.',
      'note' => 'This page introduces available core components. Detailed guides reside in <code>core/docs</code> and the <code>examples</code> directory.',
    ),
  ),
  'getting_started' => 
  array (
    'meta' => 
    array (
      'title' => 'Getting Started with Saola - Step-by-Step Guide',
      'description' => 'Step-by-step setup guide for Saola: composer require, npm install, module configuration, .sao view authoring, compiling, and verification.',
      'keywords' => 'getting started saola, saola install, saoc, npm saolabs builder, laravel spa tutorial',
    ),
    'hero' => 
    array (
      'kicker' => 'From your first route',
      'title' => 'Think like Laravel.<br><em>Run like an SPA.</em>',
      'desc' => 'Start with familiar modules, routes, and controllers; Saola adds single-source views and compilation pipelines on top.',
      'time' => '5 steps',
      'requires' => 'PHP 8.3+ and Node.js',
    ),
    'aside_title' => 'ON THIS PAGE',
    'steps' => 
    array (
      's0_kicker' => 'Two package managers',
      's0_title' => 'Compiler via Composer, builder via npm.',
      's0_desc' => 'The compiler is a PHP package installed via Composer; the orchestration builder is a Node package installed via npm. Composer exposes <code>vendor/bin/saoc</code> which the builder auto-discovers.',
      's0_tip' => 'To customize binaries, configure <code>SAOLA_PHP_COMPILER</code> (path to <code>saoc</code>) or <code>SAOLA_PHP_BINARY</code>.',
      's1_kicker' => 'Module first',
      's1_title' => 'Declare routes inside context.',
      's1_desc' => 'Modules group controllers, services, and routes together. Context determines registries and bundles serving the request.',
      's2_kicker' => 'One source',
      's2_title' => 'Create a <code>.sao</code> view.',
      's2_desc' => 'Templates extend layouts, fill blocks, declare state, and listen to events. The compiler emits matching Blade and JavaScript from this single file.',
      's3_kicker' => 'Dual output',
      's3_title' => 'Compile targeted context.',
      's3_desc' => 'Build generates Blade views, client registries, and context bundles. Watch mode maintains live parity during active development.',
      's4_kicker' => 'Both paths',
      's4_title' => 'Verify both SSR and SPA.',
      's4_desc' => 'Load URLs directly to verify initial SSR HTML, then test internal navigation, reactive interactions, and back/forward cache retention.',
      'check1' => 'Markup renders before JavaScript executes',
      'check2' => 'Hydration never duplicates DOM or event listeners',
      'check3' => 'Route contexts match web/admin/mobile',
      'check4' => 'State mutations update only targeted reactive regions',
    ),
    'cta' => 
    array (
      'kicker' => 'Live working fixture',
      'title' => 'Experience state and navigation<br>on an active running view.',
      'button' => 'Open Todo demo ↗',
    ),
    'next' => 
    array (
      'label' => 'Next up',
      'title' => 'System architecture',
      'button' => 'Continue reading →',
    ),
    'nav' => 
    array (
      'install' => '00 / Installation',
      'module' => '01 / Module',
      'view' => '02 / View',
      'compile' => '03 / Compilation',
      'verify' => '04 / Verification',
    ),
  ),
  'lifecycle' => 
  array (
    'meta' => 
    array (
      'title' => 'View Lifecycle & DOM Markers - Saola Docs',
      'description' => 'Explore Saola view lifecycle and DOM markers: init, mount, update, destroy and how markers retain DOM structural identity during hydration.',
      'keywords' => 'saola lifecycle, view lifecycle, dom marker, mount update destroy, marker hydration',
    ),
    'hero' => 
    array (
      'kicker' => 'RUNTIME',
      'title' => 'Lifecycle and markers.',
      'desc' => 'ViewController operates as a seven-state machine. Comment markers form the contract enabling the client to claim server-rendered DOM instead of rebuilding from scratch.',
    ),
    'section1' => 
    array (
      'kicker' => 'Observable states',
      'title' => 'Seven state transitions, each with paired hooks.',
      'desc' => 'ViewController is a state machine: <code>created → active ⇄ paused → destroyed</code>. Every transition emits before-and-after hooks, declared directly inside <code>&lt;script setup&gt;</code>.',
      'mounting' => 'DOM attaches to document, view styles and scripts acquired',
      'starting' => 'Reactive subscriptions active and events bound; runs post-render and commit',
      'pausing' => 'Leaves DOM for PageCache; state switches to dirty tracking',
      'resuming' => 'Returns from PageCache; flushes dirty changes and reattaches to DOM',
      'stopping' => 'Disposes reactive subscriptions, preserving DOM untouched',
      'unmounting' => 'Detaches DOM from document, releases assets via ref-counting',
      'destroying' => 'Full teardown: aborts event listeners, unsubscribes, destroys children in reverse',
      'note' => '<strong>Standard syntax:</strong> Lifecycle hooks are declared directly as <code>function</code> statements in <code>&lt;script setup lang="ts"&gt;</code> (e.g. <code>function started() &#123; ... &#125;</code>), without needing an <code>export default</code> wrapper.<br><br>Backward-compatible aliases remain supported: <code>onMounted</code> ≈ <code>started</code>, <code>onPause</code> ≈ <code>paused</code>, <code>onResume</code> ≈ <code>resumed</code>, <code>onDeactivated</code> ≈ <code>stopped</code>, <code>onDestroy</code> ≈ <code>destroyed</code>. Async hooks do not block navigation, but rejected promises are logged.',
    ),
    'demo' => 
    array (
      'kicker' => 'State Machine in Practice',
      'title' => 'Observe interactive view lifecycle.',
      'desc' => 'This page is itself an active instance of <code>ViewController</code>. Clicking the trigger executes targeted element updates via micro-ticks without full page rerender:',
      'card_tag' => 'Current View Instance State',
      'status' => 'State: <code>active</code>',
      'status_sub' => '(DOM mounted &amp; subscribed)',
      'interactions_prefix' => 'Interaction count:',
      'interactions_suffix' => 'Marker zone: <code>&lt;!--s:o:...-s--&gt;</code> updated instantly.',
      'btn' => 'Trigger update (+1)',
    ),
    'hydration' => 
    array (
      'kicker' => 'Claiming DOM over Rebuilding',
      'title' => 'Markers are the mutual contract.',
      'desc' => 'The server wraps every dynamic zone with comment markers; the client locates matching marker pairs to claim. The format is defined identically in <code>MarkerRegistry</code> (client) and <code>ViewStorageManager</code> (server).',
      'm_v' => 'Wrapper — view boundary, identified by <code>viewId</code>',
      'm_r' => 'Reactive — conditional, foreach, switch zones',
      'm_o' => 'Output — interpolated text values',
      'm_b' => 'Block and BlockOutlet layout containers',
      'm_c' => 'Component, Fragment, Yield boundaries',
      'm_fe' => 'Foreach, forelse, each iteration markers',
      'order_title' => 'Hydration Execution Sequence',
      'order_desc' => 'Unlike CSR, state commits <em>before</em> render because condition factories depend on state — mismatched state produces wrong elements and causes hydration failure.',
      'step1' => '<code>commitData()</code> restores exact state sent by the server.',
      'step2' => '<code>flushNow()</code> clears pending changes before subscriptions attach.',
      'step3' => '<code>render()</code> creates object hierarchy and claims matching DOM nodes without <code>appendChild</code>.',
      'step4' => 'Switches <code>initMode</code> to <code>create</code> — subsequent mutations behave as standard CSR.',
      'step5' => '<code>start()</code> connects event handlers and subscriptions, activating the view.',
      'note' => 'Root HTML elements claim by class <code>{viewId}-{hash}</code>, while marker nodes claim by paired comments. If not found, elements degrade gracefully to CSR rendering without breaking the page.',
    ),
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'Router & PageCache',
      'button' => 'Read Next →',
    ),
  ),
  'contexts' => 
  array (
    'meta' => 
    array (
      'title' => 'Contexts, Modules & Controllers - Saola Docs',
      'description' => 'Application architecture with Contexts, Modules, and Controllers in Saola: Routing boundaries, isolated asset bundles, and module auto-discovery.',
      'keywords' => 'saola context, module laravel, controller saola, module discovery, context registry',
    ),
    'hero' => 
    array (
      'kicker' => 'FOUNDATIONS',
      'title' => 'Contexts, modules & controllers.',
      'desc' => 'Contexts represent physical boundaries between web, admin, api, and mobile. Modules organize domain logic and declare their own routes. Controllers understand which context they serve.',
    ),
    'section1' => 
    array (
      'kicker' => 'Multiple facades, unified core',
      'title' => 'Contexts are true isolation boundaries, not mere folders.',
      'desc' => 'Each context possesses distinct prefixes, middleware stacks, permissions, view directories, registries, and JavaScript asset bundles. A single module can serve all contexts without leaking routes or assets.',
      'web_desc' => 'Public storefront — Blade SSR hydrating into SPA',
      'admin_desc' => 'Backoffice dashboard, middleware <code>auth</code> + <code>permission:admin</code>',
      'api_desc' => 'RESTful JSON APIs, bypassing view rendering',
      'mobile_desc' => 'Fourth context for webviews/PWAs using identical patterns',
      'reg_title' => 'Context Registration',
      'note' => 'Contexts go beyond namespaces: <code>ViewContextService</code> manages request-scoped registries. Long-lived worker runtimes (Octane) will never leak previous request state.',
    ),
    'section2' => 
    array (
      'kicker' => 'Code organization unit',
      'title' => 'Self-declaring modules with recursive auto-discovery.',
      'desc' => 'Any directory inside <code>app/Modules/</code> hosting a <code>ModuleServiceProvider.php</code> is automatically loaded recursively. Adding modules never requires editing central manifests.',
      'card1_tag' => 'Structure',
      'card1_title' => 'Inside a module',
      'card1_desc1' => '<code>Http/Controllers/{Web,Admin,Api}</code> · <code>Http/Requests</code> · <code>Models</code> · <code>Repositories</code> · <code>Services</code> · <code>Masks</code>.',
      'card1_desc2' => 'Only create layers you actually need — simple views like <code>Ping</code> require just a single controller.',
      'card2_tag' => 'Routing',
      'card2_title' => 'Context-aware fluent API',
      'card2_desc1' => '<code>module()</code> accepts slug, prefix, and priority; chained with <code>controller()</code>, <code>as()</code>, <code>title()</code>, and <code>group()</code> for HTTP verbs.',
      'card2_desc2' => 'Routes are declared inside each module\'s <code>routes()</code>, avoiding monolithic <code>routes/web.php</code> files.',
    ),
    'section3' => 
    array (
      'kicker' => 'Three base controllers, uniform response shapes',
      'title' => 'Controllers operate with context awareness.',
      'web_desc' => '<code>response()</code> automatically resolves blade paths from route names; returns JSON when requested',
      'admin_desc' => 'Pre-built index · list · detail · create · edit · trash workflows with validation',
      'api_desc' => 'Standardized <code>jsonSuccess/jsonError/jsonCreated/jsonNotFound/jsonConflict/jsonValidationError</code>',
      'shape_title' => 'API Response Contract',
      'note' => 'A single controller handles both SSR and SPA: <code>response()</code> inspects <code>X-Sao-Response</code> and <code>X-Saola-View-Revision</code> headers attached by <code>HttpService</code> to switch between full HTML and JSON hydration payloads.',
    ),
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'Context Sources, App & Themes',
      'button' => 'Read Next →',
    ),
  ),
  'context_packages' => 
  array (
    'meta' => 
    array (
      'title' => 'Context Sources, App & Themes - Saola Docs',
      'description' => 'Author custom contexts or leverage pre-built packages; orchestrate logic via App, decouple themes, and audit SSR/hydration.',
    ),
    'hero' => 
    array (
      'kicker_badge' => 'CONTEXT',
      'kicker' => 'SOURCES & PACKAGES',
      'title' => 'Context sources, App and themes.',
      'desc' => 'Build bespoke web/admin contexts or install pre-packaged distributions. Business logic belongs in app; view templates belong in views or themes.',
    ),
    'note1' => 'The source mode guide below applies to local active development across core/client/builder/admin. The starter ships with views published under web/themes/default/views using explicit mappings, published mode, and pinned dependencies. Enable experimental modes only when matching versions are installed.',
    'h2_structure' => 'Minimalist standalone context architecture.',
    'p_structure' => 'Requires solely the compiler, client runtime, and builder; Laravel SSR additionally requires core. Context packages and manifests remain optional. The backend declares routing, view contexts, data providers, and authorization gates.',
    'p_env' => 'Configure context mode in <code>.env</code>. Context identifiers are arbitrary; the example below configures <code>studio</code>.',
    'mode_standalone' => 'Self-contained local sources at app/assets/views without requiring external context packages.',
    'mode_theme' => 'Shared application logic selecting views/assets from themes/{name} during build.',
    'mode_package' => 'Installed Composer package sources combined with project-level overrides.',
    'mode_published' => 'Preserves published source pipelines and explicit existing asset mappings.',
    'mode_auto' => 'Maintains legacy configuration/publication; falls back to auto-discovering packages or local trees.',
    'p_env_rules' => 'Context-scoped variables override global variables. Process environment variables override .env files. <code>standalone</code> controls context resolution; static exports utilize the dedicated <code>sao-dist</code> command.',
    'h2_app' => 'Registering capabilities through App.',
    'p_app1' => 'Bootstrap scripts register bundles once during initialization. Shared services provide singleton APIs; factories generate fresh form controllers per view requiring isolated state.',
    'p_app2' => 'Views invoke <code>App.Demo.next(count)</code>. Admin packages provide <code>App.Admin</code>; application APIs register custom namespaces like <code>App.Web</code>. Extend client <code>Application</code> and <code>ApplicationInterface</code> types for TypeScript checking. Never import package implementation files directly from view themes.',
    'p_app3' => 'Every view must dispose own listeners, in-flight requests, and child controllers inside lifecycle cleanup. When paused, suspend background operations that should not execute inside PageCache. Concurrently open forms must maintain independent drafts and validation errors.',
    'h2_theme' => 'Swap themes while preserving business logic.',
    'p_theme_detail' => 'Views resolve by directory hierarchy: <code>studio.themes.paper.views.pages.home</code>. The context establishes <code>studio.themes.paper.views</code> as base namespace to infer layouts/components/modules; use <code>@extends(__layout__ + \'base\')</code> or <code>@import(__component__ + \'card\')</code> instead of hardcoded paths. Standalone defaults to <code>studio.views</code>. Changing modes or local themes requires re-compilation, Vite rebuilding, config cache clearing, and worker restarts.',
    'h2_build' => 'End-to-end building and verification.',
    'p_build1' => 'The source mode pipeline integrates with Vite. Convention-based contexts do not require explicit sao.config.json manifests. TypeScript configurations can extend <code>resources/js/saola/tsconfig.contexts.json</code> generated on first compile.',
    'p_build2' => 'Verify that server and client render identical themes, SSR nodes claim cleanly during hydration, event listeners fire, forms retain draft inputs on validation failure, and teardown succeeds on transition. Builders only purge owned outputs.',
    'note2' => 'The <code>npm run test:context-sources</code> validation suite verifies npm packaging → compilation → typechecking → Vite build → Laravel SSR → hydration → jsdom CSR. Fresh installation from registry remains the gold standard release verification.',
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'Compiler & AST',
      'button' => 'Read Next →',
    ),
  ),
  'admin' => 
  array (
    'meta' => 
    array (
      'title' => 'Admin Panel & Backoffice - Saola Docs',
      'description' => 'Saola Admin 0.1.0 architecture guide: saola/admin package, ResourceStore, published themes, _api mutation protocol, RBAC, and asset workflows.',
      'keywords' => 'saola admin, laravel admin spa, resource store, admin themes, saola admin contract',
    ),
    'hero' => 
    array (
      'kicker' => 'ADMIN & BACKOFFICE',
      'title' => 'Admin Panel & Backoffice.',
      'desc' => 'The <code>saola/admin</code> package delivers a full SPA backoffice platform synchronized with Laravel: automated data grids, faceted filters, dynamic forms, media libraries, and multilingual administration.',
      'composer_pkg' => 'saola/admin',
      'frontend_style' => 'Published (classic, material)',
      'protocol' => '_api REST (Idempotent)',
    ),
    'demo_note' => '<strong>Live Demonstration:</strong> The admin panel is accessible at <code>/admin/users</code> and <code>/admin/pwa</code>. Setting <code>SAOLA_ADMIN_ENABLED=true</code> in <code>.env</code> lets you log in and explore both Classic and Material themes.',
    's1_kicker' => 'ARCHITECTURE',
    's1_sub' => 'Uncoupled Design & Shared Renderer',
    's1_title' => 'ResourceStore Pattern & Module Registration.',
    's1_desc' => 'Unlike legacy admin systems requiring boilerplate CRUD views for every model, <code>saola/admin</code> utilizes a <strong>Shared Renderer</strong> paradigm. Domain modules simply declare navigation menus, column lists, and form schemas inside their <code>ModuleServiceProvider</code>:',
    'theme1_title' => 'Classic Theme',
    'theme1_desc' => 'Dense administrative layout optimized for maximum information display, hairline borders, fast loading, and compact screen efficiency.',
    'theme2_title' => 'Material Theme',
    'theme2_desc' => 'Contemporary Material Design with rounded corners, soft ambient shadows, user avatars, floating input fields, and smooth micro-interactions.',
    'cli_title' => 'Administration and Compilation CLI:',
    's3_kicker' => 'MUTATION PROTOCOL',
    's3_sub' => 'Idempotency & Concurrency Control',
    's3_title' => 'The Mutation API Contract (_api).',
    's3_desc' => 'All write operations from the admin dashboard pass through the synchronized <code>_api</code> endpoint ensuring complete data consistency:',
    'api_post' => 'Creates new records. Clients transmit a <code>requestId</code> (UUID v4) in headers/payload. Retried network requests return cached responses without duplicating rows.',
    'api_put' => 'Updates records. Clients must supply the active <code>revision</code> token. Concurrent conflicting updates trigger an immediate <code>409 Conflict</code> response.',
    'api_bulk' => 'Executes batch operations (deletion, status updates) wrapped in database transactions with comprehensive audit logging.',
    's4_kicker' => 'SECURITY & CONFIGURATION',
    's4_sub' => 'Hardened by Default',
    's4_title' => 'Security & Access Control.',
    's4_desc' => 'The administration system adheres strictly to <em>Secure by Default</em> principles:',
    'sec_li1' => '<strong>Global Feature Gate:</strong> <code>SAOLA_ADMIN_ENABLED=false</code> completely locks out admin routes in production environments until explicitly activated.',
    'sec_li2' => '<strong>Isolation Middleware:</strong> The <code>EnsureAdminEnabled</code> middleware terminates all admin endpoints immediately when disabled.',
    'sec_li3' => '<strong>Gate Authorization:</strong> Requires passing Laravel\'s <code>access-admin</code> Gate and fine-grained Policies (<code>users.viewAny</code>, <code>users.create</code>, <code>users.update</code>...).',
    'next_title' => 'Experience It Live Now',
    'next_desc' => 'Explore the functioning admin backoffice and pre-installed modules in this repository:',
    'btn_user_mod' => '← User Module & Permissions',
    'btn_showcase' => 'Explore Live Showcases →',
  ),
  'user_module' => 
  array (
    'meta' => 
    array (
      'title' => 'User Module & Standard Architecture - Saola Docs',
      'description' => 'Standard module architecture in Saola: Authenticatable model, Repository pattern, Service layer, multi-context Web, Admin, API and RBAC.',
      'keywords' => 'saola user module, authenticatable model, saola repository, module service, user policy, profile laravel spa',
    ),
    'hero' => 
    array (
      'kicker' => 'STANDARD MODULE ARCHITECTURE',
      'title' => 'User Module & RBAC.',
      'desc' => 'The User module exemplifies the canonical architecture of business domains in Saola: a single unified identity shared safely across Web, Admin, and API contexts.',
      'model_val' => 'Authenticatable (Core)',
      'data_val' => 'Repository & Service',
      'ctrl_val' => 'UserPolicy & FormRequest',
    ),
    'demo_note' => '<strong>Live Testing:</strong> Navigate to the <a href="/users/profile" style="text-decoration: underline; font-weight: bold;">User Profile Page (/users/profile)</a> to test profile updating and password change with old-password verification via SSR + CSR hydration!',
    's1_kicker' => 'CORE PRINCIPLES',
    's1_sub' => 'One Model per Identity',
    's1_title' => 'A Single Unified Model Across Contexts.',
    's1_desc' => 'The architecture rejects splintering into separate models like <code>AdminUser</code>, <code>ApiUser</code>, or <code>WebUser</code>. The entire ecosystem shares one canonical entity: <code>App\\Modules\\User\\Models\\User</code> inheriting <code>Saola\\Core\\Models\\Authenticatable</code>:',
    's2_kicker' => 'DATA PIPELINE',
    's2_sub' => 'Strict Separation of Concerns',
    's2_title' => 'Controller → Service → Repository Architecture.',
    's2_desc' => 'All business rules and database mutations conform to a rigid layered pipeline:',
    'repo_desc' => 'Extends <code>Saola\\Core\\Database\\Repositories\\BaseRepository</code>. Handles CRUD, query scopes, caching, and database transactions.',
    'service_desc' => 'Extends <code>Saola\\Core\\Services\\ModuleService</code>. Houses domain logic: whitelisting fields, resetting email verification, validating credentials.',
    'formreq_desc' => 'Independent validation classes: <code>CreateUserRequest</code>, <code>UpdateUserRequest</code>, <code>UpdateProfileRequest</code>, <code>UpdatePasswordRequest</code>.',
    's3_kicker' => 'MULTI-CONTEXT',
    's3_sub' => '3 Contexts - 3 Distinct Missions',
    's3_title' => 'How Three Contexts Leverage the User Module.',
    'web_title' => 'Self-Service Profile (/users/profile)',
    'web_desc' => 'Users manage their personal name and email. Password updates via <code>PUT /users/password</code> require verifying current passwords with instant SSR and SPA transitions.',
    'admin_title' => 'System Administrator (/admin/users)',
    'admin_desc' => 'Shared Renderer UI: paginated grids, column search, create/edit modals via <code>_api</code> channels with <code>requestId</code> and optimistic locking.',
    'next_title' => 'Explore Further',
    'btn_profile' => 'View Live Profile Page →',
    'btn_admin' => 'Admin Panel Documentation →',
  ),
  'language' => 
  array (
    'meta' => 
    array (
      'title' => 'Multilingual System (i18n) - Saola Docs',
      'description' => 'Comprehensive multilingual architecture in Saola: PHP seed arrays, dynamic database resolvers, X-Saola-Language headers, trans/text helpers, and dirty-form guards.',
      'keywords' => 'saola i18n, laravel spa i18n, trans helper, x-saola-language, dirty form guard',
    ),
    'hero' => 
    array (
      'kicker' => 'INTERNATIONALIZATION & LOCALES',
      'title' => 'Multilingual System (i18n).',
      'desc' => 'Saola integrates end-to-end internationalization from server to browser: static key compilation in templates, dynamic dictionary fetching, and dirty-form protection during locale switching.',
      'seed_source' => 'lang/{locale}/*.php',
      'client_runtime' => 'trans() & App.Helper.text()',
      'network_opt' => 'X-Saola-Language Header',
    ),
    'demo_note' => '<strong>Live Interactive Demo:</strong> Open the <a href="/language-demo" style="text-decoration: underline; font-weight: bold;">Language Switcher Showcase (/language-demo)</a> to toggle between Vietnamese and English, and test the dirty-form guard while typing into the draft box!',
    's1_kicker' => 'DECLARATIVE SOURCES',
    's1_sub' => 'PHP Seed Arrays & Configuration',
    's1_title' => 'Structure of Source Translation Files.',
    's1_desc' => 'Projects declare baseline translations as PHP arrays placed under <code>lang/{locale}/saola.php</code>. Filenames do not prefix keys arbitrarily; entries may be root-level or nested:',
    's2_kicker' => 'EXPRESSION SYNTAX',
    's2_sub' => 'Usage within .sao files',
    's2_title' => 'Natural translation syntax in templates.',
    's2_desc' => 'Inside <code>.sao</code> views, use familiar Laravel syntax like <code>__(\'key\')</code> or <code>text(\'key\')</code>. The <code>saola/compiler</code> automatically compiles corresponding calls for both environments:',
    'ssr_desc' => 'Compiles to <code>text(\'key\', $params, $default, $locale)</code> invoking the Core Database TextResolver.',
    'csr_desc' => 'Compiles to <code>App.Helper.text(\'key\', params, default)</code> resolving instantly against client memory dictionaries.',
    's3_kicker' => 'BANDWIDTH OPTIMIZATION',
    's3_sub' => 'Minimizing Dictionary Payloads',
    's3_title' => 'The X-Saola-Language Header Protocol.',
    's3_desc' => 'To conserve mobile bandwidth and maximize performance, the <code>@saolabs/client</code> runtime transmits the HTTP header <code>X-Saola-Language</code> enumerating loaded cached catalogs:',
    's3_li1' => 'The server only sends new or modified translation keys, skipping dictionaries already held by the client.',
    's3_li2' => 'Full support for HTTP <code>ETag</code> and <code>304 Not Modified</code> on the <code>/system/languages/{scope}/{locale}</code> endpoint.',
    's4_kicker' => 'DATA INTEGRITY',
    's4_sub' => 'Preventing Form Loss During Locale Shifts',
    's4_title' => 'Dirty Form Guard on Language Changes.',
    's4_desc' => 'The <code>App.Helper.changeLanguage(locale, loader, guard)</code> API accepts a form guard predicate. If users are actively composing inputs, language switching is deferred with warnings:',
    'next_title' => 'Next Steps',
    'btn_demo' => 'Try Interactive Language Demo →',
    'btn_admin' => 'Admin Panel Guide →',
  ),
  'validator' => 
  array (
    'meta' => 
    array (
      'title' => 'Validator & Input Data Validation - Saola Docs',
      'description' => 'Robust input validation using Saola Validator: Validation rules, custom error messages, and payload sanitization.',
      'keywords' => 'saola validator, request validation, form validation, laravel validation rules',
    ),
    'hero' => 
    array (
      'kicker' => 'BACKEND',
      'title' => 'Validator and input data.',
      'desc' => 'Saola\'s Validator wraps Laravel validation with first-class repository awareness, enabling validation rules that query database constraints directly.',
    ),
    's1' => 
    array (
      'kicker' => 'Rules in one place',
      'title' => 'One class per constraint specification.',
      'desc' => 'The constructor receives <code>$request</code> and <code>$repository</code>. Rules can evaluate dynamic conditions against existing database state, not merely raw payloads.',
    ),
    's2' => 
    array (
      'kicker' => 'Three-step rule construction',
      'title' => 'Default rules first, domain rules second, then extensibility hooks.',
      'init' => 'Binds incoming request and repository to the validator instance',
      'default_rules' => 'Loads common system baseline constraints',
      'extends' => 'Extension point for module-specific custom rules',
      'methods_title' => 'Built-in Methods',
      'add_rule' => 'Appends individual rules to active builder set',
      'check_unique' => 'Repository-backed uniqueness check, automatically excluding current record during edits',
      'check_ref' => 'Validates foreign keys reference existing database records',
      'check_date' => 'Constrains array-based date ranges',
      'parse_inputs' => 'Sanitizes payloads prior to rule execution',
      'note' => 'Validator proxies property and method calls directly to <code>$request</code> via <code>__get</code> and <code>__call</code>; access inputs naturally with <code>$this-&gt;email</code> or <code>$this-&gt;input(\'email\')</code>.',
    ),
    's3' => 
    array (
      'kicker' => 'Request vs Validator',
      'title' => 'FormRequest for static validation, Validator for database-aware constraints.',
      'desc' => 'The <code>User</code> module ships with standard <code>CreateUserRequest</code> and <code>UpdateUserRequest</code> FormRequests for database-free checks. When constraints query database tables or are shared across contexts, use Validator so Services can invoke them cleanly.',
      'note' => 'This is an introductory guide. Runnable examples of each rule reside in the core <code>examples</code> directory.',
    ),
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'Responses & Content Negotiation',
      'button' => 'Read Next →',
    ),
  ),
  'response' => 
  array (
    'meta' => 
    array (
      'title' => 'Responses & Content Negotiation - Saola Docs',
      'description' => 'Content negotiation in Saola: Seamlessly returning HTML for Blade SSR or JSON for SPA hydration and REST APIs from a single action.',
      'keywords' => 'saola response, content negotiation, ssr html, spa json, response factory',
    ),
    'hero' => 
    array (
      'kicker' => 'BACKEND',
      'title' => 'Responses and content negotiation.',
      'desc' => 'A single controller action serves browsers and APIs without conditionals: <code>$this-&gt;response()</code> negotiates HTML or JSON payloads based on incoming request headers.',
    ),
    's1' => 
    array (
      'kicker' => 'Dual output paths',
      'title' => 'Controllers need not know who calls them.',
      'desc' => 'Most controller actions contain only a single line. On the same URL, browsers receive pre-rendered HTML, while client-side <code>fetch</code> receives JSON.',
      'browser' => 'Accepts HTML → renders Blade template and returns full page',
      'api' => 'Accepts JSON or api context → returns JSON',
    ),
    'demo' => 
    array (
      'kicker' => 'Content Negotiation in Action',
      'title' => 'Interactive Content Negotiation Simulator.',
      'desc' => 'Switch client modes below to observe how <code>$this->response($data)</code> adapts output headers and payloads dynamically:',
      'btn_browser' => 'Browser (Initial Page Load / SSR)',
      'btn_spa' => 'SPA Client Fetch (Navigation)',
      'btn_api' => 'API Client / Mobile App (forceJson)',
      'headers_browser' => '[REQUEST HEADERS FROM BROWSER]',
      'res_browser' => '[RESPONSE FROM SAOLA: 200 OK — Rendered HTML]',
      'sample_product' => 'Saola Pro Mechanical Keyboard',
      'headers_spa' => '[REQUEST HEADERS FROM SPA ROUTER]',
      'res_spa' => '[RESPONSE FROM SAOLA: 200 OK — JSON Data + View metadata]',
      'headers_api' => '[REQUEST HEADERS FROM API CLIENT]',
      'res_api' => '[RESPONSE FROM SAOLA: 200 OK — Pure JSON Payload]',
      'sample_product_title' => 'Product #42 - Saola Ecosystem',
    ),
    's2' => 
    array (
      'kicker' => 'View inferred from route name',
      'title' => 'Omitting blade paths triggers automatic lookup.',
      'desc' => 'When omitting <code>$bladePath</code>, <code>response()</code> queries <code>ViewContextManager::routeToViewPathConfig()</code> to resolve the matching view for the current context.',
      'note' => 'Because views are resolved from <strong>route names</strong>, parameterized routes (<code>/docs/{slug}</code>) lack static view mapping — preventing client routers from building path-to-component mappings. That is why documentation routes are registered statically.',
    ),
    's3' => 
    array (
      'kicker' => 'Advanced parameters',
      'title' => 'Three arguments, with only the first needed in typical use.',
      'p_data' => 'View data payload, simultaneously serialized as JSON payload',
      'p_blade' => 'Explicit view path override bypassing route name inference',
      'p_status' => 'HTTP status code, defaults to 200',
      'p_headers' => 'Custom HTTP response headers',
      'p_force_json' => 'Forces JSON response regardless of Accept header',
      'p_force_view' => 'Forces HTML view rendering',
      'p_include_view' => 'Embeds view metadata in JSON payload for client router dynamic chunk loading',
      'p_json_opt' => 'JSON encoding flags, defaults to <code>JSON_UNESCAPED_UNICODE</code>',
      'note_wants' => '<code>wantsJsonResponse()</code> governs format resolution, and <code>autoResponse()</code> enables manual invocation elsewhere in the application.',
      'note_model' => 'Avoid passing raw Eloquent models into <code>$data</code>: payloads are serialized directly to JSON, exposing database columns. Always wrap with <a href="/docs/mask">Masks</a>.',
    ),
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'Core Infrastructure (Core Kit)',
      'button' => 'Read Next →',
    ),
  ),
  'mask' => 
  array (
    'meta' => 
    array (
      'title' => 'Masks, Models & Collections - Saola Docs',
      'description' => 'Standardize data output formatting with Masks in Saola: Safe JSON serialization, hidden sensitive attributes, and Model/Collection decoration.',
      'keywords' => 'saola mask, data mask, json resource, model collection mask, data transformation',
    ),
    'hero' => 
    array (
      'kicker' => 'BACKEND',
      'title' => 'Masks, models and collections.',
      'desc' => 'Models govern schema and queries. Masks serve as safe decorators/proxies around Models to control exposed fields, map child relations, and provide safe view helper methods.',
    ),
    's1' => 
    array (
      'kicker' => 'Model vs Mask',
      'title' => 'Masks act as protective decorators around Models.',
      'desc' => 'In Saola architecture, Models are never passed raw to Views or APIs. Instead, <strong>Mask</strong> acts as a secure Proxy wrapping the Model:',
      'model_desc' => 'Internal database layer. Manages schema, fillables, relationships, and query scopes. Strictly confined to Backend/Repository tiers.',
      'mask_desc' => 'Decorator proxy around a single Model record. Whitelists safe methods via <code>allow()</code>, maps relationships via <code>map()</code>, and computes derived fields via <code>onLoaded()</code>.',
      'collection_desc' => 'Collection wrapper over multiple Mask records, offering array iteration, pagination, and clean JSON serialization.',
    ),
    's2' => 
    array (
      'kicker' => '4 Crucial Hooks',
      'title' => 'Mask Initialization & Loading Lifecycle.',
      'desc' => 'When a Model is ingested into a Mask, the processing lifecycle executes in 4 sequential steps:',
      'step1' => 'Executes first — invokes <code>$this->allow(...)</code> to whitelist Model methods, and <code>$this->map(...)</code> to assign child relation Masks.',
      'step2' => 'Fires immediately prior to loading related child entities.',
      'step3' => 'Executes after Model and relations are loaded — computes derived attributes, formats strings, and deserializes JSON metadata.',
      'step4' => 'Locks the instance permanently, preventing downstream modifications.',
    ),
    's3' => 
    array (
      'kicker' => '03. REAL EXAMPLE',
      'sub' => 'Defining a complete Mask',
      'title' => 'Structure of a Module Mask class.',
      'desc' => 'Below is a real-world example of <code>PostMask</code> handling Category, Author, Tags, Metadata, and business logic methods:',
      'collection_title' => 'Declaring MaskCollection for lists',
      'collection_desc' => 'When querying multiple posts, <code>PostCollection</code> automatically manages each element as a <code>PostMask</code>:',
    ),
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'Form Request & Validation',
      'button' => 'Read Next →',
    ),
    'table' => 
    array (
      'model' => 'Internal data layer. Manages schema, fillable, hidden, relationships, and query builder. Operates strictly inside Backend / Repository.',
      'mask' => 'Mask representing a single Model record. Exposes safe methods via <code>allow()</code>, maps relationships via <code>map()</code>, and appends derived fields via <code>onLoaded()</code>.',
      'collection' => 'Collection wrapper for multiple record Masks, supporting iteration, pagination, and JSON serialization.',
    ),
    'steps' => 
    array (
      'init' => 'Runs first — where <code>$this->allow(...)</code> whitelists safe methods, and <code>$this->map(...)</code> defines relationship Masks.',
      'step1' => 'Step 1',
      'before_load' => 'Executes before loading linked data relationships.',
      'step2' => 'Step 2',
      'on_loaded' => 'Executes after data and relations are loaded — computing derived attributes, formatting strings, and decoding metadata.',
      'step3' => 'Step 3',
      'on_completed' => 'Finalizes the instance and locks mutation. Data changes are forbidden after this step.',
      'step4' => 'Step 4',
    ),
    's4' => 
    array (
      'kicker' => '04. REPOSITORY INTEGRATION',
      'sub' => 'Mode mode(\'mask\')',
      'title' => 'Declaring and activating Mask in Repository.',
      'desc' => 'Repository orchestrates transformation between raw Eloquent Model and Mask via <code>$maskClass</code> and <code>mode(\'mask\')</code>:',
      'controller_title' => 'How Controllers query and return Masks',
      'controller_desc' => 'In Controllers, simply invoke <code>->mode(\'mask\')</code> so all results are safe Masks ready for View rendering:',
    ),
    's5' => 
    array (
      'kicker' => '05. VIEW CONSUMPTION',
      'sub' => 'Consuming Masks in .sao files',
      'title' => 'Accessing properties, relations and calling methods on Views.',
      'desc' => 'Because Mask implements <code>ArrayAccess</code>, <code>Countable</code>, <code>IteratorAggregate</code>, and <code>JsonSerializable</code>, <code>.sao</code> templates consume data and invoke methods seamlessly:',
      'null_safety' => '<strong>Null-Safety with EmptyMask & Nothing:</strong> If a relation or record is missing (e.g. <code>$post->author</code> is null), Mask automatically yields <code>EmptyMask</code> or <code>Nothing</code> rather than <code>null</code>. This prevents template expressions like <code>{{ post.author.name }}</code> from crashing with <em>"Call to a member function on null"</em>.',
    ),
  ),
  'repository' => 
  array (
    'meta' => 
    array (
      'title' => 'Repositories & Data Management - Saola Docs',
      'description' => 'Repository pattern in Saola: Decoupling data queries from Controllers, Eloquent Model support, pagination, and query caching.',
      'keywords' => 'saola repository, data repository pattern, eloquent repository, database queries',
    ),
    'hero' => 
    array (
      'kicker' => 'BACKEND',
      'title' => 'Repositories & Data Management.',
      'desc' => 'Repositories are the sole architectural layer interacting directly with Models. They encapsulate CRUD, advanced queries, request-driven filtering, pagination, caching, ownership checks, and data lifecycles.',
    ),
    's1' => 
    array (
      'kicker' => 'One-line declaration',
      'title' => 'Inherit <code>BaseRepository</code> and bind the Model.',
      'desc' => 'Eliminate boilerplate SQL and repetitive query scripts. Simply extend <code>BaseRepository</code> and specify the model class:',
    ),
    's2' => 
    array (
      'kicker' => 'Modular Trait Composition',
      'title' => 'Every behavior group is encapsulated in an isolated Trait.',
      'desc' => '<code>BaseRepository</code> adopts a composition architecture (traits), ensuring maintainable code and allowing targeted method overrides without system-wide regressions:',
      't_get' => '<code>getAll</code>, <code>find</code>, <code>findBy</code>, <code>getBy</code>, <code>first</code>, <code>count</code>, <code>pluck</code>',
      't_crud' => '<code>create</code>, <code>update</code>, <code>save</code>, <code>delete</code>, <code>createMany</code>, <code>restore</code>, <code>forceDelete</code>',
      't_filter' => '<code>getResults($request)</code>, <code>countResults</code>, configures <code>$searchable</code>, <code>$whereable</code>, <code>$sortable</code>',
      't_query' => 'Query builder: <code>where</code>, <code>join</code>, <code>select</code>, <code>groupBy</code>, <code>orderBy</code>, <code>with</code>',
      't_search' => 'Full-text search and multi-column keyword filtering',
      't_owner' => 'Automatic actor/ownership constraints based on authenticated User ID',
      't_cache' => 'Intelligent query caching via <code>cache($seconds)</code> with automatic cache invalidation on writes',
    ),
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'Masks, Models & Collections',
      'button' => 'Read Next →',
    ),
    'p1_desc' => 'Eliminates repetitive SQL queries and boilerplate logic. Simply extend <code>BaseRepository</code> and declare your target Model:',
    'traits_desc' => '<code>BaseRepository</code> adopts trait composition, isolating responsibilities into clean, focused units:',
    'traits' => 
    array (
      'getting' => '<code>getAll</code>, <code>find</code>, <code>findBy</code>, <code>getBy</code>, <code>first</code>, <code>count</code> and <strong>Smart Get</strong> <code>get($params)</code>',
      'crud' => '<code>create</code>, <code>update</code>, <code>save</code>, <code>createMany</code>, <code>delete</code>, <code>restore</code>, <code>forceDelete</code>',
      'filter' => '<code>getResults($request)</code>, auto pagination, ordering, and multi-condition request parsing',
      'query' => 'Query builder: <code>where</code>, <code>whereIn</code>, <code>whereNull</code>, <code>with</code>, <code>join</code>, <code>orderBy</code>, <code>groupBy</code>',
      'search' => 'Full-text and keyword search across configured columns',
      'owner' => 'Automatic tenant/actor record scoping',
      'cache' => 'Smart query caching via <code>cache($key, $ttl)</code> with auto eviction on write',
      'data' => 'Type casting, upload and file handling',
    ),
    's1_kicker' => '1. READ OPERATIONS',
    's1_sub' => 'GettingAction',
    's1_title' => 'Query and lookup methods.',
    's1_desc' => 'Rapid and secure record retrieval utilities:',
    'getting_methods' => 
    array (
      'find' => 'Find a single record by Primary Key (returns Model or Mask)',
      'find_by' => 'Retrieve first record matching <code>prop = val</code>',
      'get_by' => 'Retrieve record collection matching value',
      'get_all' => 'Fetch all records in table (supports multi-condition filters)',
      'first' => 'Fetch first record matching condition array',
      'count' => 'Count total matching records',
    ),
    's2_kicker' => '2. SMART QUERY',
    's2_sub' => 'get($params) method',
    's2_title' => 'Multi-condition querying via parameter array.',
    's2_desc' => 'Replaces verbose <code>->where()->whereIn()->whereLike()->with()->paginate()</code> chains with declarative parameter arrays:',
    'directives_title' => 'Standard <code>@</code> directives inside <code>get($params)</code>:',
    'directives' => 
    array (
      'search' => 'Keyword search across searchable columns',
      'with' => 'Eager load relationships: <code>\'@with\' => [\'category\', \'author\']</code>',
      'with_count' => 'Count relations: <code>\'@withCount\' => [\'comments\']</code>',
      'sort' => 'Sort order: <code>\'@sortby\' => \'created_at-desc\'</code>',
      'paginate' => 'Enable pagination: <code>\'@paginate\' => 15</code> (returns LengthAwarePaginator)',
      'limit' => 'Limit count or offset: <code>\'@limit\' => 10</code>, <code>\'@offset\' => 20</code>',
      'select' => 'Column selection: <code>\'@select\' => [\'id\', \'title\', \'created_at\']</code>',
      'trashed' => 'Include soft-deleted records: <code>\'@trashed\' => true</code>',
    ),
    's3_kicker' => '3. MAGIC METHODS',
    's3_sub' => 'Dynamic method lookups',
    's3_title' => 'Dynamic column lookup methods without manual declarations.',
    's3_desc' => 'Magic Methods dynamically resolve column names into targeted queries:',
    's4_kicker' => '4. DATA MUTATIONS',
    's4_sub' => 'CRUDAction',
    's4_title' => 'Create, update, delete, and graceful error control.',
    's4_desc' => 'Full data mutation operations with flexible error handling:',
    'crud_methods' => 
    array (
      'create' => 'Insert new record. Automatically invokes <code>beforeCreate</code> and <code>afterCreate</code> hooks.',
      'update' => 'Update record by ID with full lifecycle hooks.',
      'save' => 'Smart Upsert: updates if <code>id</code> exists, creates otherwise.',
      'create_many' => 'Bulk insert multiple records within a database transaction.',
      'delete' => 'Delete record (soft delete applied if Model implements <code>SoftDeletes</code>).',
      'restore' => 'Restore soft-deleted records or permanently force delete from database.',
    ),
    'error_handling_note' => '<strong>Exception-Free Error Handling:</strong> By default, Repository operations throw exceptions on error. You can call <code>$repo->disableThrowException()</code> to collect errors via <code>$repo->getCrudErrorMessage()</code> or <code>$repo->getCrudException()</code> — ideal for batch data imports.',
    's5_kicker' => '5. AUTOMATED REQUEST FILTERS',
    's5_sub' => 'FilterAction',
    's5_title' => 'Converts HTTP Request query strings into optimized SQL.',
    's5_desc' => 'Configure filter properties on the Repository, and <code>getResults($request)</code> parses incoming URL parameters automatically:',
    'controller_response_desc' => 'In Controllers, simply invoke <code>$this->response()</code> to serve both SSR HTML and Client SPA JSON without duplicating queries:',
    's6_kicker' => '6. LIFECYCLE HOOKS',
    's6_sub' => 'Lifecycle Hooks',
    's6_title' => 'Intercept and mutate data before and after persistence.',
    's6_desc' => 'Instead of scattering logic across controllers, override repository lifecycle hooks to centralize business rules:',
    's7_kicker' => '7. OWNER SCOPING',
    's7_sub' => 'OwnerAction',
    's7_title' => 'Scoping queries by Actor and User ID.',
    's7_desc' => '<code>OwnerAction</code> automatically appends <code>WHERE user_id = ?</code> to queries and assigns <code>user_id</code> on creation:',
    's8_kicker' => '8. AUTOMATED CACHING',
    's8_sub' => 'CacheAction',
    's8_title' => 'Accelerate lookups with intelligent query caching.',
    's8_desc' => 'Cache low-volatility datasets via <code>cache()</code>. Repositories automatically invalidate associated keys on create, update, or delete:',
    'security_note' => '<strong>Output Security Rule:</strong> Repositories return Eloquent Models or Collections. Always wrap data through <a href=":url">Mask</a> before delivering to the Client to govern field exposure.',
    'crud_labels' => 
    array (
      'create' => 'Create',
      'update' => 'Update',
      'save' => 'Upsert',
      'create_many' => 'Bulk Insert',
      'delete' => 'Delete',
      'restore' => 'Soft Delete/Restore',
    ),
    'hero_desc' => 'The Repository serves as the exclusive abstraction layer interacting directly with Models. Fully encapsulating CRUD, advanced querying, automatic HTTP request filtering, pagination, caching, ownership scoping, and data lifecycle hooks.',
    'cw' => 
    array (
      'smart_get' => 'Smart Get Query Example',
      'magic_methods' => 'Magic Methods Example',
      'owner_action' => 'OwnerAction Usage',
      'cache_action' => 'CacheAction Usage',
    ),
  ),
  'architecture' => 
  array (
    'meta' => 
    array (
      'title' => 'Saola Architecture - 4 Layers & 3 Lifecycles',
      'description' => 'Comprehensive guide to Saola\'s 4 architectural tiers: Laravel 13 backend, PHP AST compiler, Node.js CLI builder, and reactive client SPA.',
      'keywords' => 'saola architecture, laravel 13 spa, saola compiler, runtime contract, ast compiler',
    ),
    'hero' => 
    array (
      'kicker' => 'FOUNDATION',
      'title' => 'Saola System Architecture.',
      'desc' => 'Saola unites Laravel 13 backend robustness with seamless modern SPA interactivity. A single <code>.sao</code> source file compiles in parallel for both server-side SSR and client-side reactive runtime.',
      'backend' => 'Laravel 13 & saola/core',
      'compiler' => 'saola/compiler (PHP AST)',
      'builder' => '@saolabs/builder (CLI & Bundler)',
      'frontend' => '@saolabs/client (Reactive SPA)',
    ),
    's1' => 
    array (
      'kicker' => '01. OVERVIEW',
      'title' => '4-Layer Architecture: Server to Client DOM.',
      'desc' => 'The Saola ecosystem is engineered with clean boundary layers, bound by formal spec contracts:',
      'core_desc' => 'PHP core on Laravel: zero-static <code>System::context()</code> routing, base controllers (Web, Admin, Api), recursive module auto-discovery, 3-tier ViewContext hierarchy, Theme fallback engine, and SSR marker generation.',
      'compiler_desc' => 'Pure PHP <code>.sao</code> compiler using a single AST. Parses templates, directives, scripts, and styles; simultaneously emitting Blade templates (SSR) and TypeScript/JavaScript components (CSR) with semantic parity.',
      'builder_desc' => 'Build coordination CLI (<code>sao-compile</code>). Reads <code>sao.config.json</code>, scans views, executes compiler binaries, generates <code>registry.ts</code>, synthesizes <code>app.{ctx}.js</code> entry points, and integrates with Vite.',
      'client_desc' => 'Browser SPA runtime: Application container, theme-fallback Router, ViewManager, non-destructive DOM Hydration, Reactive State engine, PageCache, and client services (Http, Event, Store, Head…).',
      'sub' => 'Four Ecosystem Layers & Three Lifecycles',
      'core_title' => 'saola/core',
      'compiler_title' => 'saola/compiler',
      'builder_title' => '@saolabs/builder',
      'client_title' => '@saolabs/client',
      'lifecycles_sub' => 'Core Principle: The Three Lifecycles',
      'lifecycles_desc' => 'Every project directory strictly conforms to one of three lifecycles, completely eliminating handcrafted code pollution in generated code:',
      'lifecycles' => 
      array (
        'authored' => 
        array (
          'key' => 'Authored',
          'desc' => 'Human-written source code: located at <code>resources/saola/</code> (and the sole exception <code>resources/views/_system/</code> for system Blade templates). This is the only place developers edit UI and client logic.',
          'badge' => 'human',
        ),
        'generated' => 
        array (
          'key' => 'Generated',
          'desc' => '100% machine-generated code: <code>resources/views/{web,admin}/</code> (Blade), <code>resources/js/saola/</code> (TypeScript/Registry), <code>public/static/saola/{ctx}/</code> (Bundle). Safe to delete anytime; rebuilding regenerates everything cleanly.',
          'badge' => 'generated',
        ),
        'installed' => 
        array (
          'key' => 'Installed',
          'desc' => 'Independent theme/extension packages: located at <code>themes/{slug}/</code> at the root. Self-contained with configuration, views, and assets; install or uninstall themes without rebuilding the base app.',
          'badge' => 'self-contained',
        ),
      ),
    ),
    's2' => 
    array (
      'kicker' => '02. DIRECTORY STRUCTURE',
      'title' => 'Canonical Saola Project Directory Structure.',
      'sub' => 'Project-Wide Organization',
      'desc' => 'Saola cleanly partitions project source into <strong>Backend Modules</strong>, <strong>Authored Source (resources/saola/)</strong>, <strong>Independent Theme Packages (themes/)</strong>, <strong>Generated Output</strong>, and <strong>Client Static Assets</strong>:',
      'cw_title' => 'Canonical Saola Project Structure',
    ),
    's3' => 
    array (
      'kicker' => '03. BACKEND & CONTEXT ARCHITECTURE',
      'title' => 'Backend Architecture: Recursive Modularity & Context Awareness.',
      'sub' => 'Self-contained Modules & Context-Scoped Controllers',
      'desc' => 'Each Saola module functions as a self-contained business domain. Within the HTTP layer, controllers are <strong>explicitly partitioned per Context</strong> (Admin, Api, Web) with dedicated namespaces and base controllers:',
      'note' => '<strong>Flexible by Design:</strong> The structure above represents a complete domain layout. Modules do not need all 7 folders — view-only modules (like <code>Ping</code>, <code>Docs</code>) or API-only modules (like <code>Roster</code>) only declare their relevant controller and routes.',
      'asymmetry_sub' => 'Asymmetry of Four Contexts',
      'asymmetry_desc' => 'Context is a unified architectural concept spanning backend and frontend. Backend and frontend contexts intersect without requiring 1:1 symmetry:',
      'contexts' => 
      array (
        'web' => 
        array (
          'desc' => 'Full-stack web: Backend route + Blade SSR + Hydration into reactive SPA client. Declares both backend routes and frontend views.',
          'badge' => 'prefix /',
        ),
        'admin' => 
        array (
          'desc' => 'Backoffice operations: Built-in CRUD workflows, <code>auth</code> middleware, <code>permission:admin</code> checks, and form validation.',
          'badge' => 'prefix /admin',
        ),
        'api' => 
        array (
          'desc' => 'Backend-only context: Delivers high-throughput RESTful JSON via <code>ApiResponse</code> without rendering views or emitting Blade/frontend bundles.',
          'badge' => 'prefix /api',
        ),
        'mobile' => 
        array (
          'desc' => 'Frontend-only context: Webview/PWA app running pure CSR without Blade templates or SSR boot, querying the <code>api</code> context.',
          'badge' => 'pure CSR',
        ),
      ),
      'zero_static_sub' => 'Zero-Static State Registry Architecture',
      'zero_static_desc' => 'The <code>System</code> class operates purely as a Façade without holding state in static properties (<code>getStaticProperties()</code> is always empty). All module, route, menu, and permission state is maintained in a <code>Registry</code> managed by Laravel\'s Service Container:',
      'registry_items' => 
      array (
        'context' => 
        array (
          'desc' => 'Initializes fluent context builder, registering routes and attaching context-specific middleware.',
          'badge' => 'routing',
        ),
        'sub' => 
        array (
          'desc' => 'Generates recursive sub-modules, maintaining parent-child relations (parent, depth) and inheriting path prefixes.',
          'badge' => 'sub-module',
        ),
        'meta' => 
        array (
          'desc' => 'Assigns display labels and page titles for automated menu generation via <code>System::menu($context)</code>.',
          'badge' => 'metadata',
        ),
        'perm' => 
        array (
          'desc' => 'Binds access permissions to modules or route actions; aggregates permissions via <code>System::permissions($context)</code>.',
          'badge' => 'security',
        ),
      ),
      'routing_sub' => 'Context-Aware Routing Registration',
      'routing_desc' => 'Routes are not bundled into a single monolithic <code>routes/web.php</code>. Instead, each module declares its own routes via the Fluent API of <code>System::context()</code> within its <code>routes()</code> provider method:',
    ),
    's4' => 
    array (
      'kicker' => '04. VIEW & THEME ARCHITECTURE',
      'title' => 'Context View Organization, Bundle Contracts & Theming.',
      'sub' => 'Bundle Contract & Theming Fallback',
      'desc' => 'Handcrafted UI code lives solely inside <code>resources/saola/</code>, alongside independent themes in <code>themes/</code>:',
      'bundle_sub' => 'Client Bundle Contract (defineBundle)',
      'bundle_desc' => 'The exclusive contract for client logic configuration is <code>defineBundle</code> inside <code>bootstrap.ts</code> files. Developers never author manual <code>app.js</code> entries; the builder combines core and context bundles automatically:',
      'view_path_sub' => 'View Path Resolution Mechanism',
      'view_path_desc' => 'Saola uses hierarchical dotted notation along with the <code>__layout__</code> magic variable for maximal composition flexibility:',
      'view_path_items' => 
      array (
        'layout' => 
        array (
          'desc' => 'Resolves automatically to <code>web.layouts.base</code> under the <code>web</code> context, or <code>admin.layouts.base</code> under <code>admin</code>.',
          'badge' => 'layout',
        ),
        'include' => 
        array (
          'desc' => 'Loads a static partial template or shared snippet into the view.',
          'badge' => 'include',
        ),
        'controller' => 
        array (
          'desc' => 'Controllers map directly to views: <code>resources/saola/{context}/views/modules/user/profile.sao</code>.',
          'badge' => 'controller',
        ),
        'component_item' => 
        array (
          'desc' => 'Embeds a child <code>.sao</code> component into the current template, supporting props and <code>@children</code> slots.',
          'badge' => 'component',
        ),
      ),
      'precedence_sub' => '3-Tier View Context Precedence',
      'precedence_desc' => 'Each context manages its own independent view directory paths. Resolution follows a 3-tier hierarchy:',
      'precedence_cards' => 
      array (
        't1' => 
        array (
          'tag' => 'Tier 1 (Lowest)',
          'title' => 'Core Defaults',
          'desc' => 'Registered by <code>ViewContextServiceProvider</code>, establishing base folder convention <code>base = slug context</code> (e.g. <code>web</code>, <code>admin</code>).',
        ),
        't2' => 
        array (
          'tag' => 'Tier 2 (Application)',
          'title' => 'App Registration',
          'desc' => 'Configured inside <code>AppServiceProvider::configureViews()</code> in <code>$this->app->booted(...)</code>, overriding at worker level independent of package load order.',
        ),
        't3' => 
        array (
          'tag' => 'Tier 3 (Highest)',
          'title' => 'Theme (Per-request)',
          'desc' => 'Activated by <code>ThemeService</code> via the <code>ApplyTheme</code> middleware per request, allowing dynamic theming without cross-request bleed.',
        ),
      ),
      'fallback_sub' => '4-Tier Synchronous Theme Fallback (Zero-Rebuild Theming)',
      'fallback_desc' => 'Themes do not duplicate entire apps; they <strong>only contain modified views</strong>. Four synchronized system tiers automatically fall back to the base context view:',
      'fallback_steps' => 
      array (
        's1' => 
        array (
          'title' => 'ThemeAwareViewFinder (SSR Engine)',
          'desc' => 'When rendering Blade server-side (<code>@extends</code>, <code>@include</code>, <code>view()</code>), the finder checks the active theme first; if missing, it transparently falls back to base context.',
        ),
        's2' => 
        array (
          'title' => 'Component Resolution',
          'desc' => '<code>resolveRouteComponent</code> and <code>resolveClientViewKey</code> determine the precise client component key pointing to the exact active view.',
        ),
        's3' => 
        array (
          'title' => 'Global View Composer',
          'desc' => 'The wildcard composer <code>*</code> standardizes view names in a single centralized pass rather than per-controller patching.',
        ),
        's4' => 
        array (
          'title' => 'Client Runtime Fallback',
          'desc' => 'The <code>__view_fallback_from__</code> and <code>__view_fallback_to__</code> keys in <code>systemData</code> notify the client router and ViewManager to load the appropriate bundle.',
        ),
      ),
      'layout_sub' => 'Layout Composition: Block, Extend and Yield',
      'layout_desc' => 'Saola layout inheritance mirrors the elegance of Blade while integrating directly with the Client SPA ViewManager:',
      'cw_title' => 'Authored Source Code & Independent Theme Organization',
    ),
    's5' => 
    array (
      'kicker' => '05. PIPELINE & HYDRATION',
      'title' => 'Dual-Target Compilation Pipeline.',
      'sub' => 'Compilation Pipeline & Execution',
      'desc' => 'The Saola compiler processes <code>.sao</code> source in two distinct phases:',
      'stages' => 
      array (
        's1' => 
        array (
          'tag' => 'Stage 1',
          'title' => 'sao-compile (PHP CLI)',
          'desc' => 'Parses <code>.sao</code> AST, emitting parallel <strong>Blade templates</strong> for server (in <code>resources/views/{ctx}/</code> and <code>themes/{theme}/dist/views/</code>) and <strong>TypeScript views</strong> for client (in <code>resources/js/saola/{ctx}/</code>), generating <code>registry.ts</code> and <code>app.{ctx}.js</code> entry points.',
        ),
        's2' => 
        array (
          'tag' => 'Stage 2',
          'title' => 'Vite Bundler',
          'desc' => 'Compiles TypeScript, loads entries, and bundles optimized client JavaScript for each context into <code>public/static/saola/{ctx}/js/app.{ctx}.js</code>.',
        ),
      ),
      'lifecycle_sub' => 'Request Lifecycle: From URL to Reactive Interactivity',
      'lifecycle_steps' => 
      array (
        's1' => 
        array (
          'title' => 'Routing & Context Resolution (Server)',
          'desc' => 'On incoming request, <code>ApplyTheme</code> and context middleware execute first. <code>System::context()</code> matches route inside registered module without extraneous registry overhead.',
        ),
        's2' => 
        array (
          'title' => 'Controller Execution & View Binding (Server)',
          'desc' => 'Controller executes business logic, loads data from Service/Repository, and packages view response with SSR boot payload.',
        ),
        's3' => 
        array (
          'title' => 'Blade Full HTML Render (Server)',
          'desc' => 'All layouts, slots, blocks, and child components render into complete semantic HTML with unique dynamic comment markers and injected <code>$__helper</code>.',
        ),
        's4' => 
        array (
          'title' => 'Client Hydration & DOM Claiming (Browser)',
          'desc' => '<code>@saolabs/client</code> runtime claims existing DOM nodes via markers and SSR boot data, activating listeners and subscriptions <em>without re-rendering DOM</em>.',
        ),
        's5' => 
        array (
          'title' => 'Transition to Full SPA Mode (Browser)',
          'desc' => 'Subsequent navigations fetch delta JSON via API, reusing parent layout shells (Layout Reuse) and diffing only altered child view regions.',
        ),
      ),
      'payload_sub' => 'Optimized Boot Payload (window.APP_CONFIGS)',
      'payload_desc' => 'SPA boot payload is trimmed aggressively (over 62% payload reduction, 17.4KB down to ~6.6KB), containing only fields actually consumed by the client:',
      'payload_items' => 
      array (
        'routes' => 
        array (
          'desc' => 'Single consolidated route registry instead of separate <code>allRoutes</code> and <code>routes</code>, preventing duplicate router registration.',
          'badge' => 'optimized',
        ),
        'bundles' => 
        array (
          'desc' => 'Loads solely active theme bundles selected by server, eliminating guesswork and asset overfetching.',
          'badge' => 'optimized',
        ),
        'csrf' => 
        array (
          'desc' => 'Extracted cleanly from <code>&lt;meta name="csrf-token"&gt;</code> in <code>page.begin</code> rather than duplicate JSON embedding.',
          'badge' => 'optimized',
        ),
        'ssr_boot' => 
        array (
          'desc' => 'Emits inline boot script identifying viewId and view path for instantaneous DOM claiming and hydration.',
          'badge' => 'hydration',
        ),
      ),
      'octane_note' => '<strong>Octane Safe & Request Scoped:</strong> In persistent worker environments (Laravel Octane, FrankenPHP, Swoole), Saola isolates state strictly per-request via <code>ViewContextManager</code> and <code>ViewHelperService</code> (injected automatically via View Composer), eliminating cross-request data leaks.',
    ),
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'Contexts, Modules & Controllers',
      'button' => 'Read Next →',
    ),
  ),
  'sao_file' => 
  array (
    'meta' => 
    array (
      'title' => 'Structure of .sao Files - Saola Single-File Components',
      'description' => 'Comprehensive guide to Saola\'s .sao Single-File Component architecture: Directive declarations, @template, @script, @style, and compilation workflows.',
      'keywords' => 'sao file, single file component, sao syntax, template sao, script sao, style sao, saola sfc',
    ),
    'hero' => 
    array (
      'kicker' => 'AUTHORING VIEWS',
      'title' => 'Structure of .sao files.',
      'desc' => 'A <code>.sao</code> file is a Single-File Component (SFC) composed of 4 sections in strict order: Header declarations, Interface template, Script setup logic, and Scoped styles.',
    ),
    's1' => 
    array (
      'kicker' => 'Single-file component',
      'title' => 'Four sections in strict sequence.',
      'desc' => 'A <code>.sao</code> file encapsulates declarations, template markup, <code>&lt;script setup&gt;</code> logic, and <code>&lt;style&gt;</code> within a single unified component file:',
      'p1_title' => 'Top-level or setup declarations',
      'p2_title' => 'HTML markup + Directives',
      'p3_title' => 'TypeScript / JavaScript logic',
      'p4_title' => 'Scoped or global CSS',
    ),
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'All Directives Reference',
      'button' => 'Read Next →',
    ),
    'p1_desc' => '<code class="directive-token">import</code>&nbsp; <code class="directive-token">vars</code>&nbsp; <code class="directive-token">states</code>&nbsp; <code class="directive-token">props</code>&nbsp; <code class="directive-token">computed</code>&nbsp; <code class="directive-token">const</code>',
    'p1_note' => 'Authored at the top of file or <strong>inside <code>&lt;script setup&gt;</code></strong>. Both locations share identical scope; setup declarations support standard TypeScript typing.',
    'p2_desc' => '<code>&lt;template&gt;</code> or <code>&lt;sao:blade&gt;</code> triggers <em>modern syntax</em> (JS expressions, helper invocations without <code>$</code>). The <code>&lt;blade&gt;</code> tag retains classic PHP syntax.',
    'p3_sub' => 'No export default required',
    'p3_desc1' => '<strong>Modern Syntax:</strong> Declare functions directly at the top level. Saola <strong>removed the mandatory</strong> <code>export default { ... }</code> for clean, idiomatic authoring.',
    'p3_desc2' => 'This is also where <code>import type</code> and typed declarations reside: <code>@state(count: number = 0)</code>.',
    'p4_desc' => '<code>&lt;style scoped&gt;</code> automatically isolates CSS to the view subtree; standard <code>&lt;style&gt;</code> emits shared CSS.',
    'script_setup_title' => 'Standardized Script Setup: No export default',
    'script_setup_desc' => 'The modern Saola compiler streamlines DX similar to Vue 3 Script Setup. Comparing the two paradigms:',
    'script_setup_table' => 
    array (
      'fn' => 'Modern: <code>function handleSave() { ... }</code> &nbsp;—&nbsp; Legacy: <code>methods: { handleSave() { ... } }</code>',
      'state' => 'Modern: Read <code>count</code>, write <code>setCount(count + 1)</code> &nbsp;—&nbsp; Legacy: <code>this.count</code>',
      'lifecycle' => 'Modern: Top-level <code>function mounted() { ... }</code> &nbsp;—&nbsp; Legacy: <code>mounted() { ... }</code> in object',
      'vars' => 'Modern: <code>let timer = null; const id = 12;</code> independent local variables without reactive overhead',
      'fn_key' => 'Function Declaration',
      'state_key' => 'State Access',
      'lifecycle_key' => 'Lifecycle Hooks',
      'vars_key' => 'Local Scope Variables',
    ),
    'backward_compat' => '<strong>Backward Compatibility:</strong> Classic <code>export default { ... }</code> syntax remains fully supported. The compiler detects and adapts automatically.',
    'modern_vs_legacy_title' => 'Modern syntax vs legacy',
    'modern_vs_legacy_desc' => 'The wrapping tag defines expression syntax conventions:',
    'modern_table' => 
    array (
      'var' => 'Modern: <code>user.name</code> &nbsp;—&nbsp; Legacy: <code>$user->name</code>',
      'loop' => 'Modern: <code>items as item</code> &nbsp;—&nbsp; Legacy: <code>$items as $item</code>',
      'concat' => 'Modern: Template literal <code>`Hello ${name}`</code> &nbsp;—&nbsp; Legacy: <code>\'Hello \' . $name</code>',
      'ternary' => 'Modern: <code>item.isActive ? \'active\' : \'\'</code> &nbsp;—&nbsp; Legacy: PHP ternary expression',
      'var_key' => 'Variable Access',
      'loop_key' => 'Loop Syntax',
      'concat_key' => 'Concatenation',
      'ternary_key' => 'Ternary Operator',
    ),
    'preprocessor_note' => '<strong>Preprocessor Pipeline:</strong> Saola compiler executes two passes: Pass 1 collects directives and normalizes script setup, Pass 2 emits synchronized Blade SSR and TypeScript Runtime.',
    'full_source_title' => 'Complete reference SFC',
    'full_source_desc' => 'Below is a real-world <code>.sao</code> file harmonizing all 4 architectural zones:',
    'hero_desc' => 'A <code>.sao</code> file is a Single-File Component (SFC) comprising 4 distinct sections in order: Top Declarations, UI Template, Script Setup Logic, and Scoped Styles.',
    'full_example' => 
    array (
      'kicker' => 'INTEGRATED EXAMPLE',
      'title' => 'Full Component',
      'likes' => 'Likes',
      'close' => 'Close',
      'edit' => 'Edit',
    ),
  ),
  'system_vars' => 
  array (
    'meta' => 
    array (
      'title' => 'System Variables - Saola Docs',
      'description' => 'System variables reference in Saola: __context__, __module__, __view__, __layout__, __session__, __auth__, __locale__ and contextual usage.',
      'keywords' => 'saola system vars, __context__, __layout__, __module__, global variables',
    ),
    'hero' => 
    array (
      'kicker' => 'REFERENCE',
      'title' => 'System variables.',
      'desc' => 'Two distinct categories: Path variables provisioned by contexts for authoring, and Identity variables emitted by the compiler for DOM reconciliation.',
    ),
    's1' => 
    array (
      'kicker' => 'Context provisioned, author consumed',
      'title' => 'Writing view paths without hardcoding contexts.',
      'desc' => 'Each context registers view roots, and <code>ViewContextManager</code> constructs matching path lookup tables. A single <code>@extends(__layout__ + \'base\')</code> resolves to <code>web.layouts.base</code> in web context and <code>admin.layouts.base</code> in admin context.',
    ),
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'All Directives Reference',
      'button' => 'Read Next →',
    ),
    'hero_title' => 'Write view paths without hardcoding contexts.',
    'hero_desc' => 'Each context declares its directory structure, and <code>ViewContextManager</code> compiles corresponding variables. The same <code>@extends(__layout__ + \'base\')</code> points to <code>web.layouts.base</code> in web context and <code>admin.layouts.base</code> in admin context.',
    'vars' => 
    array (
      'base' => 'Root view directory of the active context',
      'layout' => 'Layout directory — used with <code>@extends</code>',
      'module' => 'Module directory — page roots of each module',
      'component' => 'Reusable components — commonly used with <code>@import</code>',
      'partial' => 'Small view partial without isolated lifecycle',
      'template' => 'Shared view template across areas',
      'page' => 'Static page of the context',
      'system' => 'Core system views, invariant across contexts',
    ),
    'usage_title' => 'Usage',
    'note' => 'Values already include a trailing dot (<code>web.layouts.</code>), so concatenate directly without extra dots.',
    'change_dir' => 'To change directories, configure <code>directories</code> on context registration — variables adapt automatically.',
    's1_kicker' => 'PATHS',
    's1_sub' => 'Provided by Context',
    's2_kicker' => 'LOOPS',
    's2_sub' => 'The only variable you author',
    's2_title' => '<code>__loop</code> available inside <code>@foreach</code>.',
    's2_desc' => 'This is the only variable in this group authored directly in <code>.sao</code>. The compiler maps it to Laravel <code>$loop</code> on Blade, so do not write <code>$loop</code> — the JavaScript side does not possess that variable.',
    's3_kicker' => 'IDENTIFIERS',
    's3_sub' => 'Generated by compiler, never authored',
    's3_title' => 'Same identity, dual syntax across two outputs.',
    's3_desc' => '<strong>None of the following variables should be written in <code>.sao</code>.</strong> They only exist in compiled output, ensuring both branches identify matching elements. The <code>$</code> sigil is PHP-only; JavaScript uses the identical name without <code>$</code>.',
    's3_vars' => 
    array (
      'view_id' => 'Runtime view <em>instance</em> identifier (<code>v0</code>, <code>v1</code>…). Concatenated with element ID into class <code>v0-e1</code> so hydration targets the exact node.',
      'view_path' => 'String view path, e.g. <code>web.modules.docs.mask</code>. Present only in JavaScript, used for registry lookups and asset reference-counting.',
      'view_type' => 'View classification: page, layout, or component. Exists only in JavaScript.',
      'component_registry' => 'Tag name → view path mapping, generated from <code>@import</code> for custom element resolution.',
      'children_content' => 'Component slot children. In <code>.sao</code> you write <code>@children</code>; this is its compiled representation.',
    ),
    'note_dollar' => 'Seeing <code>$</code> inside a <code>.sao</code> file means only two things: it is an illustrative snippet of Blade output, or uses legacy <code>&lt;blade&gt;</code> wrappers. Modern templates contain zero <code>$</code> sigils.',
    'note_instance' => '<code>__VIEW_ID__</code> is <strong>per-instance</strong>, assigned at runtime — never bake it into static CSS files. For stable view identifiers, use compiler-generated scoped classes from <code>&lt;style scoped&gt;</code>, see :link.',
    'link_directives' => 'directive reference',
  ),
  'reactivity' => 
  array (
    'meta' => 
    array (
      'title' => 'State & Element API - Saola Reactivity System',
      'description' => 'Reactivity mechanics in Saola: @states declarations, automated state updates, Element API, and 2-way DOM synchronization.',
      'keywords' => 'saola reactivity, state management, element api, states directive, reactive updates',
    ),
    'hero' => 
    array (
      'kicker' => 'AUTHORING VIEWS',
      'title' => 'State and Element API.',
      'desc' => 'State resides in closures rather than proxies, with all dependencies computed ahead-of-time by the compiler. Compiled output calls fixed ViewController methods.',
    ),
    's1' => 
    array (
      'kicker' => 'State and Updates',
      'title' => 'State lives in closures, not proxies.',
      'desc' => 'Each state variable is registered into StateManager while living inside the constructor closure. Render factories access variables directly in scope without runtime dependency tracking.',
    ),
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'Lifecycle & DOM Markers',
      'button' => 'Read Next →',
    ),
    's1_title' => 'State lives in closures, not proxies.',
    's1_desc' => 'Each state variable registers with StateManager and resides in constructor closures. Re-rendering selectively updates exact dependents without full tree diffing.',
    'c1_title' => 'Dual write paths',
    'c1_desc' => '<code>setX(v)</code> is the public user API, always active. <code>update$x(v)</code> runs only prior to mounting without triggering subscribers — used for initial prop hydration.',
    'c2_title' => 'Frame batching',
    'c2_desc' => 'Multiple state mutations in the same tick are batched into a single <code>requestAnimationFrame</code> flush. Three consecutive sets re-render once.',
    'c3_title' => 'In-place mutation detection',
    'c3_desc' => 'Invoking setters with identical object references causes StateManager to perform shallow diffing against previous snapshots: mutated arrays or objects trigger reactivity properly.',
    'c4_title' => 'Lazy memoization',
    'c4_desc' => 'Dirty dependencies mark states for lazy evaluation on read. Computed slots share the state table, resolving nested computed dependencies in correct topological order.',
    'note_deep' => '<strong>Not deep reactivity.</strong> An intentional design: zero runtime proxies, zero runtime dependency tracking. All dependencies are inferred at build time, with the runtime maintaining flat index arrays.',
    'demo_kicker' => 'LIVE DEMO',
    'demo_sub' => 'Interactive State & Direct Binding',
    'demo_title' => 'Live Sandbox: Stepper Counter & Two-way Binding.',
    'demo_desc' => 'The widget below runs live on Saola Runtime. Clicking buttons or typing triggers fine-grained reactivity and instantaneous DOM updates:',
    'demo_counter_label' => '1. Isolated State with Stepper',
    'demo_counter_dec' => 'Decrease',
    'demo_counter_inc' => 'Increase',
    'demo_counter_reset' => '↺ Reset',
    'demo_bind_label' => '2. Two-way Binding with @bind',
    'demo_bind_ph' => 'Enter name...',
    'demo_greet' => 'Hello, :name! 👋',
    'runtime_title' => 'Compiler targets a fixed set of runtime methods.',
    'runtime_desc' => 'Compiled output produces no raw HTML strings. It invokes fixed ViewController methods, each yielding reactive elements or DOM nodes.',
    'methods' => 
    array (
      'wrapper' => 'View root, producing boundary marker pairs',
      'html' => 'DOM element with attrs, props, and event configs',
      'text' => 'Static text node',
      'output' => 'Reactive value expression, escaped or raw',
      'reactive' => 'Conditional or iterative container receiving <code>render()</code> callbacks',
      'foreach' => 'Keyed loop with slot caching, taking <code>keyFn</code> and <code>itemFn</code>',
      'include' => 'Child view instantiation, receiving <code>stateKeys</code> for prop binding',
      'extend_view' => 'Returns parent view substituting view root',
      'block' => 'Layout block outlet definition',
      'section' => 'Traditional Blade-style section',
    ),
    'rules_title' => 'Three fundamental laws',
    'rule1' => 'Lazy factories — run only inside <code>render()</code> or re-render, never in constructors.',
    'rule2' => 'Explicit insertion points — elements never invoke <code>appendChild</code> independently; parents allocate mounting slots.',
    'rule3' => 'Full lifecycle — each element implements <code>render · start · pause · resume · destroy</code>, with children inheriting parent lifecycles.',
    'foreach_constraint' => '<strong><code class="directive-token">foreach</code> Constraint:</strong> Slots are reused only when item references remain stable. Mutable array operations (sort/reverse) must produce fresh references for runtime recognition.',
    'demo' => 
    array (
      'source_label' => 'Corresponding .sao Source Code',
    ),
  ),
  'helpers' => 
  array (
    'meta' => 
    array (
      'title' => 'Expression Helpers - Saola Docs',
      'description' => 'Catalog of helper functions available in Saola\'s {{ }} interpolation: string, date, number, array, and object helpers synchronized across SSR and CSR.',
      'keywords' => 'saola helpers, interpolation helpers, helper functions, format helpers',
    ),
    'hero' => 
    array (
      'kicker' => 'AUTHORING VIEWS',
      'title' => 'Helpers in <code>&#123;&#123; &#125;&#125;</code> expressions.',
      'desc' => 'Expressions run twice across distinct runtimes: PHP during Blade SSR, and JavaScript during client CSR. This reference documents methods available symmetrically across both.',
    ),
    's1' => 
    array (
      'kicker' => 'How divergence happens',
      'title' => 'Two implementations, one unified name.',
      'desc' => 'The compiler does not check method existence. Encountering calls in expressions, it prefixes registered view helpers with <code>App.View.x()</code> or standard utilities with <code>App.Helper.x()</code>, leaving PHP to resolve its branch natively.',
    ),
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'Runtime & DOM Ownership',
      'button' => 'Read Next →',
    ),
    'kicker1' => 'MECHANICS',
    'kicker1_sub' => 'Why parity diverges',
    'title1' => 'Two implementations, one name.',
    'desc1' => 'The compiler does not check function existence. Encountering an expression call, it identifies safe vs risky symbols and generates corresponding code.',
    'box_title' => 'two outputs',
    'box_tag' => 'ONE EXPRESSION',
    'consequence' => 'Consequence: a name present on one side only will <strong>compile cleanly, render correct SSR HTML, then crash during hydration</strong> (or vice-versa).',
    'kicker2' => 'SAFE',
    'kicker2_sub' => 'Use freely',
    'title2' => '51 names available on both platforms.',
    'desc2' => 'The safe zone. Mostly PHP builtins reimplemented in JavaScript within <code>HelperService</code>:',
    'kicker3' => 'DIVERGENT',
    'kicker3_sub' => 'Three categories to avoid',
    'title3' => 'What fails, and where.',
    'g1_title' => 'SSR runs · CSR crashes — 11 names',
    'g1_desc' => 'Laravel server-only functions. The compiler compiles them to <code>App.Helpers.name()</code> in JS where they do not exist:',
    'g1_workaround' => 'Workaround: resolve in controllers and pass into views via data. Template expressions should remain purely presentational.',
    'g2_title' => 'CSR runs · SSR crashes — 15 names',
    'g2_desc' => 'The reverse: present in <code>HelperService</code> but missing in raw PHP. Carbon methods (<code>$date->diffInDays()</code>) or Str calls mistyped as standalone functions:',
    'g2_slug' => 'Core provides <code>generate_slug</code>',
    'g2_truncate' => 'PHP uses <code>Str::limit</code>',
    'g3_title' => 'Crashes on both platforms — 15 names',
    'g3_desc' => 'Names listed in compiler <code>KNOWN</code> registry but never implemented anywhere:',
    'g3_workaround' => 'Replacements: <code>isMobile()</code> uses core <code>is_mobile()</code> passed via data; <code>asset()</code> uses system var <code>__asset__</code>; auth functions read via <code>$view.auth</code>.',
    'kicker4' => 'COLLECTION',
    'kicker4_sub' => 'Method chaining',
    'title4' => '<code>collect()</code> supported on both sides.',
    'desc4' => 'The cleanest way to manipulate collections without parity concerns: <code>collect()</code> returns Laravel collections during SSR and JavaScript <code>Collect</code> during CSR:',
    'kicker5' => 'RULES',
    'kicker5_sub' => 'Zero disparity checklist',
    'title5' => 'Three rules to remember.',
    'rule1' => 'Template expressions should only touch <em>variables</em> and the 51 whitelisted helpers above. Compute everything else in controllers or masks.',
    'rule2' => 'Introducing a shared helper requires additions in <strong>two</strong> places: PHP module helper and <code>App.Helpers</code>.',
    'rule3' => 'When in doubt, load the URL directly (SSR path) then navigate internally (CSR path). Parity breaks when the two outputs differ.',
    'stats' => 
    array (
      'both' => 'DUAL TARGET',
      'disparity' => 'DISPARITY',
    ),
    'g2_carbon_1' => 'In PHP, these are Carbon methods rather than global functions',
    'g2_carbon_2' => 'Also Carbon instance methods',
    'g2_format_snake' => 'Core provides snake_case variants: <code>format_date</code>, <code>format_number</code>, <code>format_currency</code>',
    'tag_datetime' => 'datetime',
    'tag_format' => 'format',
    'tag_string' => 'string',
  ),
  'tag_directives' => 
  array (
    'meta' => 
    array (
      'title' => 'Tag Directives (#) - Concise Syntax | Saola Docs',
      'description' => 'Learn Saola tag directives (#): #if, #foreach, #await directly on HTML tags, minimizing markup and streamlining DOM markers.',
      'keywords' => 'tag directives saola, tag hashtag syntax, #if, #foreach, #await, tag syntax saola',
    ),
    'hero' => 
    array (
      'kicker' => 'TAG DIRECTIVES',
      'title' => 'Tag Directives (#).',
      'desc' => 'Inline attribute syntax on HTML elements: <code>#if</code>, <code>#switch</code>, <code>#foreach</code>... The compiler desugars attributes into standard directive blocks during pre-processing — saving lines and flattening template trees with zero runtime overhead and identical marker contracts.',
    ),
    's1' => 
    array (
      'kicker' => 'FOUNDATION',
      'sub' => 'Pre-processing & AST Desugaring',
      'title' => 'Pure Syntactic Sugar — Desugars into Block Directives.',
      'desc' => 'Writing <code>&lt;p #if="open"&gt;…&lt;/p&gt;</code> is equivalent to <code>@if(open) &lt;p&gt;…&lt;/p&gt; @endif</code>. The preprocessor <code>Support\\Html::expandTagDirectives()</code> scans template trees and desugars all <code>#</code> attributes into corresponding <code>@</code> blocks prior to AST parsing and expression compilation.',
      'cards' => 
      array (
        'no_runtime' => 
        array (
          'tag' => 'Zero Runtime Overhead',
          'title' => 'Source-Level Desugaring',
          'desc' => 'The desugarer produces standard <code>@if</code>, <code>@switch</code>, <code>@foreach</code> structures. Downstream compiler passes operate uniformly regardless of initial authoring style.',
        ),
        'sync' => 
        array (
          'tag' => '100% Parity',
          'title' => 'Marker & ID Preservation',
          'desc' => 'Because both compile to the exact same block tree, comment markers (<code>&lt;!--s:r:...--&gt;</code>) and DOM identifiers (<code>e1r1k11</code>) align perfectly between Blade SSR and TypeScript Client.',
        ),
        'safe_expr' => 
        array (
          'tag' => 'Expression Safety',
          'title' => 'Automatic State Variable Mapping',
          'desc' => 'Expressions within <code>#if="cond"</code> share the identical compilation pipeline: prepending <code>$cond</code> in Blade SSR while maintaining reactive <code>cond</code> in client closures.',
        ),
        'typo_safe' => 
        array (
          'tag' => 'Strict Validation',
          'title' => 'Closed Keyword Set',
          'desc' => 'Only 10 validated keywords are permitted after <code>#</code>. Typos like <code>#fi="x"</code> trigger immediate compile errors and never escape into rendered HTML attributes.',
        ),
      ),
      'compare_sub' => 'Choosing Between Tag and Block Syntax',
      'compare' => 
      array (
        'tag_syntax' => 
        array (
          'key' => 'Use Tag Syntax <code>#</code>',
          'desc' => 'When conditions or loops apply cleanly to <strong>exactly one HTML element</strong> or component (including deep child hierarchies). Keeps templates flat and saves open/close delimiter lines.',
          'badge' => 'Recommended',
        ),
        'block_syntax' => 
        array (
          'key' => 'Use Block Syntax <code>@</code>',
          'desc' => 'Mandatory when wrapping <strong>multiple sibling elements</strong> without introducing wrapper <code>&lt;div&gt;</code> tags, around raw text nodes, or across non-element boundaries.',
          'badge' => 'Block Scope',
        ),
      ),
    ),
    's2' => 
    array (
      'kicker' => 'KEYWORD SET',
      'sub' => 'Supported Directives Catalog',
      'title' => 'Ten Validated Directives Permitted After #.',
      'desc' => 'The <code>#</code> attribute prefix represents a <strong>strictly closed set</strong>. Any unrecognized keyword immediately throws a <code>CompileException</code>:',
      'items' => 
      array (
        'if' => 
        array (
          'desc' => 'Primary branching condition. Encloses the entire host element.',
          'badge' => 'branching',
        ),
        'elseif' => 
        array (
          'desc' => 'Subsequent branch. Must reside on an immediate sibling element directly following <code>#if</code> or <code>#elseif</code>.',
          'badge' => 'branching',
        ),
        'else' => 
        array (
          'desc' => 'Default fallback branch. Takes no expression. Must be an immediate sibling element.',
          'badge' => 'branching',
        ),
        'switch' => 
        array (
          'desc' => 'Multi-way conditional switch. <strong>Special:</strong> Wraps inner contents (host parent element renders normally).',
          'badge' => 'selection',
        ),
        'case' => 
        array (
          'desc' => 'Specific case branch inside <code>#switch</code>, must be direct child. Automatically inserts <code>@break</code>.',
          'badge' => 'selection',
        ),
        'default' => 
        array (
          'desc' => 'Default case branch inside <code>#switch</code>, takes no value. Automatically inserts <code>@break</code>.',
          'badge' => 'selection',
        ),
        'foreach' => 
        array (
          'desc' => 'Array or collection iteration. Encloses the entire host element.',
          'badge' => 'loop',
        ),
        'for' => 
        array (
          'desc' => 'Traditional counter loop. Encloses the entire host element.',
          'badge' => 'loop',
        ),
        'while' => 
        array (
          'desc' => 'Conditional evaluation loop. Encloses the entire host element.',
          'badge' => 'loop',
        ),
        'key' => 
        array (
          'desc' => 'Loop companion directive (pairs with <code>#foreach</code>/<code>#for</code>), declares stable DOM slot identity.',
          'badge' => 'identifier',
        ),
      ),
      'note' => '<strong>Note on <code>#</code> in HTML and CSS:</strong> The compiler strictly processes <code>#</code> characters when positioned as an <strong>attribute name prefix</strong> starting with <code>#</code>. CSS color hex codes (<code>style="color: #fff"</code>), anchor links (<code>href="#top"</code>), or strings inside <code>{{ ... }}</code> expressions remain 100% untouched.',
    ),
    's3' => 
    array (
      'kicker' => 'BRANCHING',
      'sub' => '#if · #elseif · #else',
      'title' => 'Flexible Branching from Single Elements to Entire Subtrees.',
      'p1' => '<strong>1. Simple Elements:</strong> Encloses a single host element.',
      'p2' => '<strong>2. Sibling Chaining:</strong> <code>#elseif</code> and <code>#else</code> branches must be contiguous sibling elements separated only by whitespace or comments.',
      'p3' => '<strong>3. Multi-layer Parent Trees:</strong> When attaching <code>#if</code> to an outer wrapper element, the compiler locates the matching closing tag and encloses the full subtree. Emits <strong>one single reactive scope</strong> for the condition; inner child bindings retain independent subscriptions without unnecessary re-renders.',
    ),
    's4' => 
    array (
      'kicker' => 'SWITCH',
      'sub' => '#switch · #case · #default',
      'title' => 'Container Inner Wrapping with Automatic Breaks.',
      'desc' => '<code>#switch</code> behaves differently from <code>#if</code>: it <strong>does not enclose its own host tag</strong>, but rather <strong>wraps its inner children</strong>. The parent container always renders to DOM normally, with children branched conditionally based on evaluated value.',
      'after_lower' => 'Upon desugaring, the compiler automatically generates <code>@break</code> statements after each branch — no manual breaks required:',
      'note' => '<strong>Strict Invariants of #switch:</strong> Direct children of an element bearing <code>#switch</code> must carry <code>#case</code> or <code>#default</code>. Inserting bare text nodes or unconditional tags between switch branches triggers a compile-time exception to prevent SSR/CSR state drift.',
    ),
    's5' => 
    array (
      'kicker' => 'LOOPS',
      'sub' => '#foreach · #for · #while and #key',
      'title' => 'Concise List Iteration on Repeating Elements.',
      'desc' => 'Declare <code>#foreach</code> directly on repeating elements (such as <code>&lt;li&gt;</code>, <code>&lt;tr&gt;</code>, <code>&lt;div.card&gt;</code>), paired with <code>#key</code> to assign unique identifier attributes per list item:',
      'cards' => 
      array (
        'order' => 
        array (
          'tag' => 'Flexible Order',
          'title' => '#key Position Independence',
          'desc' => 'You can place <code>#key</code> before or after <code>#foreach</code> on the same element: <code>&lt;tr #key="r.id" #foreach="rows as r"&gt;</code> is completely valid.',
        ),
        'perf' => 
        array (
          'tag' => 'DOM Performance',
          'title' => 'ForeachSlotCache',
          'desc' => 'The <code>#key</code> attribute allows the runtime to preserve existing DOM nodes when lists reorder or mutate, eliminating re-creation and visual flicker.',
        ),
      ),
    ),
    's6' => 
    array (
      'kicker' => 'INVARIANTS',
      'sub' => 'Four Invariants to Remember',
      'title' => 'Defensive Design with Early Compile-Time Enforcement.',
      'rules' => 
      array (
        'r1' => 
        array (
          'key' => '1. One Element — One Control Directive',
          'desc' => 'Never combine <code>#if</code> and <code>#foreach</code> on the same element. Saola strictly forbids this ambiguity. <em>Solution:</em> Move <code>#if</code> down to a child element or pre-filter the array in controller/computed state.',
          'badge' => 'mandatory',
        ),
        'r2' => 
        array (
          'key' => '2. Tags with # Must Have Explicit Closing',
          'desc' => 'Tags carrying <code>#</code> cannot be unclosed. Non-void elements require matching opening/closing tags (<code>&lt;div&gt;...&lt;/div&gt;</code>); void elements must be self-closing (<code>&lt;img ... /&gt;</code>).',
          'badge' => 'syntax',
        ),
        'r3' => 
        array (
          'key' => '3. Branch Chains Must Be Contiguous Siblings',
          'desc' => 'No other HTML elements may be interspersed between elements bearing <code>#if</code> and <code>#elseif</code>/<code>#else</code>. They must sit side-by-side inside the same parent container.',
          'badge' => 'structure',
        ),
        'r4' => 
        array (
          'key' => '4. No Interleaved Tag and Block Boundaries',
          'desc' => 'Do not open an <code>@if</code> block outside and close a tag carrying <code>#</code> inside or vice-versa. Nested hierarchical scopes must remain strictly layered.',
          'badge' => 'nesting',
        ),
      ),
    ),
    's7' => 
    array (
      'kicker' => 'EXPERIENCE',
      'sub' => 'Interactive Comparison',
      'title' => 'Real-Time Verification on Interactive Demo.',
      'desc' => 'The Lab section provides an interactive two-way demo comparing block directives and tag directives side-by-side. Toggle state modes, increment counters, and inspect corresponding source codes:',
      'demo_note' => '<strong>Tag Directives Demo:</strong> Toggle <code>mode = a | b | x</code> states, loop table datasets, and inspect comparative code outputs between <code>@</code> and <code>#</code> syntax.',
      'demo_btn' => 'Open Interactive Demo ↗',
    ),
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'State & Reactivity',
      'button' => 'Read next →',
    ),
  ),
  'directives' => 
  array (
    'meta' => 
    array (
      'title' => 'All Directives in Saola - Comprehensive Guide',
      'description' => 'Comprehensive reference for Saola directives: Conditionals @if, loops @foreach, events @click, bindings @bind, layouts @extends and @block.',
      'keywords' => 'saola directives, if foreach bind click, blade directives, template syntax',
    ),
    'hero' => 
    array (
      'kicker' => 'REFERENCE',
      'title' => 'All directives.',
      'desc' => 'Each directive below includes syntax, operational mechanics, runnable code samples, and gotchas. Directives emit synchronized code for Blade SSR and JavaScript runtime.',
    ),
    'demo' => 
    array (
      'card_tag' => 'Interactive Showcase: @if, @click & @class',
      'title' => 'Experience core directives live',
      'desc' => 'Click the tabs below to observe how <code>@click</code>, <code>@class</code>, and <code>@if</code> collaborate to control view rendering:',
      'btn_all' => 'All Directives',
      'btn_ssr' => 'Server Group (SSR)',
      'btn_csr' => 'Client Group (SPA)',
      'msg_all' => '🌐 <strong>All Directives:</strong> All 43 directives operate with identical semantics across Blade SSR and client SPA.',
      'msg_ssr' => '🖥️ <strong>Server-side (Blade):</strong> <code>@extends</code>, <code>@block</code>, <code>@include</code> build SEO-ready HTML accessible prior to JavaScript execution.',
      'msg_csr' => '⚡ <strong>Client-side (Runtime):</strong> <code>@bind</code>, <code>@click</code>, <code>@class</code> take over DOM updates via micro-ticks without page reloads.',
    ),
    'toc' => 
    array (
      'decl' => 'Declarations',
      'output' => 'Output',
      'flow' => 'Flow Control',
      'attrs' => 'Attributes & Binding',
      'events' => 'Events',
      'layout' => 'Layout & Component',
      'assets' => 'Page Assets',
      'utils' => 'Permissions & Forms',
      'magic' => 'Magic Variables',
    ),
    'next' => 
    array (
      'label' => 'Next',
      'title' => 'Tag Directives',
      'button' => 'Read Next →',
    ),
    'toc_aria' => 'Directive Groups',
    'sections' => 
    array (
      'khai_bao' => 
      array (
        'title' => 'Declarations',
        'lead1' => 'Determines which variables are reactive and which are static. Preserves your exact declaration order.',
        'lead2' => 'Can be written in <strong>two places</strong> with identical scope: outside <code>&lt;template&gt;</code>, or <strong>inside <code>&lt;script setup&gt;</code></strong> — the latter enables TypeScript type annotations and co-located <code>import type</code> statements. See <a href=":setup_url">setup demo</a>.',
        'items' => 
        array (
          'vars' => 
          array (
            'kind' => 'Server Data',
            'sig' => '@vars(name_1, name_2 = default, ...)',
            'desc' => 'Declares variables passed down from the controller. <strong>Recommended to declare once at view start</strong> (right after <code>@import</code> if present). Multiple comma-separated variables can be declared with default values. Server variables represent static render-time payload and are non-reactive.',
          ),
          'props' => 
          array (
            'kind' => 'Component Inputs',
            'sig' => '@props({ prop_1: default_1, prop_2: default_2, ... })',
            'desc' => 'Declares component input properties. <strong>Recommended to declare once at component top</strong> as an object of prop keys and defaults. Props function as reactive slots: when the parent modifies bound state, runtime pushes updates into <em>the live child instance</em> without re-rendering child view.',
            'note' => 'Props passed in <code>&lt;component-tag&gt;</code> or <code>@include</code> adhere to Saola object syntax (<code>key: value</code>), synchronized with <code>@props</code> and <code>@states</code>.',
          ),
          'states' => 
          array (
            'kind' => 'Reactive',
            'sig' => '@states({ state_1: initial_1, ... })',
            'desc' => 'Declares reactive view state block as an object. Evaluated once during view instantiation; changes trigger micro-tick batch DOM updates.',
            'note' => 'State properties are Proxied: mutations via <code>this.count++</code> or <code>setState({ count: 1 })</code> propagate reactively.',
          ),
          'state' => 
          array (
            'kind' => 'Reactive',
            'sig' => '@state(name = initial_val) / @state(a = 1, b = 2)',
            'desc' => 'Declares reactive state using scalar assignment syntax. Equivalent to <code>@states</code> under the hood, offering a concise one-line syntax.',
            'note' => 'Equivalent to <code>@states({ name: initial_val })</code>.',
          ),
          'const' => 
          array (
            'kind' => 'Immutable',
            'sig' => '@const(name = expr) / @const(a = 1, b = 2)',
            'desc' => 'Declares immutable view constants. Evaluated once at initial render, accessible across template and script setup without reactive overhead.',
          ),
          'let' => 
          array (
            'kind' => 'Non-reactive',
            'sig' => '@let(name = expr) / @let(a = 1, b = 2)',
            'desc' => 'Local mutable variable that is <strong>non-reactive</strong>. Reassigning it does not trigger re-render; ideal for temporary loop iterators or transient flags.',
          ),
          'await' => 
          array (
            'kind' => 'Async',
            'sig' => '@await(data_promise)',
            'desc' => 'Flags the view as asynchronous. Compiler sets <code>hasAwait = true</code>, orchestrating SSR streaming or client fallback skeleton pending resolution.',
          ),
          'fetch' => 
          array (
            'kind' => 'Data Loading',
            'sig' => '@fetch(url, options = {})',
            'desc' => 'Declares declarative data fetching triggered on view mount. Automatically wires response data into local view state.',
            'note' => 'Configuration enters the view as <code>fetch: {url, method}</code> and sets <code>hasFetchData</code>. Runs on client-side only — SSR already receives data from the controller.',
          ),
          'computed' => 
          array (
            'kind' => 'Derived',
            'sig' => '@computed({ derived_name: getter_fn })',
            'desc' => 'Declares memoized derived state. Automatically recalculates only when tracked reactive dependencies change.',
          ),
        ),
      ),
      'xuat_gia_tri' => 
      array (
        'title' => 'Value Output',
        'lead' => 'Renders data into HTML, either safely escaped or raw.',
        'items' => 
        array (
          'escaped' => 
          array (
            'kind' => 'Escape',
            'sig' => '{{ expr }}',
            'desc' => 'Outputs text safely escaped against XSS. Strings are escaped via HTML entities on server and textContent in client runtime.',
            'note' => 'Expressions are permitted, not just variable names. The compiler analyzes expressions to determine the reactive states this region depends upon.',
          ),
          'raw' => 
          array (
            'kind' => 'Raw HTML',
            'sig' => '{!! raw_html !!}',
            'desc' => 'Outputs raw unescaped HTML. Restrict to trusted or sanitized content such as rich-text editor output.',
          ),
          'comment' => 
          array (
            'kind' => 'Comment',
            'sig' => '{{-- comment --}}',
            'desc' => 'Template comment. Stripped completely from both SSR Blade output and compiled JavaScript bundles.',
          ),
        ),
      ),
      'dieu_khien' => 
      array (
        'title' => 'Flow Control',
        'lead' => 'Branching logic and list iteration across DOM nodes.',
        'items' => 
        array (
          'tag_if' => 
          array (
            'kind' => 'Concise Syntax',
            'sig' => '<tag #if="condition">...</tag>',
            'desc' => 'When enclosing <strong>exactly one element</strong>, write directly on the tag: <code>&lt;p #if="open"&gt;</code>. Compiler desugars to <code>@if</code> with zero runtime overhead.',
            'note' => 'Use block syntax when wrapping <strong>multiple elements</strong>, bare text, or regions not aligned with element boundaries — tag syntax cannot handle those cases.',
          ),
          'block_if' => 
          array (
            'kind' => 'Reactive Scope',
            'sig' => '@if(cond) ... @elseif(cond) ... @else ... @endif',
            'desc' => 'Compiler extracts tracked state variables from conditions, subscribing to reactive updates and toggling DOM branches via comment markers.',
            'note' => 'Placing <code>@if</code> inside <code>@foreach</code> gives each item its own marker region, so updating one item does not disturb others.',
          ),
          'foreach' => 
          array (
            'kind' => 'Reactive Scope',
            'sig' => '@foreach(list as item) ... @endforeach',
            'desc' => 'Iterates with <em>reconciliation</em>: runtime maintains a slot cache keyed by item identifier, reusing existing DOM elements during mutations.',
          ),
          'key' => 
          array (
            'kind' => 'Loop Companion',
            'sig' => '@key(item[\'id\'])',
            'desc' => 'Placed on the first line inside loop body. Informs cache how to identify DOM nodes uniquely to prevent re-creation flicker.',
          ),
          'forelse' => 
          array (
            'kind' => 'Reactive Scope',
            'sig' => '@forelse(list as item) ... @empty ... @endforelse',
            'desc' => 'Convenience loop directive with built-in fallback branch rendered when the collection is empty.',
          ),
          'for_while' => 
          array (
            'kind' => 'Reactive Scope',
            'sig' => '@for(init; cond; step) ... @endfor / @while(cond) ... @endwhile',
            'desc' => 'Traditional counter loop and conditional while loop. Handled reactively across SSR and CSR.',
          ),
          'switch_case' => 
          array (
            'kind' => 'Reactive Scope',
            'sig' => '@switch(val) @case(1) ... @break @default ... @endswitch',
            'desc' => 'Multi-way conditional branching inside a single comment marker zone. Explicit <code>@break</code> prevents case fallthrough.',
          ),
          'continue_break' => 
          array (
            'kind' => 'Control',
            'sig' => '@continue / @continue(cond) / @break / @break(cond)',
            'desc' => 'Skips current iteration or breaks out of enclosing loop with optional conditional evaluation.',
          ),
          'ssr_block' => 
          array (
            'kind' => 'Server Only',
            'sig' => '@ssr ... @endssr',
            'desc' => 'Block emitted exclusively in Blade SSR. Stripped completely from client JavaScript views.',
            'note' => 'Aliases: <code>@serverSide</code> / <code>@endServerSide</code>, <code>@useSSR</code> / <code>@enduseSSR</code>.',
          ),
          'csr_block' => 
          array (
            'kind' => 'Client Only',
            'sig' => '@csr ... @endcsr',
            'desc' => 'Mirror image of <code>@ssr</code>: block exists solely in client view and omitted during initial SSR HTML rendering.',
            'note' => 'Aliases: <code>@clientSide</code> / <code>@endClientSide</code>. The <code>@ssr</code> / <code>@csr</code> pair allows deliberate differences between SSR and CSR — any other difference is flagged as an error by the parity gate.',
          ),
        ),
      ),
      'thuoc_tinh' => 
      array (
        'title' => 'Attributes & Binding',
        'lead' => 'Two-way data binding and dynamic HTML attributes.',
        'items' => 
        array (
          'attr' => 
          array (
            'kind' => 'attrs',
            'sig' => '@attr([\'attr_name\' => expr])',
            'desc' => 'Dynamic HTML attributes. Omits attribute when value evaluates to <code>null</code>, <code>undefined</code>, or <code>false</code>.',
          ),
          'class_dir' => 
          array (
            'kind' => 'classes',
            'sig' => '@class([\'class-name\' => boolean_expr, \'static-class\'])',
            'desc' => 'Merges static classes with conditional toggles. Runtime modifies classList efficiently without overwriting custom classes.',
          ),
          'style_dir' => 
          array (
            'kind' => 'styles',
            'sig' => '@style([\'color\' => expr, \'display\' => boolean ? \'block\' : \'none\'])',
            'desc' => 'Dynamic inline styles applied via <code>style.setProperty</code> reactively.',
          ),
          'bind' => 
          array (
            'kind' => 'Two-Way',
            'sig' => '@bind(stateName) / @val(stateName)',
            'desc' => 'Two-way data binding. Automatically binds input/change listeners and value properties based on input element type.',
          ),
          'boolean_attr' => 
          array (
            'kind' => 'props',
            'sig' => '@disabled(cond) / @checked(cond) / @selected(cond) / @readonly(cond)',
            'desc' => 'Sets boolean DOM properties directly on elements rather than string attributes.',
          ),
          'show_hide' => 
          array (
            'kind' => 'props',
            'sig' => '@show(cond) / @hide(cond)',
            'desc' => 'Toggles element display (via CSS <code>display: none</code>) while preserving DOM nodes and internal component state.',
          ),
          'transition' => 
          array (
            'kind' => 'Animation',
            'sig' => '@transition(\'fade\')',
            'desc' => 'Applies enter/leave CSS transition classes during DOM insertion and removal phases.',
          ),
        ),
      ),
      'su_kien' => 
      array (
        'title' => 'Events',
        'lead' => 'Listening to user interactions in the browser.',
        'items' => 
        array (
          'click' => 
          array (
            'kind' => 'Listeners',
            'sig' => '@click(handler) / @submit(handler) / @input(handler) / ...',
            'desc' => 'Attaches event listeners. Supports both method names (<code>@click(save)</code>) and inline expressions (<code>@click(count++)</code>).',
          ),
          'modifiers' => 
          array (
            'kind' => 'Modifiers',
            'sig' => '@click.prevent / @click.stop / @click.self / @click.once',
            'desc' => 'Event modifiers appended directly to event directives, chainable in any order.',
          ),
        ),
      ),
      'layout' => 
      array (
        'title' => 'Layout & Components',
        'lead' => 'Layout inheritance, layout slot partitioning, and component composition.',
        'items' => 
        array (
          'extends' => 
          array (
            'kind' => 'Layout',
            'sig' => '@extends(layout_path)',
            'desc' => 'Declares parent layout. Renders child content inside layout blocks while preserving outer shell across SPA route changes.',
          ),
          'block' => 
          array (
            'kind' => 'Layout',
            'sig' => '@block(\'name\') ... @endblock / @useBlock(\'name\')',
            'desc' => 'Page registers content, layout reserves outlet. Block boundaries remain intact during SPA hydration and layout reuse.',
          ),
          'section' => 
          array (
            'kind' => 'Layout',
            'sig' => '@section(\'name\') ... @endsection / @yield(\'name\')',
            'desc' => 'Familiar Blade section mechanism for static layout slot population.',
          ),
          'import_dir' => 
          array (
            'kind' => 'Component',
            'sig' => '@import(\'component_path\')',
            'desc' => 'Imports external component into scope and registers it into the ViewManager registry.',
            'note' => 'Attributes without prefixes are static strings; prefix with <code>:</code> to pass expressions (<code>:value="count"</code>). The <code>:</code> syntax emits the exact same call as <code>@include</code> with object props — including stateKeys, so props update reactively when state changes.',
          ),
          'import_view' => 
          array (
            'kind' => 'Script Setup',
            'sig' => 'importView(\'component_path\')',
            'desc' => 'Imports components directly inside <code>&lt;script setup&gt;</code> with full TypeScript type safety.',
            'note' => 'Paths can accept variables: declare <code>@let(cardPath: string = __base__ + \'…\')</code> then <code>@importView(cardPath as Card)</code>.',
          ),
          'import_include' => 
          array (
            'kind' => 'Props Include',
            'sig' => '@importInclude(\'component_path\', [props])',
            'desc' => 'Imports and includes component in a single step with initial props passed.',
            'note' => 'String attributes on component tags are <strong>static</strong>, not interpolated — <code>&lt;Card title="&#123;&#123; x &#125;&#125;"&gt;</code> does not evaluate the value of <code>x</code>.',
          ),
          'include' => 
          array (
            'kind' => 'Component',
            'sig' => '@include(\'component_path\', [props])',
            'desc' => 'Creates a child component instance with isolated ViewController and local reactive state.',
            'note' => 'Props must survive SSR and only accept serializable values — callbacks cannot be passed. The child-to-parent channel uses the <code>App.Event</code> event bus.',
          ),
          'children' => 
          array (
            'kind' => 'Slot',
            'sig' => '@children',
            'desc' => 'Default slot outlet where caller template contents are projected between open and close component tags.',
          ),
          'exec' => 
          array (
            'kind' => 'Utility',
            'sig' => '@exec(php_or_js_expr)',
            'desc' => 'Executes expression silently without producing DOM output; used for intermediate assignments.',
          ),
        ),
      ),
      'asset' => 
      array (
        'title' => 'Page Assets',
        'lead1' => 'Manages per-view stylesheets and external scripts.',
        'lead2' => 'Duplicate-safe: the runtime remembers loaded tags by ID. Ideal for views requiring heavy standalone libraries without bloating the global bundle (such as Chart.js, Monaco editor, maps).',
        'items' => 
        array (
          'asset' => 
          array (
            'kind' => 'Asset Path',
            'sig' => '@asset(\'path\') / @assets(\'path\')',
            'desc' => 'Resolves asset path relative to context static directory, taking active theme into account.',
            'note' => '<code>@assets</code> is the multi-variable version of <code>@asset</code>. Both can be declared inside <code>&lt;script setup&gt;</code>.',
          ),
          'add_css' => 
          array (
            'kind' => 'Asset',
            'sig' => '@addCssLink(\'url\')',
            'desc' => 'Registers an external stylesheet link appended dynamically to document <code>&lt;head&gt;</code>.',
            'note' => 'Registering after <code>&lt;head&gt;</code> has already rendered places tags at the end of <code>&lt;body&gt;</code> — still valid and applied, just a tick later. This is standard for layouts, as layouts render after child views.',
          ),
          'add_script' => 
          array (
            'kind' => 'Asset',
            'sig' => '@addScriptSrc(\'url\')',
            'desc' => 'Registers an external script appended dynamically before closing <code>&lt;body&gt;</code>.',
          ),
          'lifecycle' => 
          array (
            'kind' => 'Lifecycle',
            'sig' => 'SSR · Hydrate · SPA',
            'desc' => 'Server-rendered assets are adopted by the runtime during hydration, avoiding duplicate network fetches.',
            'note' => '<code>&lt;script&gt;</code> tags are <strong>retained</strong>. Removing script tags does not undo their side effects, and re-inserting them executes them a second time — re-loading a library wipes out registrations made between runs.',
          ),
        ),
      ),
      'tien_ich' => 
      array (
        'title' => 'Permissions, Forms & Utilities',
        'lead' => 'Authorization checks, CSRF protection, and HTTP spoofing.',
        'items' => 
        array (
          'csrf_method' => 
          array (
            'kind' => 'Form',
            'sig' => '@csrf / @method(\'PUT\')',
            'desc' => 'Inserts hidden CSRF token input field and HTTP verb spoofing parameter.',
          ),
          'auth_guest' => 
          array (
            'kind' => 'Auth',
            'sig' => '@auth ... @endauth / @guest ... @endguest',
            'desc' => 'Conditional display based on user authentication state.',
          ),
          'can_cannot' => 
          array (
            'kind' => 'Permissions',
            'sig' => '@can(\'ability\') ... @endcan / @cannot(\'ability\') ... @endcannot',
            'desc' => 'Evaluates Laravel policies and authorization gates.',
          ),
          'error' => 
          array (
            'kind' => 'Form',
            'sig' => '@error(\'field\') ... @enderror',
            'desc' => 'Displays form validation error messages for specified field with <code>$message</code> scoped.',
          ),
          'has_section' => 
          array (
            'kind' => 'Layout',
            'sig' => '@hasSection(\'name\') ... @endif',
            'desc' => 'Checks whether a layout section has been defined by the child view.',
          ),
          'verbatim' => 
          array (
            'kind' => 'Utility',
            'sig' => '@verbatim ... @endverbatim',
            'desc' => 'Outputs contents literally without directive or mustache compilation.',
          ),
        ),
      ),
      'magic' => 
      array (
        'title' => 'Magic Variables',
        'lead' => 'Available automatically in every view, provided by the render context. Use them instead of hardcoding paths to keep views portable across contexts.',
        'items' => 
        array (
          'magic_list' => 
          array (
            'kind' => 'Global in View',
            'sig' => '__DIR__ · __FILE__ · __layout__ · __component__ · __module__ · __context__',
            'desc' => 'Special constants injected into every view: <code>__layout__</code> (current context layout base), <code>__template__</code> (shared components), <code>__VIEW_PATH__</code> (dotted view key), <code>__VIEW_ID__</code> (instance identifier), <code>__context__</code> (active context name), <code>__system__</code> (system payload).',
            'table' => 
            array (
              'layout' => 'root path to layout directory of active context',
              'template' => 'root path to shared components',
              'view_path' => 'dotted path of current view, e.g. <code>web.modules.docs.index</code>',
              'view_id' => 'instance identifier, prefix for classes and markers during hydration',
              'context' => 'active context serving request: web, admin, api, or mobile',
              'types' => 'root path partitioned by view category',
              'system' => 'system metadata block injected by the render context',
            ),
          ),
        ),
      ),
    ),
    'items' => 
    array (
      'tag_if_name' => '#if <em>· inline attribute syntax</em>',
      'click_name' => '@click <em>and variants</em>',
      'lifecycle_name' => 'Lifecycle',
      'magic_list_name' => 'Catalog',
      'states_init_p' => 'Initial values declared here initialize state for <em>both</em> SSR server rendering and client hydration.',
      'let_warn_note' => 'If you need a value to update reactively with state, do not use <code>@let</code> — author expressions directly in the template or use <code>@computed</code>; the compiler resolves dependency tracking automatically.',
      'computed_warn_note' => '<strong>Currently client-only.</strong> This directive is not emitted in Blade SSR output, resulting in undefined variables during initial server renders. In SSR-critical views, write expressions inline in templates.',
      'tag_if_sibling' => 'Branch chains must sit on <strong>contiguous sibling tags</strong>, separated only by whitespace or comments:',
      'tag_if_switch' => '<code>#switch</code> is the sole exception — it wraps its <strong>inner content</strong>, not the host container. The parent element renders normally; children must consist entirely of <code>#case</code>/<code>#default</code>. <code>@break</code> statements are inserted automatically:',
      'tag_if_loop' => 'Loops take an optional <code>#key</code> attribute; attribute order is flexible:',
      'tag_table' => 
      array (
        'col_tag' => 'Tag Syntax',
        'col_equiv' => 'Block Equivalent',
        'col_wraps' => 'Enclosed Scope',
        'entire_tag' => 'entire element',
        'inner_tag' => '<strong>inner</strong> contents',
        'child_tag' => 'child element',
        'loop_companion' => 'loop companion',
      ),
      'tag_if_closed_set' => 'Keywords after <code>#</code> represent a <strong>strictly closed set</strong> — typos like <code>#fi="x"</code> trigger immediate compile errors rather than escaping as HTML attributes. <code>#</code> used elsewhere (e.g. <code>style="color: #fff"</code> or <code>href="#top"</code>) remains untouched.',
      'tag_if_single_rule' => 'A single tag may only carry <strong>one</strong> control directive (<code>#key</code> is an exception as a loop companion). Combining <code>#if</code> and <code>#foreach</code> on the same tag causes a compile error. To filter and loop, place <code>#if</code> on child elements or pre-filter arrays.',
      'tag_deep_link' => '📖 <strong>In-Depth Guide:</strong> Tag directives have a dedicated documentation page with full AST rules, the 10 closed-set directives, switch/foreach mechanisms, and pitfalls to avoid. See <a href=":url" style="font-weight: 600; text-decoration: underline;">Tag Directives (#) Reference →</a>',
      'foreach_slot_warn' => 'Slots are reused only when keys match <strong>and</strong> item object references are preserved — because compiler output packages item references directly into closures. Refetching new objects from servers reconstructs rows. To preserve child state across syncs, iterate over stable ID arrays and pass props.',
      'bind_nested_warn' => '<strong>Unsupported on nested state:</strong> <code>@bind(form.name)</code> reads the initial value but cannot write back or receive mutations, as setters and subscriptions exist solely on root keys. Decompose into flat state like <code>userName</code>.',
      'show_hide_warn' => '<strong>Conflicts with Blade\'s built-in directive.</strong> Laravel interprets <code>@show</code> as "end section and yield immediately", clobbering Saola\'s directive and breaking the page section stack. Use <code>@class</code> with a hidden class temporarily.',
      'click_event_p' => 'The <code>event</code> variable is implicitly available in expressions and passes the raw DOM Event object to handlers.',
      'modifier_warn' => 'Modifiers are currently emitted only in JavaScript; Blade SSR outputs extraneous attributes. For pure SSR, write <code>@submit(save(event))</code> and call <code>event.preventDefault()</code> inside your method.',
      'import_alias_p' => 'Aliases assigned via <code>as</code> can be referenced in <code>@extends</code> and <code>@include</code>. Aliases serve as <em>compile-time anchors</em> rather than variables — replaced with actual path expressions prior to code generation.',
      'include_props_p' => 'The compiler inspects props objects to infer parent state dependencies. When tracked state changes, runtime <em>pushes updated props into the live child instance</em> without re-rendering child view or blowing away in-progress form inputs.',
      'asset_head_p1' => 'In <code>.sao</code> views, you <strong>do not invoke these two directives manually</strong> — declare standard <code>&lt;link rel="stylesheet"&gt;</code> or <code>&lt;script src&gt;</code> tags at the end of the file. The compiler transforms them into Blade directives for SSR and <code>styles</code>/<code>scripts</code> arrays for JavaScript runtime.',
      'asset_head_p2' => 'Crucially: these directives <em>register</em> rather than emitting tags in-place. In-place emission breaks <code>@extends</code> layouts because content outside blocks prints BEFORE <code>&lt;!DOCTYPE html&gt;</code>, plunging browsers into quirks mode.',
      'asset_prefix_p' => 'Paths resolve with identical prefix logic on both sides — Blade calls <code>asset()</code>, JavaScript calls <code>App.Helper.asset()</code> — guaranteeing zero disparity between SSR and CSR.',
      'asset_teardown_p' => 'Navigating away tears down view-specific CSS from <code>&lt;head&gt;</code>: pages sharing selector names never conflict. CSS referenced by multiple views is only removed when the last consumer view unmounts.',
      'key_primitive_p' => 'Keys also disambiguate duplicate scalar values in primitive arrays, e.g. <code>[\'a\', \'b\', \'a\']</code>.',
      'class_gt_lt_warn' => 'Avoid <code>&gt;</code> or <code>&lt;</code> operators inside expressions: Blade tag analyzers close elements prematurely on them. Write <code>count !== 0</code> instead of <code>count &gt; 0</code>.',
      'style_obj_warn' => '<strong>Modern object syntax for styles is currently unstable in JS emission</strong> — it decompiles into discrete static props breaking post-hydration reactivity. Use <code>@class</code> with helper utility classes as an interim solution.',
    ),
  ),
  'permission' => 
  array (
    'meta' => 
    array (
      'title' => 'Permissions (saola/permission) | Saola Docs',
      'description' => 'Optional RBAC package for Saola: Permission enum, route matrix, DB sync, multi-worker cache, #permission directive, and canRoute().',
      'keywords' => 'saola, permission, rbac, authorization, laravel, canRoute, #permission',
    ),
    'hero' => 
    array (
      'kicker' => 'SECURITY & RBAC',
      'title' => 'Permissions (saola/permission)',
      'desc' => 'Optional backend RBAC for Saola: pairs the <code>Permission</code> enum in <code>saola/core</code> with Role management, route permission matrices, caching, and <code>#permission</code> / <code>canRoute()</code>.',
    ),
    's1_kicker' => '01 / ENUM',
    's1_sub' => 'Shared operation set',
    's1_title' => 'Eight standard operations in Permission enum',
    's1_desc' => 'Instead of error-prone string keys, the entire stack uses <code>Saola\\Core\\Routing\\Permission</code>. Arbitrary string declarations like <code>permission(\'users.read\')</code> are rejected.',
    's1_note' => '<code>Permission::EXTRA</code> covers special actions within the same module (e.g. export, resend invitations) without granting CRUD or crossing module boundaries.',
    's2_kicker' => '02 / ROUTING & MATRIX',
    's2_sub' => 'Declare on the module tree',
    's2_title' => 'Permission matrix by context and module',
    's2_desc' => 'Attach <code>->permission(...)</code> on contexts, modules, or actions alongside the <code>saola.permission.route</code> middleware. Extra cells can be registered via <code>System::addPermission()</code>.',
    'rule_scope' => 'Each permission cell is uniquely identified by <strong>context + module_path + operation</strong>; parent permissions do not leak to submodules.',
    'rule_access' => '<code>ACCESS</code> on a parent context/module gates child routes, without automatically granting READ/CREATE/UPDATE.',
    'rule_registry' => '<code>PermissionRegistry::catalog()</code> and <code>matrix()</code> expose structured permission cells for Admin UIs.',
    's3_kicker' => '03 / SETUP & API',
    's3_sub' => 'Migrations, Sync & HasRoles',
    's3_title' => 'Sync matrix to DB and assign roles',
    's3_desc' => 'Publish config (match <code>subject_key_type</code> to your User key), run migrations, sync cells with <code>saola:permission:sync</code>, and add <code>HasRoles</code> to your <code>User</code> model.',
    's4_kicker' => '04 / UI & GATE',
    's4_sub' => 'Unified SSR + CSR',
    's4_title' => 'Hide UI elements with #permission, canRoute(), and Middleware',
    's4_desc' => 'Use <code>#permission="\'route.name\'"</code> or <code>canRoute(\'route.name\')</code> across both Blade SSR and JS CSR (whitelisted via <code>App.shared(\'permission\')</code>). For non-System routes, use <code>RequirePermission::using()</code> or <code>Gate::authorize(\'saola.permission\', ...)</code>.',
    'next_label' => 'Next up',
    'next_title' => 'User Module & Permissions →',
  ),
  'common' => 
  array (
    'empty_toc' => 'No table of contents',
  ),
);
