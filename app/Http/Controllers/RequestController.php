<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RequestController extends Controller
{
    public function index(): View
    {
        $requests = CourseRequest::query()
            ->with(['course', 'review'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('requests.index', compact('requests'));
    }

    public function create(): View
    {
        $courses = Course::all();

        return view('requests.create', [
            'courses' => $courses,
            'paymentMethods' => CourseRequest::PAYMENT_METHODS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'start_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:'.implode(',', CourseRequest::PAYMENT_METHODS)],
        ]);

        CourseRequest::create([
            'user_id' => auth()->id(),
            'course_id' => $data['course_id'],
            'start_date' => $data['start_date'],
            'payment_method' => $data['payment_method'],
            'status' => 'Новая',
        ]);

        return redirect()
            ->route('requests.index')
            ->with('success', 'Заявка успешно создана');
    }

    public function edit(int $id): View
    {
        $requestItem = CourseRequest::where('user_id', auth()->id())->findOrFail($id);
        $courses = Course::all();

        return view('requests.edit', [
            'requestItem' => $requestItem,
            'courses' => $courses,
            'paymentMethods' => CourseRequest::PAYMENT_METHODS,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'start_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:'.implode(',', CourseRequest::PAYMENT_METHODS)],
        ]);

        $requestItem = CourseRequest::where('user_id', auth()->id())->findOrFail($id);
        $requestItem->update($data);

        return redirect()
            ->route('requests.index')
            ->with('success', 'Заявка успешно обновлена');
    }

    public function destroy(int $id): RedirectResponse
    {
        $requestItem = CourseRequest::where('user_id', auth()->id())->findOrFail($id);
        $requestItem->delete();

        return redirect()
            ->route('requests.index')
            ->with('success', 'Заявка удалена');
    }

    public function review(Request $request, int $id): RedirectResponse
    {
        $requestItem = CourseRequest::where('user_id', auth()->id())
            ->where('status', 'Обучение завершено')
            ->findOrFail($id);

        $data = $request->validate([
            'review' => ['required', 'string', 'max:1000'],
        ]);

        $requestItem->review()->updateOrCreate([
            'user_id' => auth()->id(),
        ], [
            'review' => $data['review'],
        ]);

        return redirect()
            ->route('requests.index')
            ->with('success', 'Отзыв сохранен');
    }
}
