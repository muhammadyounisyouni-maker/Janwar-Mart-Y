<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    private const MAX_LISTINGS = 3;

    public function index(Request $request)
    {
        $ids = $this->ids($request);
        $found = Listing::active()->whereIn('id', $ids)
            ->with(['images', 'category'])->get()->keyBy('id');
        $ids = $ids->filter(fn ($id) => $found->has($id))->values();
        $request->session()->put('compare', $ids->all());

        return view('pages.compare', ['list' => $ids->map(fn ($id) => $found->get($id))]);
    }

    public function toggle(Request $request, string $ref)
    {
        $listing = Listing::active()->findOrFail(Listing::idFromRef($ref));
        $ids = $this->ids($request);

        if ($ids->contains($listing->id)) {
            $ids = $ids->reject(fn ($id) => $id === $listing->id)->values();
            $message = __('Removed from comparison');
        } else {
            if ($ids->count() >= self::MAX_LISTINGS) {
                return back()->withErrors(['compare' => __('Compare up to three animals at a time.')]);
            }
            $ids->push($listing->id);
            $message = __('Added to comparison');
        }

        $request->session()->put('compare', $ids->all());
        return back()->with('ok', $message);
    }

    public function clear(Request $request)
    {
        $request->session()->forget('compare');
        return back()->with('ok', __('Comparison cleared'));
    }

    private function ids(Request $request)
    {
        return collect($request->session()->get('compare', []))
            ->map(fn ($id) => (int) $id)->filter(fn ($id) => $id > 0)->unique()->take(self::MAX_LISTINGS)->values();
    }
}
