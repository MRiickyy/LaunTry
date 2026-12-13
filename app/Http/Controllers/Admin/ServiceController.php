<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ServiceCategory;
use App\Enums\ServiceUnit;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Display a paginated list of laundry services and prices.
     */
    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->string('search')->toString(),
            'category' => $request->string('category')->toString(),
            'status' => $request->string('status')->toString(),
        ];

        $services = Service::query()
            ->filter($filters)
            ->orderByDesc('is_active')
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.services.index', [
            'services' => $services,
            'filters' => $filters,
            'categories' => ServiceCategory::cases(),
            'summary' => Service::statusSummary(),
        ]);
    }

    /**
     * Show the form for creating a new service.
     */
    public function create(): View
    {
        return view('admin.services.create', [
            'service' => new Service(['is_active' => true, 'estimated_hours' => 24, 'min_quantity' => 1]),
            'categories' => ServiceCategory::cases(),
            'units' => ServiceUnit::cases(),
        ]);
    }

    /**
     * Store a newly created service in storage.
     */
    public function store(ServiceRequest $request): RedirectResponse
    {
        Service::query()->create($request->validated());

        return redirect()
            ->route('admin.services.index')
            ->with('status', 'Layanan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing an existing service.
     */
    public function edit(Service $service): View
    {
        return view('admin.services.edit', [
            'service' => $service,
            'categories' => ServiceCategory::cases(),
            'units' => ServiceUnit::cases(),
        ]);
    }

    /**
     * Update the specified service in storage.
     */
    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $service->update($request->validated());

        return redirect()
            ->route('admin.services.index')
            ->with('status', 'Layanan berhasil diperbarui.');
    }

    /**
     * Toggle the active status of a service.
     */
    public function toggleStatus(Service $service): RedirectResponse
    {
        $service->update([
            'is_active' => ! $service->is_active,
        ]);

        return redirect()
            ->back()
            ->with('status', 'Status layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified service from storage.
     */
    public function destroy(Service $service): RedirectResponse
    {
        if ($service->orderItems()->exists()) {
            return redirect()
                ->route('admin.services.index')
                ->with('error', 'Layanan tidak dapat dihapus karena sudah dipakai pada pesanan.');
        }

        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('status', 'Layanan berhasil dihapus.');
    }
}
