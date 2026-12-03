<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Http;

class NavbarDashboard extends Component
{
    public $news;
    public $unreadCount;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $firebaseUrl = rtrim(env('FIREBASE_DB_URL'), '/');

        $response = Http::timeout(5)->get("$firebaseUrl/News.json");

        $data = $response->json() ?? [];

        // فلترة الإشعارات غير المقروءة
        $this->news = collect($data)->filter(function ($item) {
            return isset($item['is_read']) && $item['is_read'] == false;
        });

        $this->unreadCount = $this->news->count();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.navbar-dashboard');
    }
}
