<?php

namespace JeffersonGoncalves\LaravelZero\PackageScaffold;

/**
 * File templates shared by package generator CLIs (laravel-package-cli,
 * filament-plugin-cli). Every method here was byte-identical in both binaries
 * before extraction; anything that differs between them (Filament version
 * matrices, per-branch CI, composer.json shapes) stays in the CLI that owns it.
 */
class Scaffold
{
    public static function studly(string $value): string
    {
        return str_replace(['-', '_', ' '], '', ucwords(str_replace(['-', '_'], ' ', $value)));
    }

    public static function license(string $author, string $year): string
    {
        return <<<TXT
        MIT License

        Copyright (c) {$year} {$author}

        Permission is hereby granted, free of charge, to any person obtaining a copy
        of this software and associated documentation files (the "Software"), to deal
        in the Software without restriction, including without limitation the rights
        to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
        copies of the Software, and to permit persons to whom the Software is
        furnished to do so, subject to the following conditions:

        The above copyright notice and this permission notice shall be included in all
        copies or substantial portions of the Software.

        THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
        IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
        FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
        AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
        LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
        OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
        SOFTWARE.

        TXT;
    }

    public static function editorconfig(): string
    {
        return <<<'TXT'
        root = true

        [*]
        charset = utf-8
        end_of_line = lf
        insert_final_newline = true
        indent_style = space
        indent_size = 4
        trim_trailing_whitespace = true

        [*.md]
        trim_trailing_whitespace = false

        TXT;
    }

    public static function gitattributes(): string
    {
        return <<<'TXT'
        * text=auto eol=lf

        /.github export-ignore
        /art export-ignore
        /tests export-ignore
        /.editorconfig export-ignore
        /.gitattributes export-ignore
        /.gitignore export-ignore
        /CHANGELOG.md export-ignore
        /phpstan.neon.dist export-ignore
        /phpunit.xml.dist export-ignore

        TXT;
    }

    /**
     * @param  bool  $trackComposerLock  Package-type consumers (filament-plugin-cli,
     *                                   laravel-package-cli) ignore composer.lock — a
     *                                   library shouldn't ship one. Project-type
     *                                   consumers (laravel-zero-cli) build a deployable
     *                                   PHAR and should commit it for reproducible
     *                                   builds, so they pass true and composer.lock is
     *                                   left out of the ignore list.
     */
    public static function gitignore(bool $trackComposerLock = false): string
    {
        $lines = ['/vendor/', '/node_modules/', '/.phpunit.cache/', '.phpunit.result.cache', '.DS_Store', '.idea/', '.vscode/', '.env'];

        if (! $trackComposerLock) {
            $lines[] = 'composer.lock';
        }

        return implode("\n", $lines)."\n";
    }

    public static function changelog(): string
    {
        return <<<'TXT'
        # Changelog

        All notable changes to this project will be documented in this file.

        ## [Unreleased]

        TXT;
    }

    public static function phpstanNeon(): string
    {
        return <<<'TXT'
        parameters:
            level: 5
            paths:
                - src

        TXT;
    }

    public static function phpunitXml(string $suiteName): string
    {
        return <<<XML
        <?xml version="1.0" encoding="UTF-8"?>
        <phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd" backupGlobals="false" bootstrap="vendor/autoload.php" colors="true" processIsolation="false" stopOnFailure="false" executionOrder="random" failOnWarning="true" failOnRisky="true" failOnEmptyTestSuite="true" beStrictAboutOutputDuringTests="true" cacheDirectory=".phpunit.cache" backupStaticProperties="false">
          <testsuites>
            <testsuite name="{$suiteName}">
              <directory>tests</directory>
            </testsuite>
          </testsuites>
          <source>
            <include>
              <directory suffix=".php">./src</directory>
            </include>
          </source>
        </phpunit>

        XML;
    }

    public static function workflowPint(array $branches): string
    {
        $branchList = '['.implode(', ', $branches).']';

        return <<<YAML
        name: Fix PHP code styling

        on:
          push:
            branches: {$branchList}

        permissions:
          contents: write

        jobs:
          style:
            runs-on: ubuntu-latest
            steps:
              - uses: actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1
                with:
                  ref: \${{ github.head_ref }}
              - name: Setup PHP
                uses: shivammathur/setup-php@c91f2a269170e088f7ac26baf75b2ed61772ce8a # 2.41.0
                with:
                  php-version: 8.4
                  coverage: none
              - name: Install dependencies
                run: composer install --no-interaction
              - name: Run Pint
                run: vendor/bin/pint
              - name: Commit changes
                uses: stefanzweifel/git-auto-commit-action@ba8f12b1ba51822476f48735ae8e6308bd9f8be6 # v7
                with:
                  commit_message: "style: fix code styling"

        YAML;
    }

