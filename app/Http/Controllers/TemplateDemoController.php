<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class TemplateDemoController extends Controller
{
    public function crudSheet(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return $this->crudDataResponse();
        }

        return view('templates.crud.sheet.index', [
            'departments' => $this->departmentOptions(),
            'roles' => $this->roleOptions(),
            'statuses' => $this->statusOptions(),
        ]);
    }

    public function crudPageIndex(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return $this->crudDataResponse();
        }

        return view('templates.crud.page.index');
    }

    public function crudPageCreate(): View
    {
        return view('templates.crud.page.create', [
            'departments' => $this->departmentOptions(),
            'roles' => $this->roleOptions(),
            'statuses' => $this->statusOptions(),
        ]);
    }

    public function crudPageShow(int $id): View
    {
        $user = User::query()->with('department')->findOrFail($id);

        return view('templates.crud.page.show', [
            'user' => $user,
        ]);
    }

    public function crudPageEdit(int $id): View
    {
        $user = User::query()->findOrFail($id);

        return view('templates.crud.page.edit', [
            'user' => $user,
            'departments' => $this->departmentOptions(),
            'roles' => $this->roleOptions(),
            'statuses' => $this->statusOptions(),
        ]);
    }

    protected function crudDataResponse(): JsonResponse
    {
        $query = User::query()
            ->leftJoin('departments', 'departments.id', '=', 'users.department_id')
            ->select([
                'users.id',
                'users.name',
                'users.email',
                'users.department_id',
                'users.role',
                'users.status',
                'users.salary',
                'users.joined_at',
                'departments.name as department_name',
            ]);

        return DataTables::eloquent($query)
            ->filterColumn('department_name', function ($q, string $keyword): void {
                $q->where('departments.name', 'like', "%{$keyword}%");
            })
            ->orderColumn('department_name', function ($q, string $order): void {
                $q->orderBy('departments.name', $order);
            })
            ->editColumn('department_id', fn (User $user): ?string => $user->department_id ? (string) $user->department_id : null)
            ->editColumn('department_name', fn (User $user): string => $user->department_name ?? '—')
            ->editColumn('role', fn (User $user): string => $user->role ?? 'Member')
            ->editColumn('status', fn (User $user): string => $user->status ?? 'active')
            ->editColumn('salary', fn (User $user): int => (int) ($user->salary ?? 0))
            ->editColumn('joined_at', fn (User $user): ?string => $user->joined_at?->format('Y-m-d'))
            ->addColumn('show_url', fn (User $user): string => route('templates.crud.page.show', $user->id))
            ->addColumn('edit_url', fn (User $user): string => route('templates.crud.page.edit', $user->id))
            ->addColumn('update_url', fn (User $user): string => route('templates.crud.update', $user->id))
            ->toJson();
    }

    public function crudStore(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $this->validateUser($request);
        $validated['password'] = Str::random(24);

        $user = User::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "User \"{$user->name}\" created.",
                'data' => $user,
            ], 201);
        }

        if ($request->input('intent') === 'stay') {
            return to_route('templates.crud.page.edit', $user->id)
                ->with('lazy-toast-success', "User \"{$user->name}\" created.");
        }

        return to_route('templates.crud.page.index')
            ->with('lazy-toast-success', "User \"{$user->name}\" created.");
    }

    public function crudUpdate(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $user = User::query()->findOrFail($id);
        $validated = $this->validateUser($request, $user->id);

        $user->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "User \"{$user->name}\" updated.",
                'data' => $user,
            ]);
        }

        if ($request->input('intent') === 'stay') {
            return back()->with('lazy-toast-success', "User \"{$user->name}\" updated.");
        }

        return to_route('templates.crud.page.index')
            ->with('lazy-toast-success', "User \"{$user->name}\" updated.");
    }

    public function crudDestroy(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer'],
        ]);

        $deleted = User::query()->whereKey($validated['ids'])->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "{$deleted} users deleted.",
                'deleted' => $deleted,
            ]);
        }

        return to_route('templates.crud.page.index')
            ->with('lazy-toast-success', "{$deleted} users deleted.");
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateUser(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($ignoreId)],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'role' => ['required', 'string', 'max:60'],
            'status' => ['required', Rule::in(['active', 'invited', 'suspended'])],
            'salary' => ['required', 'integer', 'min:0'],
            'joined_at' => ['nullable', 'date'],
        ]);
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    protected function departmentOptions(): array
    {
        return Department::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Department $dept): array => [
                'value' => (string) $dept->id,
                'label' => $dept->name,
            ])
            ->all();
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    protected function roleOptions(): array
    {
        return [
            ['value' => 'Admin', 'label' => 'Admin'],
            ['value' => 'Manager', 'label' => 'Manager'],
            ['value' => 'Engineer', 'label' => 'Engineer'],
            ['value' => 'Designer', 'label' => 'Designer'],
            ['value' => 'Analyst', 'label' => 'Analyst'],
            ['value' => 'Member', 'label' => 'Member'],
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    protected function statusOptions(): array
    {
        return [
            ['value' => 'active', 'label' => 'Active'],
            ['value' => 'invited', 'label' => 'Invited'],
            ['value' => 'suspended', 'label' => 'Suspended'],
        ];
    }
}
