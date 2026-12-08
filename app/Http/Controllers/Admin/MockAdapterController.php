<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MockAdapterLog;
use App\Models\Organization;
use App\Services\MockAdapter\MockAdapterService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MockAdapterController extends Controller
{
    protected MockAdapterService $adapter;

    public function __construct(MockAdapterService $adapter)
    {
        $this->adapter = $adapter;
    }

    public function index()
    {
        $adapters = MockAdapterService::availableAdapters();
        $recentLogs = MockAdapterLog::with('organization')->latest()->paginate(15);
        $organizations = Organization::orderBy('name')->get();
        return view('admin.mock-adapter.index', compact('adapters', 'recentLogs', 'organizations'));
    }

    public function test(Request $request)
    {
        $request->validate([
            'adapter' => 'required|in:police,central-bank,gold-union',
            'endpoint' => 'required|string',
            'payload' => 'nullable',
            'organization_id' => 'nullable|exists:organizations,id',
        ]);

        $organization = null;
        if ($request->filled('organization_id')) {
            $organization = Organization::find($request->organization_id);
        }

        $payload = $request->input('payload', []);
        if (is_string($payload)) {
            $payload = trim($payload) === '' ? [] : json_decode($payload, true);
            if (!is_array($payload)) {
                throw ValidationException::withMessages([
                    'payload' => 'فرمت Payload باید JSON معتبر باشد.',
                ]);
            }
        } elseif (!is_array($payload)) {
            $payload = [];
        }
        $result = $this->adapter->call($request->adapter, $request->endpoint, $payload, $organization);

        return back()->with([
            'mock_result' => $result,
            'tested_adapter' => $request->adapter,
            'tested_endpoint' => $request->endpoint,
        ]);
    }

    public function logs()
    {
        $logs = MockAdapterLog::with('organization')->latest()->paginate(25);
        return view('admin.mock-adapter.logs', compact('logs'));
    }
}