    public static function workflowPhpstan(array $branches): string
    {
        $branchList = '['.implode(', ', $branches).']';

        return <<<YAML
        name: PHPStan

        on:
          push:
            branches: {$branchList}
          pull_request:
            branches: {$branchList}

        jobs:
          analyse:
            runs-on: ubuntu-latest
            steps:
              - uses: actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1
              - name: Setup PHP
                uses: shivammathur/setup-php@c91f2a269170e088f7ac26baf75b2ed61772ce8a # 2.41.0
                with:
                  php-version: 8.4
                  coverage: none
              - name: Install dependencies
                run: composer install --no-interaction
              - name: Run PHPStan
                run: vendor/bin/phpstan analyse

        YAML;
    }

    public static function workflowChangelog(): string
    {
        return <<<'YAML'
        name: "Update Changelog"

        on:
          release:
            types: [released]

        permissions:
          contents: write

        jobs:
          update:
            runs-on: ubuntu-latest

            steps:
              - name: Checkout code
                uses: actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1 # v7
                with:
                  # Full history so the release date can be read from the tag.
                  fetch-depth: 0
                  # Create releases with `--target <branch>` (e.g. 2.x), never a commit SHA.
                  ref: ${{ github.event.release.target_commitish }}

              - name: Extract release date from git tag
                id: release_date
                env:
                  TAG_NAME: ${{ github.event.release.tag_name }}
                run: |
                  echo "date=$(git log -1 --date=short --format=%ad "refs/tags/$TAG_NAME")" >> "$GITHUB_OUTPUT"

              - name: Update Changelog
                uses: stefanzweifel/changelog-updater-action@c3660f6019ba507bbd3328a01f623b2b3f7f46ba # v1.13.4
                with:
                  release-date: ${{ steps.release_date.outputs.date }}
                  release-notes: ${{ github.event.release.body }}
                  latest-version: ${{ github.event.release.tag_name }}
                  compare-url-target-revision: ${{ github.event.release.target_commitish }}

              - name: Commit updated CHANGELOG
                uses: stefanzweifel/git-auto-commit-action@ba8f12b1ba51822476f48735ae8e6308bd9f8be6 # v7
                with:
                  branch: ${{ github.event.release.target_commitish }}
                  commit_message: Update CHANGELOG
                  file_pattern: CHANGELOG.md

        YAML;
    }

    /**
     * The approved dependabot-auto-merge.yml, byte for byte (what `repos audit --only=automerge` compares against):
     * only github-actions minor/patch updates, only from a single-commit PR opened by dependabot[bot], merged
     * pinned to the head commit the checks ran on. Composer/npm and every major stay for human review.
     */
    public static function workflowDependabotAutoMerge(): string
    {
        return <<<'YAML'
        name: dependabot-auto-merge

        on:
          pull_request:
          workflow_call:

        permissions:
          contents: write
          pull-requests: write

        jobs:
          dependabot:
            runs-on: ubuntu-latest
            timeout-minutes: 5
            if: ${{ github.event.pull_request.user.login == 'dependabot[bot]' && github.event.pull_request.commits == 1 }}

            steps:
              - name: Dependabot metadata
                id: metadata
                uses: dependabot/fetch-metadata@25dd0e34f4fe68f24cc83900b1fe3fe149efef98 # v3.1.0

              - name: Squash-merge patch & minor github-actions updates
                if: ${{ steps.metadata.outputs.package-ecosystem == 'github_actions' && contains(fromJSON('["version-update:semver-minor", "version-update:semver-patch"]'), steps.metadata.outputs.update-type) }}
                run: gh pr merge --squash --delete-branch --match-head-commit "$HEAD_SHA" "$PR_URL"
                env:
                  PR_URL: ${{ github.event.pull_request.html_url }}
                  HEAD_SHA: ${{ github.event.pull_request.head.sha }}
                  GH_TOKEN: ${{ secrets.GITHUB_TOKEN }}

        YAML;
    }

    public static function readme(string $title, string $vendor, string $package, string $description, string $installRequire): string
    {
        return <<<MD
        <div class="filament-hidden">

        <!-- banner: art/{$vendor}-{$package}.png (generate via portfolio-banner skill) -->

        </div>

        # {$title}

        {$description}

        ## Installation

        You can install the package via composer:

        ```bash
        composer require {$installRequire}
        ```

        ## Usage

        ```php
        // TODO
        ```

        ## Testing

        ```bash
        composer test
        ```

        ## Changelog

        Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

        ## Contributing

        Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

        ## Security

        If you discover any security related issues, please email the author instead of using the issue tracker.

        ## Credits

        - [{$vendor}](https://github.com/{$vendor})
        - [All Contributors](../../contributors)

        ## License

        The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

        MD;
    }
}
