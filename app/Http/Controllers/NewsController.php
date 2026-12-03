<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NewsController extends Controller
{
    public function index($id = null)
    {
        $firebaseUrl = rtrim(env('FIREBASE_DB_URL'), '/');
        $response = Http::timeout(5)->get("$firebaseUrl/News.json");

        $collection = collect($response->json() ?? []);

        // لو في ID عرض إشعار واحد فقط
        if ($id) {
            $news = $collection->only([$id]);

            // تعليم كمقروء تلقائيًا
            Http::patch("$firebaseUrl/News/$id.json", [
                'is_read' => true
            ]);
        } 
        //  عرض الكل
        else {
            $news = $collection->sortByDesc('date');
        }

        return view('News', compact('news'));
    }

    public function read($id)
    {
        $firebaseUrl = rtrim(env('FIREBASE_DB_URL'), '/');

        Http::patch("$firebaseUrl/News/$id.json", [
            'is_read' => true
        ]);

        return redirect()->route('news.index', $id);
    }

    public function readAll()
    {
        $firebaseUrl = rtrim(env('FIREBASE_DB_URL'), '/');

        $response = Http::get("$firebaseUrl/News.json");
        $data = $response->json() ?? [];

        foreach ($data as $key => $item) {
            if (!empty($item['is_read']) && $item['is_read'] == false) {
                Http::patch("$firebaseUrl/News/$key.json", [
                    'is_read' => true
                ]);
            }
        }

        return redirect()->route('news.index');
    }

}
