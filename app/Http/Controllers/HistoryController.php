<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $years = Expense::where('user_id', $user->id)
            ->selectRaw('YEAR(spent_at) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $year = $this->resolveYear($request, $years->first());

        $monthly = Expense::where('user_id', $user->id)
            ->whereYear('spent_at', $year)
            ->selectRaw('MONTH(spent_at) as month, SUM(amount) as total, COUNT(*) as cnt')
            ->groupBy('month')
            ->get()
            ->keyBy('month');

        $byCategory = Expense::where('user_id', $user->id)
            ->whereYear('spent_at', $year)
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->orderByDesc('total')
            ->with('category')
            ->get();

        $yearTotal = (float) $monthly->sum('total');
        $yearCount = (int) $monthly->sum('cnt');

        $chartLabels = [];
        $chartValues = [];
        for ($m = 1; $m <= 12; $m++) {
            $chartLabels[] = \Carbon\Carbon::create($year, $m, 1)->translatedFormat('M');
            $chartValues[] = round((float) ($monthly[$m]->total ?? 0), 2);
        }
        
        return view('history.index', compact('years', 'year', 'monthly', 'byCategory', 'yearTotal', 'yearCount', 'chartLabels', 'chartValues'));
    }

    public function export(Request $request): StreamedResponse
    {
        $user = $request->user();
        $year = $this->resolveYear($request, now()->year);

        $expenses = Expense::where('user_id', $user->id)
            ->whereYear('spent_at', $year)
            ->with(['category', 'subscription'])
            ->orderBy('spent_at')
            ->orderBy('id');

        return response()->streamDownload(function () use ($expenses) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [__('Data'), __('Kategoria'), __('Opis'), __('Kwota'), __('Subskrypcja')], ';', '"', '');

            foreach ($expenses->lazy() as $expense) {
                fputcsv($out, [
                    $expense->spent_at->format('Y-m-d'),
                    $expense->category?->name ?? __('Bez kategorii'),
                    $expense->note,
                    number_format((float) $expense->amount, 2, ',', ''),
                    $expense->subscription?->name,
                ], ';', '"', '');
            }

            fclose($out);
        }, "wydatki-{$year}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function resolveYear(Request $request, $default): int
    {
        $year = (int) $request->query('year', $default ?? now()->year);

        return ($year >= 2000 && $year <= 2100) ? $year : now()->year;
    }
}