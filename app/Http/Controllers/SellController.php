<?php 
namespace App\Http\Controllers;
use App\Http\Requests\ListingRequest;
use App\Http\Requests\ListingUpdateRequest;
use App\Models\{AdminNotification, Category, Listing};
use App\Services\ImageService;
use Illuminate\Support\Facades\{DB, Storage};

class SellController extends Controller
{
    public function form()
    {
        return view('pages.sell', [
            'cats' => Category::all()
        ]);
    }

    public function store(ListingRequest $r, ImageService $img)
    {
        $u = $r->user();
        // Check seller's advertisement limit
        $used = $u->listings()
            ->whereIn('status', ['active', 'pending'])
            ->count();

        if ($used >= $u->adLimit()) {
            return back()
                ->withInput()
                ->withErrors([
                    'plan' => __('Plan limit reached. Upgrade your plan to post more ads.')
                ]);
        }

        // Upload animal photos
        $paths = [];

        foreach ($r->file('photos', []) as $f) {
            if ($p = $img->storePublic($f)) {
                $paths[] = $p;
            }
        }

        if (!$paths) {
            return back()
                ->withInput()
                ->withErrors([
                    'photos' => __('Add at least one valid photo (JPG, PNG or WebP, max 3 MB)')
                ]);
        }

        $d = $r->validated();

        try {
            $l = DB::transaction(function () use ($d, $paths, $u) {
                $l = Listing::create([
                    'title' => $d['title'] ?? null,
                    'category_id' => Category::where('key', $d['category'])->value('id'),
                    'price' => $d['price'],
                    'city' => $d['city'],
                    'age' => $d['age'] ?? null,
                    'breed' => $d['breed'] ?? null,
                    'weight' => $d['weight'] ?? null,
                    'descr' => $d['descr'] ?? null,
                    // New ads publish after validation; verification remains a separate review.
                    'status' => 'active',
                    'verified' => false,
                    'owner_id' => $u->id,
                    'contact' => \App\Services\OtpService::normalize($d['contact']),
                ]);

                foreach ($paths as $i => $p) {
                    $l->images()->create(['path' => $p, 'position' => $i]);
                }

                AdminNotification::notify(
                    '🐄',
                    "New ad {$l->ref} from user {$u->name} was published",
                    $l->id
                );

                return $l;
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($paths);
            report($e);

            return back()->withInput()->withErrors([
                'listing' => __('Your ad could not be published. Please try again.'),
            ]);
        }

        return redirect('/my-ads')->with(
            'ok',
            __('Your ad is live.') . ' ' . $l->ref
        );
    }

    public function mine()
    {
        $list = auth()->user()
            ->listings()
            ->where('status', '!=', 'removed')
            ->with(['images', 'category'])
            ->latest('id')
            ->paginate(20);

        return view('pages.mine', [
            'list' => $list
        ]);
    }

    public function edit(string $ref)
    {
        $listing = auth()->user()->listings()
            ->whereIn('status', ['pending', 'active', 'rejected'])
            ->with(['images', 'category'])
            ->findOrFail(Listing::idFromRef($ref));

        return view('pages.edit-listing', ['l' => $listing, 'cats' => Category::all()]);
    }

    public function update(ListingUpdateRequest $request, string $ref, ImageService $images)
    {
        $listing = $request->user()->listings()
            ->whereIn('status', ['pending', 'active', 'rejected'])
            ->with('images')
            ->findOrFail(Listing::idFromRef($ref));
        $data = $request->validated();
        $newPaths = [];

        if (!$request->hasFile('photos') && $listing->images->isEmpty()) {
            return back()->withInput()->withErrors(['photos' => __('Add at least one photo before saving this listing.')]);
        }

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $images->storePublic($photo);
                if (!$path) {
                    Storage::disk('public')->delete($newPaths);
                    return back()->withInput()->withErrors(['photos' => __('Add valid JPG, PNG or WebP photos under 3 MB each.')]);
                }
                $newPaths[] = $path;
            }
        }

        $oldPaths = $request->hasFile('photos') ? $listing->images->pluck('path')->all() : [];

        try {
            DB::transaction(function () use ($listing, $data, $newPaths, $request) {
                $listing->update([
                    'title' => $data['title'] ?? null,
                    'category_id' => Category::where('key', $data['category'])->value('id'),
                    'price' => $data['price'],
                    'city' => $data['city'],
                    'age' => $data['age'] ?? null,
                    'breed' => $data['breed'] ?? null,
                    'weight' => $data['weight'] ?? null,
                    'descr' => $data['descr'] ?? null,
                    'contact' => \App\Services\OtpService::normalize($data['contact']),
                ]);

                if ($request->hasFile('photos')) {
                    $listing->images()->delete();
                    foreach ($newPaths as $position => $path) {
                        $listing->images()->create(['path' => $path, 'position' => $position]);
                    }
                }

                AdminNotification::notify('✏', "Seller updated ad {$listing->ref}", $listing->id);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($newPaths);
            report($e);
            return back()->withInput()->withErrors(['listing' => __('Your ad could not be saved. Please try again.')]);
        }

        if ($oldPaths) Storage::disk('public')->delete($oldPaths);

        return redirect('/my-ads')->with('ok', __('Ad details saved'));
    }

    public function destroy(string $ref)
    {
        $l = auth()->user()
            ->listings()
            ->whereIn('status', ['pending', 'active', 'rejected'])
            ->findOrFail(Listing::idFromRef($ref));

        $l->update([
            'status' => 'removed'
        ]);

        return back()->with('ok', __('Ad removed'));
    }
}
