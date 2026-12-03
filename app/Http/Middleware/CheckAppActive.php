<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Http;
use App\Models\App;

class CheckAppActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $localApp = App::first();
        $key      = env('APP_SECRET_KEY');

        if (!$key || !$localApp) {
            return redirect()->route('support')->with('error', 'حدث خطأ');
        }

        try {
            // قراءة الاشتراكات من Firebase
            $firebaseUrl = rtrim(env('FIREBASE_DB_URL'), '/');
            $response    = Http::timeout(3)->get("$firebaseUrl/subscriptions.json");

            $subscriptions = $response->json() ?: [];

            // إيجاد العميل المطابق للـ secret key
            $client = collect($subscriptions)
                ->map(fn($item) => (array)$item)
                ->firstWhere('secret_key', $key);

            // لو غير موجود في Firebase نستخدم القيمة المحلية
            $remoteStatus = $client['is_active'] ?? $localApp->is_active;

        } catch (\Exception $e) {
            // في حالة فشل الاتصال نستخدم القيمة المحلية
            $remoteStatus = $localApp->is_active;
        }

        // لو اختلفت القيمتين → اقلب القيمة
        if ($localApp->is_active != $remoteStatus) {
            $localApp->update([
                'is_active' => $remoteStatus
            ]);
        }

        // لو التطبيق معطل → توجيه للدعم
        if ($remoteStatus == 0) {
            return redirect()->route('support')
                ->with('error', 'التطبيق غير مُفعل حالياً');
        }

        return $next($request);
    }
}
