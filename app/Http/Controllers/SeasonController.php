<?php

namespace App\Http\Controllers;

use App\Models\Season;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SeasonController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('season_view');

        $seasons = Season::withCount([
            'bookings',
            'clients',
            'packages',
            'hotelSales',
            'transactions',
            'expenseTransactions',
            'leads',
        ])
            ->orderByDesc('is_active')
            ->orderByDesc('gregorian_year')
            ->orderByDesc('id')
            ->get();

        $activeSeason = Season::active();
        $trashCount = Season::onlyTrashed()->count();

        return view('seasons.index', compact('seasons', 'activeSeason', 'trashCount'));
    }

    public function create()
    {
        $this->authorize('season_create');

        return view('seasons.create');
    }

    public function store(Request $request)
    {
        $this->authorize('season_create');

        $validated = $request->validate([
            'name'           => 'required|string|max:150',
            'code'           => 'nullable|string|max:50|unique:seasons,code',
            'hijri_year'     => 'nullable|string|max:20',
            'gregorian_year' => 'nullable|integer|min:2000|max:2100',
            'start_date'     => 'nullable|date',
            'end_date'       => 'nullable|date|after_or_equal:start_date',
            'description'    => 'nullable|string|max:1000',
            'is_active'      => 'nullable|boolean',
        ]);

        if (empty($validated['code'])) {
            $base = strtoupper(Str::slug($validated['name'], '-'));
            $code = Str::limit($base, 40, '');
            $i = 1;
            while (Season::withTrashed()->where('code', $code)->exists()) {
                $code = Str::limit($base, 36, '') . '-' . $i++;
            }
            $validated['code'] = $code;
        }

        $activateNow = $request->boolean('is_active') || Season::count() === 0;
        $validated['is_active'] = false;
        $validated['created_by'] = Auth::id();

        $season = Season::create($validated);

        if ($activateNow) {
            $season->activate();
        }

        if (function_exists('logUserActivity')) {
            logUserActivity(
                'Season Created',
                "Season '{$season->name}' created" . ($activateNow ? ' and set active.' : '.'),
                $season->id,
                'Season'
            );
        }

        return redirect()
            ->route('season.index')
            ->with('success', "Season '{$season->name}' created successfully" . ($activateNow ? ' and is now ACTIVE!' : '.'));
    }

    public function edit($id)
    {
        $this->authorize('season_edit');

        $season = Season::findOrFail($id);

        return view('seasons.edit', compact('season'));
    }

    public function update(Request $request, $id)
    {
        $this->authorize('season_edit');

        $season = Season::findOrFail($id);

        $validated = $request->validate([
            'name'           => 'required|string|max:150',
            'code'           => ['nullable', 'string', 'max:50', Rule::unique('seasons', 'code')->ignore($season->id)],
            'hijri_year'     => 'nullable|string|max:20',
            'gregorian_year' => 'nullable|integer|min:2000|max:2100',
            'start_date'     => 'nullable|date',
            'end_date'       => 'nullable|date|after_or_equal:start_date',
            'description'    => 'nullable|string|max:1000',
        ]);

        $season->update($validated);
        Season::clearCache();

        if (function_exists('logUserActivity')) {
            logUserActivity('Season Updated', "Season '{$season->name}' updated.", $season->id, 'Season');
        }

        return redirect()
            ->route('season.index')
            ->with('success', "Season '{$season->name}' updated successfully.");
    }

    public function activate($id)
    {
        $this->authorize('season_activate');

        $season = Season::findOrFail($id);
        $season->activate();
        session()->forget('dashboard_year');

        if (function_exists('logUserActivity')) {
            logUserActivity('Season Activated', "Active season switched to '{$season->name}'.", $season->id, 'Season');
        }

        return redirect()->back()->with(
            'success',
            "Active season switched to '{$season->name}'. Now all data and new records are strictly isolated to this season."
        );
    }

    public function destroy($id)
    {
        $this->authorize('season_trash');

        $season = Season::findOrFail($id);

        if ($season->is_active) {
            return redirect()
                ->route('season.index')
                ->with('error', 'Cannot delete the currently active season. Please activate another season first.');
        }

        $name = $season->name;
        $season->delete();
        Season::clearCache();

        if (function_exists('logUserActivity')) {
            logUserActivity('Season Deleted', "Season '{$name}' moved to trash.", $id, 'Season');
        }

        return redirect()
            ->route('season.index')
            ->with('success', "Season '{$name}' moved to trash.");
    }

    public function trash()
    {
        $this->authorize('season_trash');

        $seasons = Season::onlyTrashed()->latest()->get();

        return view('seasons.trash', compact('seasons'));
    }

    public function restore($id)
    {
        $this->authorize('season_trash');

        $season = Season::onlyTrashed()->findOrFail($id);
        $season->restore();

        if (function_exists('logUserActivity')) {
            logUserActivity('Season Restored', "Season '{$season->name}' restored.", $season->id, 'Season');
        }

        return redirect()
            ->route('season.trash')
            ->with('success', "Season '{$season->name}' restored successfully.");
    }
}
