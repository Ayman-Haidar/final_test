<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\FcmService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class FcmController extends Controller
{
    public function __construct(private FcmService $service) {}

    public function index(): View
    {
        return view('fcm.index', [
            'firebaseConfig' => $this->service->webConfig(),
            'vapidKey' => config('services.firebase_web.vapid_key'),
            'isConfigured' => $this->service->isWebConfigured(),
        ]);
    }

    /**
     * Serve the service worker from the site root so it can receive messages for every page.
     */
    public function serviceWorker(): Response
    {
        return response()
            ->view('fcm.service-worker', ['firebaseConfig' => $this->service->webConfig()])
            ->header('Content-Type', 'application/javascript');
    }

    public function sendTest(Request $request): JsonResponse
    {
        $customer = $request->user('customer');
        abort_unless($customer instanceof Customer, 401);

        $this->service->sendTest($customer);

        return response()->json(['message' => 'Test notification sent']);
    }
}
