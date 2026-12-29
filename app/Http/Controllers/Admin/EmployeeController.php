<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEmployeeRequest;
use App\Http\Requests\Admin\UpdateEmployeeRequest;
use App\Models\User;
use App\Services\EmployeeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $employees = User::query()
            ->where('role', User::ROLE_EMPLOYEE)
            ->with('employeePermissions')
            ->when($request->query('search'), function ($query, $term) {
                $query->where(function ($searchQuery) use ($term) {
                    $searchQuery->where('name', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('employees.index', compact('employees'));
    }

    public function create(): View
    {
        return view('employees.create');
    }

    public function store(StoreEmployeeRequest $request, EmployeeService $employeeService): RedirectResponse
    {
        $employeeService->create($request->validated());

        return redirect()
            ->route('admin.employees.index')
            ->with('success', __('app.employee_created'));
    }

    public function edit(User $employee): View
    {
        $this->ensureEmployee($employee);
        $employee->load('employeePermissions');

        return view('employees.edit', compact('employee'));
    }

    public function update(
        UpdateEmployeeRequest $request,
        User $employee,
        EmployeeService $employeeService
    ): RedirectResponse {
        $this->ensureEmployee($employee);
        $employeeService->update($employee, $request->validated());

        return redirect()
            ->route('admin.employees.index')
            ->with('success', __('app.employee_updated'));
    }

    public function toggleActive(User $employee, EmployeeService $employeeService): RedirectResponse
    {
        $this->ensureEmployee($employee);
        $employeeService->toggleActive($employee);

        return back()->with('success', __('app.employee_status_updated'));
    }

    private function ensureEmployee(User $employee): void
    {
        abort_unless($employee->isEmployee(), 404);
    }
}
