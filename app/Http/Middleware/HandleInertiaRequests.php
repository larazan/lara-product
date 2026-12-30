<?php

namespace App\Http\Middleware;

use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use App\Models\Setting;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Illuminate\Foundation\Application;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            // 'auth' => [
            //     'user' => $request->user(),
            // ],
            'auth' => [
                'user' => $request->user()
                    ? array_merge(
                        $request->user()->only('username', 'name', 'role', 'email', 'bio', 'image'),
                        [
                            'roles' => $request->user()->getRoleNames(),
                            'permissions' => $request->user()->getAllPermissions()->pluck('name'),
                        ]
                    ) : null,
                // Mengambil 10 notifikasi belum dibaca milik user
                // 'unreadNotifications' => $request->user()
                //     ? $request->user()->unreadNotifications()->take(10)->get()
                //     : [],
            ],
            'sideCategories' => fn() => Cache::remember(
                'navigation_categories',
                now()->addHours(6),
                function () {
                    $categories = Category::query()
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->get();

                    return $this->buildCategoryTree($categories);
                }
            ),
            'locale' => app()->getLocale(),
            'flash' => [
                'success' => fn() => $request->session()->get('success'),
                'error' => fn() => $request->session()->get('error'),
                'warning' => fn() => $request->session()->get('warning'),
                'info' => fn() => $request->session()->get('info')
            ],
            'canLogin' => app('router')->has('login'),
            'canRegister' => app('router')->has('register'),
            'laravelVersion' => Application::VERSION,
            'phpVersion' => PHP_VERSION,
            'appUrl' => config('app.url'),
            'settings' => fn() => cache()->remember(
                'global_settings',
                now()->addHour(),
                function () {
                    return Setting::pluck('value', 'key');
                }
            ),
        ];
    }

    private function buildCategoryTree(
        $categories,
        ?int $parentId = null
    ): array {
        return $categories
            ->where('parent_id', $parentId)
            ->map(function ($category) use ($categories) {
                return [
                    'id' => $category->id,
                    'name' => $category->getTranslations('name'),
                    'slug' => $category->slug,
                    'icon_svg' => $category->icon_svg,

                    'children' => $this->buildCategoryTree(
                        $categories,
                        $category->id
                    ),
                ];
            })
            ->values()
            ->all();
    }
}
