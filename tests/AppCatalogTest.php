<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Role;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RosettaCMS\Plugins\WordPress\WordPressPluginLoader;
use Tests\TestCase;

class AppCatalogTest extends TestCase
{
    use RefreshDatabase;

    private Site $site;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->site = Site::create(['name' => 'Test site', 'slug' => 'test']);
        $this->admin = User::factory()->create();
        $this->admin->roles()->attach(Role::create(['name' => 'Admin', 'slug' => 'admin', 'permissions' => []]));
    }

    private function page(string $slug, array $fields = []): Post
    {
        return Post::create($fields + [
            'site_id' => $this->site->id, 'user_id' => $this->admin->id,
            'title' => ucfirst($slug), 'slug' => $slug, 'content' => 'Welcome to '.$slug,
            'post_type' => 'page', 'status' => 'published', 'published_at' => now()->subDay(),
        ]);
    }

    private function enableCatalog(): void
    {
        // Isolate activation from the developer's on-disk plugin preferences.
        $loader = new class extends WordPressPluginLoader
        {
            public function activeIds(): array
            {
                return [collect($this->discover())->firstWhere('name', 'App Catalog')['id']];
            }
        };
        $loader->loadActive();
    }

    public function test_catalog_uses_only_public_apps_and_switches_groups_on_save(): void
    {
        $this->enableCatalog();
        $home = $this->page('showcase');
        $this->actingAs($this->admin)->put(route('admin.pages.update', $home), [
            'title' => 'Showcase', 'status' => 'published', 'app_catalog' => ['kind' => 'catalog'],
        ])->assertSessionHasNoErrors();
        $this->site->update(['home_post_id' => $home->id]);
        $app = $this->page('alpha');
        $url = route('admin.pages.update', $app);
        $this->actingAs($this->admin)->get(route('admin.pages.edit', $app))->assertOk()->assertSee('app_catalog[kind]');
        $data = ['title' => 'Alpha', 'status' => 'published', 'slug' => 'alpha',
            'app_catalog' => ['kind' => 'soon', 'apple' => 'https://apps.apple.com/us/app/id123', 'google' => 'https://play.google.com/store/apps/details?id=com.example.app']];
        $this->put($url, $data)->assertSessionHasNoErrors();
        $meta = $app->fresh()->meta;
        $this->page('unreleased', ['status' => 'draft', 'meta' => $meta]);
        $other = Site::create(['name' => 'Other', 'slug' => 'other']);
        $this->page('foreign', ['site_id' => $other->id, 'meta' => $meta]);
        auth()->logout();
        $this->get('/')->assertOk()->assertSee('Coming Soon')->assertSee('Alpha')
            ->assertDontSee('apps.apple.com')->assertDontSee('Unreleased')->assertDontSee('Foreign');
        $data['app_catalog']['kind'] = 'available';
        $this->actingAs($this->admin)->put($url, $data)->assertSessionHasNoErrors();
        auth()->logout();
        $this->get('/')->assertOk()->assertSee('Available Now')->assertDontSee('Coming Soon')
            ->assertSee('apps.apple.com')->assertSee('play.google.com');
        $this->get('/pages/alpha')->assertOk()->assertSee('apps.apple.com');
        $data['app_catalog']['apple'] = 'https://apps.apple.com.example.org/bad';
        $this->actingAs($this->admin)->put($url, $data)->assertSessionHasErrors('app_catalog.apple');
    }
}
