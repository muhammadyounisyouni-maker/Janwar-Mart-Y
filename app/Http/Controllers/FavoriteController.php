<?php
namespace App\Http\Controllers;

use App\Models\Listing;

class FavoriteController extends Controller
{
    public function index()
    {
        $list = auth()->user()->favorites()->where('listings.status', 'active')->with(['images', 'category'])->paginate(24);
        return view('pages.favorites', ['list' => $list, 'favIds' => $list->getCollection()->pluck('id')->all()]);
    }
    public function toggle(string $ref)
    {
        $l = Listing::active()->findOrFail(Listing::idFromRef($ref));
        auth()->user()->favorites()->toggle($l->id);
        return back();
    }
}
