<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function show(Request $request, User $seller)
    {
        abort_unless($seller->listings()->active()->exists(), 404);
        $list = $seller->listings()->active()->with(['images', 'category'])
            ->latest('created_at')->paginate(12)->withQueryString();
        $favIds = $request->user()?->favorites()->pluck('listings.id')->all() ?? [];

        return view('pages.seller', compact('seller', 'list', 'favIds'));
    }
}
