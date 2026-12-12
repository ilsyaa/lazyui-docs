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

        $intent = $request->input('intent', 'exit');
        $redirect = $intent === 'stay'
            ? route('templates.crud.edit', $user)
            : route('templates.crud.index');

        if ($request->expectsJson()) {
            if ($request->hasSession()) {
                $request->session()->flash('lazy-toast-success', 'User created successfully.');
            }

            return response()->json([
                'message' => 'User created successfully.',
                'redirect' => $redirect,
                'data' => $user,
            ], 201);
        }

        return to_route($intent === 'stay' ? 'templates.crud.edit' : 'templates.crud.index', $intent === 'stay' ? $user : [])
            ->with('lazy-toast-success', 'User created successfully.');
    }

    public function update(Request $request, User $user): JsonResponse|RedirectResponse
    {
        $validated = $request->validate($this->rules($user->id));
        $user->update($validated);

        $intent = $request->input('intent', 'exit');
        $redirect = $intent === 'stay' ? null : route('templates.crud.index');

        if ($request->expectsJson()) {
            if ($redirect !== null && $request->hasSession()) {
                $request->session()->flash('lazy-toast-success', 'User updated successfully.');
            }

            return response()->json([
                'message' => 'User updated successfully.',
                'redirect' => $redirect,
                'data' => $user,
            ]);
        }

        if ($intent === 'stay') {
            return back()->with('lazy-toast-success', 'User updated successfully.');
        }

        return to_route('templates.crud.index')
            ->with('lazy-toast-success', 'User updated successfully.');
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
            ->with('lazy-toast-success', "{$deleted} users deleted.");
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
            'status' => ['required', Rule::in(['active', 'pending', 'inactive'])],
            'salary' => ['required', 'integer', 'min:0'],
        ];
    }
}
