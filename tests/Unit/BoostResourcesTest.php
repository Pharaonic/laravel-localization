<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

const LOCALIZATION_BOOST_ROOT = __DIR__.'/../../resources/boost';

test('the guideline exists and names the skill', function () {
    $guideline = (string) file_get_contents(LOCALIZATION_BOOST_ROOT.'/guidelines/core.blade.php');

    expect($guideline)
        ->toContain('pharaonic/laravel-localization')
        ->toContain('localization-development')
        ->and(substr_count($guideline, '@verbatim'))->toBe(substr_count($guideline, '@endverbatim'));
});

test('the guideline renders through blade with its code intact', function () {
    // Boost renders guidelines through Blade, with the package's provider loaded.
    $rendered = Blade::render((string) file_get_contents(LOCALIZATION_BOOST_ROOT.'/guidelines/core.blade.php'));

    expect($rendered)
        ->not->toContain('@verbatim')
        ->not->toContain('@endverbatim')
        ->toContain("Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');")
        ->toContain("locale()->route('products.show', ['product' => 5], 'ar');")
        ->toContain("Route::middleware(['web', 'localization:web'])->get('/dashboard', DashboardController::class);")
        ->toContain('<html lang="{{ locale()->normalize(locale()->current()) }}" dir="{{ locale()->direction() }}">')
        ->toContain('@foreach (locale()->supported() as $code)')
        ->toContain('@if ($url = locale()->switchUrl($code))')
        ->toContain('{{ locale()->nativeName($code) }}</a>')
        ->toContain('@endforeach')
        ->toContain('php artisan localization:doctor')
        ->and(substr_count($rendered, '<code-snippet name='))->toBe(4);
});

test('every skill has frontmatter matching its folder', function () {
    $skills = glob(LOCALIZATION_BOOST_ROOT.'/skills/*/SKILL.md') ?: [];

    expect(array_map(fn (string $path): string => basename(dirname($path)), $skills))->toBe(['localization-development']);

    foreach ($skills as $path) {
        $contents = str_replace("\r\n", "\n", (string) file_get_contents($path));

        expect(preg_match('/\A---\n(.*?)\n---\n/s', $contents, $match))->toBe(1);

        $fields = [];

        foreach (explode("\n", $match[1]) as $line) {
            if (preg_match('/^([a-z]+):\s*(.+)$/', $line, $field) === 1) {
                $fields[$field[1]] = $field[2];
            }
        }

        expect($fields['name'] ?? null)->toBe(basename(dirname($path)))
            ->and(trim($fields['description'] ?? ''))->not->toBe('');
    }
});

test('the boost resources ship in the package archive', function () {
    expect((string) file_get_contents(__DIR__.'/../../.gitattributes'))->not->toContain('/resources');
});
