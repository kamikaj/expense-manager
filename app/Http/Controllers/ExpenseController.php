<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseRequest;
use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $expenses = $request->user()->expenses()
            ->with('category')
            ->orderByDesc('spent_at')
            ->orderByDesc('id')
            ->paginate(15);

        return view('expenses.index', compact('expenses'));
    }

    public function create(Request $request): View
    {
        $categories = $request->user()->categories()->orderBy('name')->get();

        return view('expenses.create', compact('categories'));
    }

    public function store(ExpenseRequest $request): RedirectResponse
    {
        $request->user()->expenses()->create($request->validated());

        return redirect()->route('expenses.index')->with('status', __('Wydatek został dodany.'));
    }

    public function edit(Request $request, Expense $expense): View
    {
        Gate::authorize('update', $expense);
        $categories = $request->user()->categories()->orderBy('name')->get();

        return view('expenses.edit', compact('expense', 'categories'));
    }

    public function update(ExpenseRequest $request, Expense $expense): RedirectResponse
    {
        Gate::authorize('update', $expense);
        $expense->update($request->validated());

        return redirect()->route('expenses.index')->with('status', __('Wydatek został zmieniony.'));
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        Gate::authorize('delete', $expense);
        $expense->delete();

        return redirect()->route('expenses.index')->with('status', __('Wydatek został usunięty.'));
    }
}