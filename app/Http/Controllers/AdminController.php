<?php

namespace App\Http\Controllers;

use App\Models\CourseRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $requests = CourseRequest::query()
            ->with(['user', 'course', 'review'])
            ->when(in_array($status, CourseRequest::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('admin.index', [
            'requests' => $requests,
            'statuses' => CourseRequest::STATUSES,
            'activeStatus' => $status,
        ]);
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', CourseRequest::STATUSES)],
        ]);

        $requestItem = CourseRequest::findOrFail($id);
        $requestItem->update($data);

        return redirect()
            ->route('admin.index')
            ->with('success', 'Статус успешно обновлен');
    }
}
