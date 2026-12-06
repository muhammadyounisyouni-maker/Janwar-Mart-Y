<?php

namespace App\Http\Controllers;

use App\Models\{Conversation, Listing, SellerMessage, UserNotification};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InboxController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $items = Conversation::where(fn ($query) => $query->where('buyer_id', $userId)->orWhere('seller_id', $userId))
            ->with(['listing.images', 'buyer', 'seller', 'latestMessage.sender'])
            ->withCount(['messages as unread_messages_count' => fn ($query) => $query->whereNull('read_at')->where('sender_id', '!=', $userId)])
            ->orderByDesc('last_message_at')->paginate(20);

        return view('pages.inbox', ['items' => $items, 'userId' => $userId]);
    }

    public function show(Request $request, Conversation $conversation)
    {
        abort_unless($conversation->includesUser($request->user()->id), 404);
        $conversation->load(['listing.images', 'buyer', 'seller']);
        $conversation->messages()->where('sender_id', '!=', $request->user()->id)->whereNull('read_at')->update(['read_at' => now()]);
        $request->user()->userNotifications()->where('target_url', '/inbox/'.$conversation->id)->update(['is_read' => true]);
        $messages = $conversation->messages()->with('sender')->latest('id')->limit(100)->get()->reverse()->values();

        return view('pages.inbox-thread', compact('conversation', 'messages'));
    }

    public function start(Request $request, string $ref)
    {
        $listing = Listing::active()->with('owner')->findOrFail(Listing::idFromRef($ref));
        abort_unless($listing->owner_id !== $request->user()->id, 404);
        $data = $request->validate(['message' => 'required|string|min:1|max:2000']);

        try {
            $conversation = Conversation::firstOrCreate(
                ['listing_id' => $listing->id, 'buyer_id' => $request->user()->id],
                ['seller_id' => $listing->owner_id]
            );
        } catch (QueryException $e) {
            $conversation = Conversation::where('listing_id', $listing->id)
                ->where('buyer_id', $request->user()->id)->first();
            if (!$conversation) throw $e;
        }

        $this->send($conversation, $request->user()->id, $data['message']);
        return redirect('/inbox/'.$conversation->id)->with('ok', __('Message sent'));
    }

    public function reply(Request $request, Conversation $conversation)
    {
        abort_unless($conversation->includesUser($request->user()->id), 404);
        $data = $request->validate(['message' => 'required|string|min:1|max:2000']);
        $this->send($conversation, $request->user()->id, $data['message']);

        return redirect('/inbox/'.$conversation->id)->with('ok', __('Message sent'));
    }

    private function send(Conversation $conversation, int $senderId, string $body): void
    {
        $receiverId = (int) $conversation->buyer_id === $senderId ? (int) $conversation->seller_id : (int) $conversation->buyer_id;
        abort_unless((int) $conversation->buyer_id === $senderId || (int) $conversation->seller_id === $senderId, 404);

        DB::transaction(function () use ($conversation, $senderId, $receiverId, $body) {
            $message = $conversation->messages()->create(['sender_id' => $senderId, 'body' => trim($body)]);
            $conversation->update(['last_message_at' => $message->created_at]);
            UserNotification::notify($receiverId, $senderId, 'message', __('New message about').' '.$conversation->listing()->value('title'), '/inbox/'.$conversation->id);
        });
    }
}
