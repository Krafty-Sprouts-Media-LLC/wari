<?php

// balafama wearing Wari, to look at while building: node tests/browser/preview.mjs starts it. Read-only and GET only.
// The active theme, the menus and the made-up regions are set in this process's memory, never saved, and the page
// cache is off. ?bare leaves the made-up regions out and shows the front page's
// real newest stories; ?unpinned shows a front page with no pinned stories;
// ?sample fills a list's page with samples;
// ?settings turns the theme's settings the other way; ?off=picks,row_1 switches parts of the front page off.
// The way in is Livery's. It uses Teme's own classes, so a Teme update may break it. It never ships.
$root = getenv('TEME_ROOT') ?: throw new RuntimeException('Start it with tests/browser/preview.mjs.');
$theme = dirname(__DIR__, 2);
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if ($_SERVER['REQUEST_METHOD'] !== 'GET' || str_contains($path, '..')) {
    http_response_code(405);

    return;
}
$file = match (true) {
    str_starts_with($path, '/themes/wari/') => $theme.'/public/'.substr($path, 13),
    str_starts_with($path, '/storage/') => $root.'/storage/app/public/'.substr($path, 9),
    default => $root.'/public'.$path,
};
if ($path !== '/' && is_file($file) && ! str_ends_with($file, '.php')) {
    $types = ['css' => 'text/css', 'js' => 'text/javascript', 'woff2' => 'font/woff2', 'webp' => 'image/webp', 'avif' => 'image/avif', 'svg' => 'image/svg+xml', 'png' => 'image/png', 'jpg' => 'image/jpeg'];
    header('Content-Type: '.($types[pathinfo($file, PATHINFO_EXTENSION)] ?? 'application/octet-stream'));
    readfile($file);

    return;
}
foreach (['TEME_THEME_PATHS' => $theme, 'PAGE_CACHE_ENABLED' => 'false', 'APP_URL' => 'http://'.$_SERVER['HTTP_HOST']] as $key => $value) {
    putenv("$key=$value");
    $_ENV[$key] = $_SERVER[$key] = $value;
}
chdir($root.'/public');
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $root.'/public/index.php';
define('LARAVEL_START', microtime(true));
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->booted(function ($app) use ($path): void {
    $app->resolving(App\Domain\Themes\ActiveTheme::class, function ($active) use ($app): void {
        $wari = $app->make(App\Domain\Themes\ThemeRegistry::class)->find('wari');
        (fn () => [$this->read, $this->theme] = [true, $wari])->call($active);
        (fn () => $this->point())->call($active);
    });
    // The newest stories with a picture, never the same one twice: balafama's newest posts are mostly tests.
    $used = [];
    $stories = function (int $count, ?string $slug = null) use ($app, &$used): array {
        $found = Illuminate\Support\Facades\DB::table('contents')->where('type', 'post')->where('status', 'published')->whereNull('deleted_at')
            ->whereNotNull('fields->'.App\Domain\Fields\BuiltInFields::FEATURED_IMAGE.'->id')->whereNotIn('id', $used)
            ->when($slug !== null, fn ($query) => $query->whereExists(fn ($filed) => $filed->selectRaw('1')->from('content_terms')->join('terms', 'terms.id', '=', 'content_terms.term_id')
                ->whereColumn('content_terms.content_id', 'contents.id')->where('content_terms.scope', 'published')->where('terms.taxonomy', 'category')->where('terms.slug', $slug)))
            ->orderByDesc('published_at')->limit($count)->pluck('id')->all();
        $used = [...$used, ...$found];

        return $app->make(App\Domain\Site\ListingViews::class)->items($found);
    };
    Illuminate\Support\Facades\View::composer('theme::templates.latest', function ($view) use ($stories): void {
        $page = $view->getData()['page'];
        if (! isset($_GET['bare']) && $page->lead !== null) {
            [$lead, $picks] = [$stories(1, 'health')[0], isset($_GET['unpinned']) ? [] : $stories(3, 'health')];
            $feed = new App\Domain\Site\ViewModels\ListingView($page->feed->subject, $stories(12, 'health'), $page->feed->pagination, total: $page->feed->total);
            $view->with('page', new App\Domain\Site\ViewModels\LatestView($lead, $picks, $feed));
        }
    });
    // Pages balafama can't show on its own, at /_teme/comments/pending?show=locked, wrong, error, refused or older.
    $app['router']->getRoutes()->refreshNameLookups();
    $pending = $app['router']->getRoutes()->getByName('teme.comments.pending');
    $show = function (Illuminate\Http\Request $request) {
        $locked = new App\Domain\Site\ViewModels\ProtectedView('A story behind a password', 'post', '/');
        $draw = function (string $kind, object $view) use ($request): object {
            App\Http\Site\PublicPage::start($request);

            return App\Http\Site\PublicPage::render(new App\Domain\Themes\ViewIntent($kind), $view);
        };
        $refused = function () use ($draw): object {
            $id = Illuminate\Support\Facades\DB::table('comments')->where('status', 'approved')->whereNull('parent_id')->where('kind', 'comment')->orderByDesc('created_at')->value('id');
            $change = fn (object $of, array $new): object => (fn () => new self(...$new + get_object_vars($this)))->call($of);
            $view = app(App\Domain\Site\RespondViews::class)->reply($id);
            $errors = [['field' => 'text', 'message' => 'Write a comment', 'target' => 'c-text'], ['field' => 'email', 'message' => 'Enter an email address, like name@example.com', 'target' => 'c-email']];

            return $draw('respond', $change($view, ['context' => $change($view->context, ['pending' => true, 'byAuthor' => true]), 'form' => $change($view->form, ['errors' => $errors, 'values' => ['name' => 'Sample reader', 'email' => 'name']])]));
        };

        return match ($request->query('show')) {
            'locked' => $draw('protected', $locked),
            'wrong' => $draw('protected', $locked->withError('That password isn’t right. Try again.')),
            'team' => (function () use ($request): object {
                App\Http\Site\PublicPage::start($request);
                $about = App\Domain\Contents\Models\Content::query()->where('type', 'page')->where('status', 'published')->firstOrFail();
                $view = app(App\Domain\Site\ArticleViews::class)->published($about);
                $words = (fn () => new self(...array_intersect_key(['title' => 'Team', 'standfirst' => null, 'bodyHtml' => isset($_GET['empty']) ? '<p></p>' : '<p>A sample line, to see where a page’s own words go.</p>'] + get_object_vars($this), array_flip(array_column((new ReflectionMethod($this, '__construct'))->getParameters(), 'name')))))->call($view);

                return App\Http\Site\PublicPage::render(new App\Domain\Themes\ViewIntent('single', type: 'page', template: 'team'), $words);
            })(),
            'error' => App\Http\Site\PublicPage::error(new Symfony\Component\HttpKernel\Exception\HttpException(503)),
            'refused' => $refused(),
            'older' => (function () use ($draw): object {
                $id = Illuminate\Support\Facades\DB::table('comment_stats')->orderByDesc('approved_count')->value('content_id');
                $address = '/a-story/';
                $view = app(App\Domain\Site\CommentViews::class)->page(App\Domain\Contents\Models\Content::findOrFail($id), 1, $address);
                $change = fn (object $of, array $new): object => (fn () => new self(...$new + get_object_vars($this)))->call($of);
                $pages = new App\Domain\Site\ViewModels\Pagination(2, 3, $address.'#comments', $address.'comments/page/3/');

                return $draw('comments', $change($view, ['comments' => $change($view->comments, ['current' => 2, 'total' => 3, 'items' => array_slice($view->comments->items, 0, 4), 'pagination' => $pages])]));
            })(),
            default => response()->json(['comments' => []]),
        };
    };
    $pending->setAction(['uses' => $show] + array_diff_key($pending->getAction(), ['controller' => true]));
    // ?sample gives an article's writers a bio: none of balafama's has one.
    Illuminate\Support\Facades\View::composer('theme::partials.author-box', function ($view): void {
        $change = fn (object $of, array $new): object => (fn () => new self(...$new + get_object_vars($this)))->call($of);
        if (isset($_GET['sample'])) {
            $view->with('authors', array_map(fn (object $one): object => $change($one, ['bio' => 'A sample bio, to see how a writer’s own words sit under their name at the end of an article.']), $view->getData()['authors']));
        }
    });
    // The Team page at ?show=team: &sample gives everyone a bio and the first two a role, &sample=plain gives no roles.
    Illuminate\Support\Facades\View::composer('theme::partials.people', function ($view): void {
        $change = fn (object $of, array $new): object => (fn () => new self(...$new + get_object_vars($this)))->call($of);
        if (isset($_GET['sample'])) {
            $bios = ['A short sample bio.', 'A sample bio in two sentences, to see where it stops. The second one is long enough that it does not fit in a small space beside the others, so it is left out there and shown where there is room.', 'A sample bio that is one long sentence with no full stop until well past the space it has, so it has to stop at a word and not in the middle of one, whatever the width of the page', 'Hello. I write about homes and gardens, and you can read more at https://example.com/a-very-long-address/that-does-not-break/'];
            $view->with('writers', array_map(fn (object $one, int $n): object => $change($one, ['person' => $change($one->person, ['bio' => $bios[$n % 4]]), 'role' => $n < 2 && $_GET['sample'] !== 'plain' ? 'A sample role' : null]), $view->getData()['writers'], array_keys($view->getData()['writers'])));
        }
    });
    // ?updated=8 shows an article as last changed that many days after it was published.
    Illuminate\Support\Facades\View::composer('theme::templates.single', function ($view): void {
        $page = $view->getData()['page'];
        if (isset($_GET['updated'])) {
            $on = $page->published->modify('+'.(int) $_GET['updated'].' days');
            $takes = array_flip(array_column((new ReflectionMethod($page, '__construct'))->getParameters(), 'name'));
            $view->with('page', (fn () => new self(...array_intersect_key(['updated' => $on, 'updatedText' => $on->format('F j, Y')] + get_object_vars($this), $takes)))->call($page));
        }
    });
    // ?sample fills a section, a writer or a search with stories that have pictures, and a section with topics;
    // ?sample=in puts the section under another, ?sample=tag shows it as a tag, ?sample=few as a tag with two stories,
    // and &count=7 gives any of them that many. Balafama's own lists have few pictures and its categories no topics.
    Illuminate\Support\Facades\View::composer(['theme::templates.archive', 'theme::templates.date', 'theme::templates.author', 'theme::templates.search'], function ($view) use ($stories): void {
        $page = $view->getData()['page'];
        if (! isset($_GET['sample']) || $page->subject === null) {
            return;
        }
        $change = fn (object $of, array $new): object => (fn () => new self(...$new + get_object_vars($this)))->call($of);
        $items = $stories(max(1, min(12, (int) ($_GET['count'] ?? ($_GET['sample'] === 'few' ? 2 : 12)))), 'health');
        $new = ['items' => $items, 'total' => count($items)] + (count($items) < 12 ? ['pagination' => new App\Domain\Site\ViewModels\Pagination(1, 1, null, null)] : []);
        if ($page->subject->kind === 'term' && in_array($_GET['sample'], ['tag', 'few'], true)) {
            $new['subject'] = $change($page->subject, ['title' => 'A sample tag', 'taxonomy' => 'tag', 'description' => null, 'parent' => null, 'children' => []]);
        } elseif ($page->subject->kind === 'term') {
            $term = fn (string $name): object => new App\Domain\Site\ViewModels\TermLink($name, '/category/health/', 'category', fn (): int => 24);
            $in = $_GET['sample'] === 'in';
            $new['subject'] = $change($page->subject, ['description' => 'A sample description, to see where a section says what it is about.', 'parent' => $in ? $term('House & Home') : null, 'children' => $in ? [] : array_map($term, ['Cleaning+Organizing', 'Design+Decorating', 'Real Estate', 'Rooms'])]);
        } elseif ($page->subject->kind === 'author') {
            $new['subject'] = $change($page->subject, ['role' => 'A sample role', 'description' => 'A sample introduction, to see how a writer’s own words sit beside their picture when they run to two lines.']);
        } elseif ($page->search !== null) {
            if (isset($items[2])) {
                $items[2] = $change($items[2], ['image' => null]);
            }
            $new['search'] = $change($page->search, ['results' => array_map(fn (object $item): object => new App\Domain\Site\ViewModels\SearchResult($item, 'A sample line from the story with a <mark>matching</mark> word in it.'), $items)]);
        }
        $view->with('page', $change($page, $new));
    });
    Illuminate\Support\Facades\View::creator('theme::*', function () use ($app, $path, $stories): void {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;
        $link = fn (string $l, string $u, array $c = [], ?string $n = null): array => ['label' => $l, 'url' => $u, 'current' => false, 'opensNewTab' => $n !== null, 'heading' => false, 'network' => $n === 'none' ? null : $n, 'children' => $c];
        $slots = [
            'primary' => ['label' => 'p', 'tree' => [$link('Beauty+Style', '/category/beauty/'), $link('Celebrations', '/category/celebrations/'), $link('Food+Drink', '/category/food/'), $link('Health', '/category/health/', [$link('Conditions', '/category/conditions/'), $link('News', '/category/news/')]), $link('House & Home', '/category/home/'), $link('Life', '/category/lifestyle/'), $link('Machine+Tools', '/category/tools/')]],
            'network' => ['label' => 'n', 'tree' => [$link('Animal of Things', 'https://example.com/1', [], 'none'), $link('Inquiral', 'https://example.com/2', [], 'none'), $link('Plantnimals', 'https://example.com/3', [], 'none')]],
            'footer' => ['label' => 'f', 'tree' => [$link('About us', '/about/'), $link('Contact', '/contact/'), $link('Privacy policy', '/privacy/')]],
            'social' => ['label' => 's', 'tree' => [$link('Facebook', 'https://facebook.com/example', [], 'facebook'), $link('X', 'https://x.com/example', [], 'x'), $link('Pinterest', 'https://www.pinterest.com/example/', [], 'none')]],
        ];
        if (isset($_GET['settings'])) {
            // ?settings turns every setting the other way, in memory.
            $design = $app->make(App\Domain\Design\SiteDesign::class);
            $now = $design->themeSettings();
            (fn () => $this->themeSettings = ['copyright' => 'A sample company, LLC', 'publisher' => '', 'show_list_reading_time' => true, 'show_reading_time' => true, 'show_updated_date' => false, 'show_share' => false, 'show_author_box' => false, 'show_related' => false] + $now)->call($design);
        }
        if (isset($_GET['off'])) {
            // ?off=row_1,wide switches those parts of the front page off, in memory.
            $design = $app->make(App\Domain\Design\SiteDesign::class);
            $now = $design->themeSettings();
            (fn () => $this->themeSettings = array_fill_keys(array_map(fn (string $part): string => 'show_front_'.$part, explode(',', $_GET['off'])), false) + $now)->call($design);
        }
        (fn () => $this->slots ??= $slots)->call($app->make(App\Domain\Menus\SlotMenus::class));
        if (isset($_GET['bare'])) {
            return;
        }
        $titles = ['Health Benefits of Unripe Plantain', 'What Is Sulphur Intolerance?', 'How to Get Coffee Stains Out of Carpet', '12 Types of Grass for the Perfect Lawn', 'What to Serve with Lobster'];
        $list = '<section class="list"><h2>Most read</h2><ol>'.implode('', array_map(fn (string $t): string => '<li><a href="/">'.$t.'</a></li>', $titles)).'</ol></section>';
        $region = fn (string $html, ?int $min = null): array => ['html' => $html, 'before' => '', 'after' => '', 'start' => '', 'end' => '', 'undeclared' => false, 'minWidth' => $min];
        $made = ['beside' => $region($list), 'ad-top' => $region('<span>728 x 90</span>'), 'ad-beside-top' => $region('<span>300 x 250</span>'), 'ad-beside' => $region('<span>300 x 600</span>'), 'ad-after' => $region('<div class="adplacr"><p class="adplacr__label">Advertisement</p>300 x 250</div>'), 'ad-list' => $region('<span>728 x 90</span>')];
        // ?only=ad-beside keeps one made-up region.
        if (isset($_GET['only'])) {
            $made = array_intersect_key($made, [$_GET['only'] => true]);
        }
        if ($path === '/') {
            // The front page's blocks, as an owner would set them up.
            $block = fn (string $place, ?string $heading, ?string $slug, int $count, bool $images = true): string => view('theme::cards.featured-posts', ['heading' => $heading, 'items' => $stories($count, $slug), 'images' => $images, 'region' => $place])->render();
// ?count=N gives every part that many stories; ?empty leaves every part empty; ?own fills the owner's own blocks too.
            $many = (int) ($_GET['count'] ?? 0);
            $parts = ['front-row-1' => ['Beauty+Style', 'beauty-style', 3], 'front-wide' => [null, 'home-garden', 1], 'front-large' => ['Nutrition', 'nutrition', 4], 'front-read' => ['Most read', 'nature', 5], 'front-row-2' => ['Fitness', 'fitness', 3], 'front-row-3' => ['Parenting', 'parenting', 3]];
            foreach (isset($_GET['empty']) ? [] : $parts as $place => [$heading, $slug, $count]) {
                $made[$place] = $region($block($place, $heading, $slug, $many ?: $count));
            }
            if (isset($_GET['own'])) {
                $made['front-sections'] = $region($block('front-sections', 'Fitness', 'fitness', 5).$block('front-sections', 'Most read', 'nature', 5, false));
            }
            $made['ad-front'] = $region('<span>728 x 90</span>');
        }
        (fn () => $this->drawn = $made + $this->drawn)->call($app->make(App\Domain\Regions\Regions::class));
    });
});
$app->handleRequest(Illuminate\Http\Request::capture());
