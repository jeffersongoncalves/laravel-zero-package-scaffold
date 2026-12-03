<?php

use JeffersonGoncalves\LaravelZero\PackageScaffold\Scaffold;

it('studly-cases kebab, snake and spaced slugs', function () {
    expect(Scaffold::studly('cep-field'))->toBe('CepField')
        ->and(Scaffold::studly('cep_field'))->toBe('CepField')
        ->and(Scaffold::studly('cep field'))->toBe('CepField')
        ->and(Scaffold::studly('cep'))->toBe('Cep')
        ->and(Scaffold::studly(''))->toBe('');
});

it('stamps the author and year into the license', function () {
    $license = Scaffold::license('Jefferson Gonçalves', '2026');

    expect($license)->toContain('MIT License')
        ->and($license)->toContain('Copyright (c) 2026 Jefferson Gonçalves');
});

it('names the phpunit test suite', function () {
    expect(Scaffold::phpunitXml('Cep Test Suite'))->toContain('Cep Test Suite');
});

it('lists every branch in the workflow triggers', function () {
    $pint = Scaffold::workflowPint(['1.x', '2.x', 'main']);

    expect($pint)->toContain('1.x')
        ->and($pint)->toContain('2.x')
        ->and($pint)->toContain('main');
});

it('builds a readme with the title, package and install line', function () {
    $readme = Scaffold::readme('Cep', 'jeffersongoncalves', 'laravel-cep', 'CEP lookup', 'jeffersongoncalves/laravel-cep');

    expect($readme)->toContain('# Cep')
        ->and($readme)->toContain('CEP lookup')
        ->and($readme)->toContain('composer require jeffersongoncalves/laravel-cep');
});

it('ignores composer.lock by default but tracks it when requested', function () {
    expect(Scaffold::gitignore())->toContain('composer.lock')
        ->and(Scaffold::gitignore(trackComposerLock: false))->toContain('composer.lock')
        ->and(Scaffold::gitignore(trackComposerLock: true))->not->toContain('composer.lock')
        ->and(Scaffold::gitignore(trackComposerLock: true))->toContain('.phpunit.result.cache');
});

it('auto-merges only single-commit github-actions minor/patch PRs from dependabot, pinned to the checked commit', function () {
    $workflow = Scaffold::workflowDependabotAutoMerge();

    expect($workflow)->toContain("github.event.pull_request.user.login == 'dependabot[bot]' && github.event.pull_request.commits == 1")
        ->and($workflow)->toContain("package-ecosystem == 'github_actions'")
        ->and($workflow)->toContain('--match-head-commit "$HEAD_SHA"')
        ->and($workflow)->toContain('gh pr merge --squash --delete-branch')
        ->and($workflow)->not->toContain('semver-major')
        ->and($workflow)->not->toContain('github.actor');
});

it('emits the remaining templates as non-empty files', function () {
    expect(Scaffold::editorconfig())->toContain('root = true')
        ->and(Scaffold::gitattributes())->not->toBeEmpty()
        ->and(Scaffold::gitignore())->toContain('vendor')
        ->and(Scaffold::changelog())->toContain('Changelog')
        ->and(Scaffold::phpstanNeon())->toContain('level')
        ->and(Scaffold::workflowPhpstan(['main']))->toContain('main')
        ->and(Scaffold::workflowChangelog())->not->toBeEmpty();
});

it('updates the changelog on the release target branch, not a fixed main', function () {
    $workflow = Scaffold::workflowChangelog();

    expect($workflow)->toContain('ref: ${{ github.event.release.target_commitish }}')
        ->and($workflow)->toContain('branch: ${{ github.event.release.target_commitish }}')
        ->and($workflow)->not->toContain('ref: main');
});
