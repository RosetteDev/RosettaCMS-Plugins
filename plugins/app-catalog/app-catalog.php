<?php

/**
 * Plugin Name: App Catalog
 * Description: Group published app pages by availability and show their App Store and Google Play links.
 * Version: 1.0.0
 * Author: Rosetta CMS Team
 */

use App\Models\Post;
use Illuminate\Http\Request;

view()->addNamespace('app-catalog', __DIR__.'/views');

$canManage = static fn () => auth()->user()?->canPerform('page', 'publish')
    && auth()->user()->canEditField('page', 'content');

add_action('rosetta_editor_sidebar', function (Post $post, string $type) use ($canManage) {
    if ($type === 'page' && $canManage()) {
        echo view('app-catalog::editor', ['entry' => $post->meta['extensions']['app_catalog'] ?? []])->render();
    }
}, 10, 2);

add_filter('rosetta_editor_extensions', function (array $extensions, Request $request, Post $post, string $type) use ($canManage) {
    if ($type !== 'page' || ! $canManage() || ! $request->has('app_catalog')) {
        return $extensions;
    }

    $entry = $request->validate([
        'app_catalog' => 'array:kind,apple,google',
        'app_catalog.kind' => 'required|in:none,catalog,soon,available',
        'app_catalog.apple' => ['nullable', 'string', 'max:2048', 'url:https', 'regex:~^https://apps[.]apple[.]com/[^\s]+$~i'],
        'app_catalog.google' => ['nullable', 'string', 'max:2048', 'url:https', 'regex:~^https://play[.]google[.]com/store/apps/[^\s]+$~i'],
    ])['app_catalog'];

    if ($entry['kind'] === 'none') {
        unset($extensions['app_catalog']);
    } else {
        $extensions['app_catalog'] = $entry;
    }

    return $extensions;
}, 10, 4);

add_filter('rosetta_rendered_content', function (string $html, Post $page) {
    $entry = $page->meta['extensions']['app_catalog'] ?? [];
    if ($page->post_type !== 'page' || ! $page->site_id || empty($entry['kind'])) {
        return $html;
    }

    if ($entry['kind'] === 'catalog') {
        $groups = Post::published()->where('site_id', $page->site_id)->where('post_type', 'page')
            ->whereIn('meta->extensions->app_catalog->kind', ['available', 'soon'])
            ->orderBy('title')->get()->groupBy(fn ($app) => $app->meta['extensions']['app_catalog']['kind']);

        return $html.view('app-catalog::catalog', compact('groups'))->render();
    }

    return $html.view('app-catalog::stores', compact('entry'))->render();
}, 10, 2);
