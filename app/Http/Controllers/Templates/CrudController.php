<?php

namespace App\Http\Controllers\Templates;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class CrudController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return DataTables::eloquent(User::query())->toJson();
        }

        return view('templates.crud.index');
    }

    public function create(): View
    {
        return view('templates.crud.create');
    }

    public function show(User $user): View
    {
        return view('templates.crud.show', compact('user'));
    }

    public function edit(User $user): View
    {
        return view('templates.crud.edit', compact('user'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $user = User::create(array_merge($validated, [
            'password' => Str::random(24),
        ]));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'User created successfully.',
                'data' => $user,
            ], 201);
        }

        if ($request->input('intent') === 'stay') {
            return to_route('templates.crud.edit', $user)
                ->with('status', 'User created successfully.');
        }

        return to_route('templates.crud.index')
            ->with('status', 'User created successfully.');
    }

    public function update(Request $request, User $user): JsonResponse|RedirectResponse
    {
        $validated = $request->validate($this->rules($user->id));
        $user->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'User updated successfully.',
                'data' => $user,
            ]);
        }

        if ($request->input('intent') === 'stay') {
            return back()->with('status', 'User updated successfully.');
        }

        return to_route('templates.crud.index')
            ->with('status', 'User updated successfully.');
    }

    public function destroy(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required'],
        ]);

        $deleted = User::query()->whereKey($validated['ids'])->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "{$deleted} users deleted.",
                'deleted' => $deleted,
            ]);
        }

        return to_route('templates.crud.index')
            ->with('status', "{$deleted} users deleted.");
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(?int $ignoreId = null): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($ignoreId)],
            'role' => ['required', 'string', 'max:60'],
            'status' => ['required', Rule::in(['active', 'invited', 'suspended'])],
            'salary' => ['required', 'integer', 'min:0'],
        ];
    }
}
