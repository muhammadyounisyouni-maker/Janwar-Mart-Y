<?php
namespace Tests\Feature;

use App\Models\{AdReport, AdminNotification, Category, ContactMessage, Conversation, Doctor, Listing, Order, PlanPayment, SellerMessage, Setting, User};
use App\Services\PlanPaymentService;
use App\Services\Payments\VerifiedGatewayPayment;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{DB, Storage};
use Tests\TestCase;

class JanwarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CategorySeeder::class);
        Setting::put('pay_accounts', ['jazz' => ['title' => 'JM', 'no' => '03000000000'], 'easy' => ['title' => '', 'no' => ''], 'bank' => ['bank' => '', 'title' => '', 'iban' => ''], 'cod' => true]);
    }

    private function user(string $role = 'buyer', string $phone = '03001111111', string $plan = 'basic'): User
    {
        return User::create(['name' => 'T '.$role, 'phone' => $phone, 'password' => 'secret1', 'role' => $role, 'plan' => $plan]);
    }

    private function actingAsFresh(User $user): static
    {
        session()->flush();

        return $this->actingAs($user->fresh());
    }
    private function ad(User $owner, string $status = 'active', int $price = 100000): Listing
    {
        return Listing::create(['category_id' => Category::first()->id, 'price' => $price, 'city' => 'lhr', 'status' => $status, 'verified' => true, 'owner_id' => $owner->id, 'contact' => $owner->phone, 'approved_at' => now()]);
    }

    public function test_public_pages_open(): void
    {
        foreach (['/', '/animals', '/doctors', '/help', '/plans', '/contact', '/login', '/register', '/cart', '/password/reset'] as $u) {
            $response = $this->get($u);
            if (!$response->isOk()) fwrite(STDERR, "\nPUBLIC ROUTE {$u}: {$response->status()} location=".$response->headers->get('Location')."\n");
            $this->assertSame(200, $response->status(), "Public route failed: {$u}");
        }
        $this->assertFileExists(public_path('manifest.webmanifest'));
    }

    public function test_plural_admin_path_redirects_to_admin_panel(): void
    {
        $this->get('/admins')->assertRedirect('/admin');
    }

    public function test_sitemap_and_robots_only_advertise_public_marketplace_content(): void
    {
        $seller = $this->user('seller', '03002222222');
        $active = $this->ad($seller);
        $pending = $this->ad($seller, 'pending');

        $this->get('/robots.txt')->assertOk()->assertSee('/sitemap.xml');
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('/animals/'.$active->ref)->assertDontSee('/animals/'.$pending->ref);
        $this->get('/')->assertSee('rel="canonical"', false)->assertSee('property="og:title"', false);
    }

    public function test_only_active_ads_are_public(): void
    {
        $s = $this->user('seller', '03002222222');
        $a = $this->ad($s); $p = $this->ad($s, 'pending');
        $this->get('/animals')->assertSee($a->ref)->assertDontSee($p->ref);
        $this->get('/animals/'.$p->ref)->assertNotFound();
        $this->getJson('/api/v1/listings')->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_signup_needs_a_valid_otp_then_login_works(): void
    {
        $this->postJson('/otp/send', ['phone' => '03005550001', 'purpose' => 'signup'])->assertOk();
        $row = DB::table('otps')->first();
        $this->post('/register', ['name' => 'Ali', 'phone' => '03005550001', 'password' => 'Strong1!Pass', 'role' => 'buyer', 'otp' => '000000'])->assertSessionHasErrors('otp');
        DB::table('otps')->update(['code_hash' => hash_hmac('sha256', '03005550001|123456', config('app.key'))]);
        $this->post('/register', ['name' => 'Ali', 'phone' => '03005550001', 'password' => 'Strong1!Pass', 'role' => 'buyer', 'otp' => '123456'])->assertRedirect('/');
        $this->assertDatabaseHas('users', ['phone' => '03005550001']);
        $this->assertDatabaseHas('login_events', ['event' => 'signup']);
        $this->post('/logout');
        $this->post('/login', ['login' => '03005550001', 'password' => 'wrong'])->assertSessionHasErrors('login');
        $this->post('/login', ['login' => '0300 5550001', 'password' => 'Strong1!Pass'])->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_signup_rejects_short_passwords(): void
    {
        $this->post('/register', [
            'name' => 'Ali', 'phone' => '03005550002', 'password' => 'short1', 'role' => 'buyer', 'otp' => '123456',
        ])->assertSessionHasErrors('password');
    }

    public function test_old_python_password_works_and_is_upgraded(): void
    {
        $u = User::create(['name' => 'Old', 'phone' => '03009990000', 'password' => 'x-unused', 'legacy_pw' => trim(file_get_contents(__DIR__.'/legacy_hash.txt'))]);
        $this->post('/login', ['login' => '03009990000', 'password' => 'bad'])->assertSessionHasErrors('login');
        $this->post('/login', ['login' => '03009990000', 'password' => 'demo123'])->assertRedirect('/');
        $this->assertNull($u->fresh()->legacy_pw);
        $this->post('/logout');
        $this->post('/login', ['login' => '03009990000', 'password' => 'demo123'])->assertRedirect('/');
    }

    public function test_blocked_user_cannot_log_in(): void
    {
        $u = $this->user(); $u->update(['status' => 'blocked']);
        $this->post('/login', ['login' => $u->phone, 'password' => 'secret1'])->assertSessionHasErrors('login');
    }

    public function test_seller_can_post_ad_without_identity_verification(): void
    {
        Storage::fake('public');
        $s = $this->user('seller', '03002222222');
        $data = fn () => ['category' => 'cow', 'price' => 150000, 'city' => 'lhr', 'contact' => '03002222222', 'consent' => 1, 'photos' => [UploadedFile::fake()->createWithContent('a.jpg', file_get_contents(public_path('img/img2.jpg')))]];
        $this->actingAsFresh($s)->get('/sell')->assertOk();
        for ($i = 0; $i < 3; $i++) $this->actingAs($s)->post('/sell', $data())->assertRedirect('/my-ads');
        $this->assertSame(3, Listing::where('status', 'active')->count());
        $this->assertSame(0, Listing::where('verified', true)->count());
        $this->assertDatabaseCount('admin_notifications', 3);
        $this->assertNotNull(\App\Models\AdminNotification::first()->listing_id);
        $this->actingAs($s)->post('/sell', $data())->assertSessionHasErrors('plan');
        $this->actingAs($s)->post('/sell', ['category' => 'cow', 'price' => 1, 'city' => 'lhr', 'contact' => '03002222222', 'consent' => 1])->assertSessionHasErrors('photos');
    }

    public function test_listing_accepts_alipur_and_rejects_removed_cities(): void
    {
        Storage::fake('public');
        $seller = $this->user('seller', '03002222223');
        $listingData = fn (string $city) => [
            'category' => 'cow',
            'price' => 150000,
            'city' => $city,
            'contact' => $seller->phone,
            'consent' => 1,
            'photos' => [UploadedFile::fake()->createWithContent('a.jpg', file_get_contents(public_path('img/img2.jpg')))],
        ];

        $this->actingAs($seller)->post('/sell', $listingData('alp'))->assertRedirect('/my-ads');
        $this->actingAs($seller)->post('/sell', $listingData('dsk'))->assertSessionHasErrors('city');

        $this->assertDatabaseHas('listings', ['owner_id' => $seller->id, 'city' => 'alp']);
    }

    public function test_full_cod_order_flow(): void
    {
        $seller = $this->user('seller', '03002222222'); $buyer = $this->user('buyer', '03003333333');
        $admin = $this->user('admin', '03000000000');
        $ad = $this->ad($seller);
        $this->actingAsFresh($buyer)->post('/cart/'.$ad->ref)->assertSessionHas('ok');
        $this->actingAs($buyer)->post('/checkout', ['name' => 'B', 'phone' => '03003333333', 'pay_method' => 'cod'])->assertRedirect('/orders');
        $o = Order::first();
        $this->assertSame('cod', $o->pay_status); $this->assertSame('reserved', $ad->fresh()->status);
        $unpaidAttempt = $this->actingAsFresh($admin)->post("/admin/orders/{$o->id}/complete");
        $unpaidAttempt->assertSessionHasErrors('order');   // payment not confirmed yet
        $this->actingAs($admin)->post("/admin/orders/{$o->id}/paid");
        $this->actingAs($admin)->post("/admin/orders/{$o->id}/complete");
        $this->assertSame('sold', $ad->fresh()->status); $this->assertSame('completed', $o->fresh()->status);
        $this->actingAsFresh($buyer)->get('/payments')->assertOk()->assertSee($o->ref);
        $this->get("/orders/{$o->id}/invoice")->assertOk()->assertSee($o->ref)->assertSee('B');
        $this->actingAsFresh($seller)->get("/orders/{$o->id}/invoice")->assertNotFound();
        $this->actingAsFresh($buyer)->post("/orders/{$o->id}/dispute", ['reason' => 'animal was not as described'])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('disputes', 1);
    }

    public function test_cannot_buy_own_animal_or_use_unavailable_method(): void
    {
        $seller = $this->user('seller', '03002222222'); $ad = $this->ad($seller);
        $this->actingAs($seller)->post('/cart/'.$ad->ref)->assertSessionHasErrors('cart');
        $buyer = $this->user('buyer', '03003333333');
        $this->actingAs($buyer)->post('/cart/'.$ad->ref);
        $this->actingAs($buyer)->post('/checkout', ['name' => 'B', 'phone' => '03003333333', 'pay_method' => 'easy'])->assertSessionHasErrors('order');
    }

    public function test_buyer_can_checkout_without_identity_verification(): void
    {
        $seller = $this->user('seller', '03002222222');
        $buyer = $this->user('buyer', '03003333333');
        $ad = $this->ad($seller);

        $this->actingAsFresh($buyer)->post('/cart/'.$ad->ref)->assertSessionHas('ok');
        $this->get('/checkout')->assertOk();
        $this->post('/checkout', ['name' => 'B', 'phone' => $buyer->phone, 'pay_method' => 'cod'])
            ->assertRedirect('/orders');
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_cancel_returns_animal_to_sale(): void
    {
        $seller = $this->user('seller', '03002222222'); $buyer = $this->user('buyer', '03003333333'); $admin = $this->user('admin', '03000000000');
        $ad = $this->ad($seller);
        $this->actingAs($buyer)->post('/cart/'.$ad->ref);
        $this->actingAs($buyer)->post('/checkout', ['name' => 'B', 'phone' => '03003333333', 'pay_method' => 'jazz', 'pay_tid' => 'TX1']);
        $o = Order::first(); $this->assertSame('submitted', $o->pay_status);
        $this->actingAsFresh($admin)->post("/admin/orders/{$o->id}/cancel");
        $this->assertSame('active', $ad->fresh()->status); $this->assertSame('refund', $o->fresh()->pay_status);
    }

    public function test_admin_area_is_admins_only(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $u = $this->user();
        foreach (['/admin', '/admin/tab/users', '/admin/tab/ads'] as $url) $this->actingAs($u)->get($url)->assertForbidden();
        $this->actingAs($u)->post('/admin/payments')->assertForbidden();
        $admin = $this->user('admin', '03000000000');
        session()->flush();
        foreach (array_keys(\App\Http\Controllers\Admin\DashboardController::TABS) as $t) {
            $tabResponse = $this->actingAs($admin)->get($t === 'overview' ? '/admin' : "/admin/tab/$t");
            $tabResponse->assertOk("Admin tab failed: {$t}");
        }
    }

    public function test_two_factor_views_and_admin_support_actions_work(): void
    {
        $u = $this->user('buyer', '03003333333');
        $this->actingAs($u)->get('/two-factor/setup')->assertOk();
        $this->post('/logout');
        $this->withSession(['2fa' => ['id' => $u->id, 'at' => time(), 'remember' => false]])
            ->get('/two-factor')->assertOk();

        $seller = $this->user('seller', '03002222222');
        $ad = $this->ad($seller);
        $message = ContactMessage::create(['type' => 'other', 'message' => 'Please review this issue', 'phone' => $u->phone]);
        $report = AdReport::create(['listing_id' => $ad->id, 'user_id' => $u->id, 'reason' => 'Needs review']);
        $notification = AdminNotification::create(['icon' => '🐄', 'text' => 'New animal listing', 'listing_id' => $ad->id, 'created_at' => now()]);
        $admin = $this->user('admin', '03000000000');

        $this->actingAs($admin)->post("/admin/messages/{$message->id}/resolve")->assertSessionHas('ok');
        $this->assertDatabaseHas('contact_messages', ['id' => $message->id, 'status' => 'resolved']);
        $this->post("/admin/reports/{$report->id}/resolve")->assertSessionHas('ok');
        $this->assertDatabaseHas('ad_reports', ['id' => $report->id, 'status' => 'resolved']);
        $this->get("/admin/notifications/{$notification->id}")->assertOk()->assertSee($ad->ref);
        $this->post('/admin/notifications/read')->assertSessionHas('ok');
        $this->assertDatabaseHas('admin_notifications', ['id' => $notification->id, 'is_read' => true]);
    }

    public function test_admin_approves_ad_which_then_appears_publicly(): void
    {
        $s = $this->user('seller', '03002222222'); $admin = $this->user('admin', '03000000000');
        $ad = $this->ad($s, 'pending');
        $this->actingAs($admin)->post("/admin/listings/{$ad->id}/approve");
        $this->assertSame('active', $ad->fresh()->status);
        $this->get('/')->assertSee($ad->ref);
    }

    public function test_identity_verification_route_is_removed(): void
    {
        $seller = $this->user('seller', '03002222222');
        $this->actingAs($seller)->get('/seller/verification')->assertNotFound();
        $this->actingAs($seller)->post('/seller/verification')->assertNotFound();
    }

    public function test_sellers_can_edit_only_their_manageable_listings(): void
    {
        Storage::fake('public');
        $seller = $this->user('seller', '03002222222');
        $ad = $this->ad($seller);
        Storage::disk('public')->put('listings/existing.jpg', 'photo');
        $ad->images()->create(['path' => 'listings/existing.jpg', 'position' => 0]);

        $this->actingAs($seller)->get("/my-ads/{$ad->ref}/edit")->assertOk()->assertSee($ad->ref);
        $this->put("/my-ads/{$ad->ref}", [
            'category' => 'cow', 'price' => 180000, 'city' => 'mul', 'contact' => $seller->phone, 'consent' => 1,
            'title' => 'Updated cow listing', 'breed' => 'Sahiwal',
        ])->assertRedirect('/my-ads');
        $this->assertDatabaseHas('listings', ['id' => $ad->id, 'title' => 'Updated cow listing', 'price' => 180000, 'city' => 'mul', 'status' => 'active']);
        $this->assertDatabaseHas('listing_images', ['listing_id' => $ad->id, 'path' => 'listings/existing.jpg']);

        $buyer = $this->user('buyer', '03003333333');
        session()->flush();
        $this->actingAsFresh($buyer)->get("/my-ads/{$ad->ref}/edit")->assertNotFound();
        $this->put("/my-ads/{$ad->ref}", [
            'category' => 'cow', 'price' => 1, 'city' => 'lhr', 'contact' => $buyer->phone, 'consent' => 1,
        ])->assertNotFound();
    }

    public function test_public_seller_profile_only_shows_active_ads(): void
    {
        $seller = $this->user('seller', '03002222222');
        $active = $this->ad($seller);
        $pending = $this->ad($seller, 'pending');

        $this->get('/sellers/'.$seller->id)->assertOk()->assertSee($seller->name)
            ->assertSee($active->ref)->assertDontSee($pending->ref);
        $withoutListings = $this->user('seller', '03004444444');
        $this->get('/sellers/'.$withoutListings->id)->assertNotFound();
    }

    public function test_comparison_is_session_based_public_only_and_limited_to_three(): void
    {
        $seller = $this->user('seller', '03002222222');
        $ads = [
            $this->ad($seller), $this->ad($seller), $this->ad($seller), $this->ad($seller),
        ];
        $pending = $this->ad($seller, 'pending');

        $this->post('/compare/'.$ads[0]->ref)->assertSessionHas('compare');
        $this->post('/compare/'.$ads[1]->ref);
        $this->post('/compare/'.$ads[2]->ref);
        $this->post('/compare/'.$ads[3]->ref)->assertSessionHasErrors('compare');
        $this->post('/compare/'.$pending->ref)->assertNotFound();
        $response = $this->get('/compare')->assertOk()->assertSee($ads[0]->ref)->assertSee($ads[2]->ref);
        $response->assertDontSee($ads[3]->ref)->assertDontSee($pending->ref);
        $this->post('/compare/clear')->assertSessionMissing('compare');
    }

    public function test_buyer_seller_messages_are_private_and_create_user_notifications(): void
    {
        $seller = $this->user('seller', '03002222222');
        $buyer = $this->user('buyer', '03003333333');
        $ad = $this->ad($seller);

        $this->actingAs($buyer)->post("/animals/{$ad->ref}/messages", ['message' => 'Is this animal still available?'])
            ->assertRedirect('/inbox/1');
        $conversation = Conversation::firstOrFail();
        $this->assertDatabaseHas('seller_messages', ['conversation_id' => $conversation->id, 'sender_id' => $buyer->id]);
        $this->assertDatabaseHas('user_notifications', ['user_id' => $seller->id, 'type' => 'message', 'target_url' => '/inbox/'.$conversation->id]);

        session()->flush();
        $this->actingAs($seller)->get('/inbox')->assertOk()->assertSee($buyer->name);
        $this->get('/inbox/'.$conversation->id)->assertOk()->assertSee('Is this animal still available?');
        $this->assertNotNull(SellerMessage::where('conversation_id', $conversation->id)->first()->read_at);
        $this->post('/inbox/'.$conversation->id, ['message' => 'Yes, it is available.'])->assertRedirect('/inbox/'.$conversation->id);
        $this->assertDatabaseHas('user_notifications', ['user_id' => $buyer->id, 'type' => 'message']);

        session()->flush();
        $this->actingAs($buyer)->get('/notifications')->assertOk()->assertSee(__('New message about'));
        session()->flush();
        $this->actingAs($seller)->post("/animals/{$ad->ref}/messages", ['message' => 'I am the seller'])->assertNotFound();
        session()->flush();
        $other = $this->user('buyer', '03005555555');
        $this->actingAs($other)->get('/inbox/'.$conversation->id)->assertNotFound();
    }

    public function test_plan_payment_settlement_is_verified_idempotent_and_expires(): void
    {
        $seller = $this->user('seller', '03002222222');
        $payment = PlanPayment::create([
            'user_id' => $seller->id, 'plan' => 'silver', 'payment_method' => 'jazzcash', 'provider' => 'sandbox-test',
            'idempotency_key' => (string) \Illuminate\Support\Str::uuid(), 'amount' => 1500, 'currency' => 'PKR', 'status' => 'pending',
        ]);
        $confirmation = new VerifiedGatewayPayment('sandbox-test', 'TX-SANDBOX-1', 1500, 'PKR', 'paid');
        $service = app(PlanPaymentService::class);

        $this->assertTrue($service->settle($payment, $confirmation));
        $this->assertSame('silver', $seller->fresh()->effectivePlan());
        $this->assertTrue($seller->fresh()->plan_expires_at->isFuture());
        $seller->fresh()->forceFill(['plan_expires_at' => now()->subMinute()])->save();
        $this->assertSame('basic', $seller->fresh()->effectivePlan());
        $this->assertFalse($service->settle($payment->fresh(), $confirmation));
        $this->assertDatabaseHas('plan_payments', ['id' => $payment->id, 'status' => 'paid', 'provider_reference' => 'TX-SANDBOX-1']);
        $this->assertDatabaseCount('user_notifications', 1);
        $this->actingAs($seller)->get('/payments')->assertOk()->assertSee('TX-SANDBOX-1');
        $this->get('/payments/'.$payment->id.'/invoice')->assertOk()->assertSee('JM-PLAN-'.$payment->id);

        $other = $this->user('seller', '03004444444');
        $invalid = PlanPayment::create([
            'user_id' => $other->id, 'plan' => 'gold', 'payment_method' => 'card', 'provider' => 'sandbox-test',
            'idempotency_key' => (string) \Illuminate\Support\Str::uuid(), 'amount' => 3000, 'currency' => 'PKR', 'status' => 'pending',
        ]);
        try {
            $service->settle($invalid, new VerifiedGatewayPayment('sandbox-test', 'TX-SANDBOX-2', 1, 'PKR', 'paid'));
            $this->fail('Mismatched amounts must not activate a plan.');
        } catch (\DomainException) {
            $this->assertSame('basic', $other->fresh()->effectivePlan());
            $this->assertDatabaseHas('plan_payments', ['id' => $invalid->id, 'status' => 'pending']);
        }
        session()->flush();
        $this->actingAs($other)->get('/payments/'.$payment->id.'/invoice')->assertNotFound();
    }

    public function test_manual_plan_payment_requires_admin_approval(): void
    {
        config(['payments.provider' => null, 'payments.merchant_id' => null, 'payments.api_key' => null, 'payments.api_secret' => null, 'payments.webhook_secret' => null, 'payments.sandbox_verified' => false]);
        $seller = $this->user('seller', '03002222222');
        $admin = $this->user('admin', '03000000000');
        $reference = 'TX-PLAN-1001';

        $this->actingAs($seller)->get('/plans/checkout?plan=silver')->assertOk()
            ->assertSee('03000000000')
            ->assertSee(__('Transaction ID / reference'))
            ->assertDontSee('disabled', false);
        $this->post('/plans/checkout', [
            'plan' => 'silver',
            'payment_method' => 'jazzcash',
            'transaction_id' => $reference,
            'idempotency_key' => (string) \Illuminate\Support\Str::uuid(),
        ])->assertRedirect(route('payments'));

        $payment = PlanPayment::firstOrFail();
        $this->assertSame('manual', $payment->provider);
        $this->assertSame('pending', $payment->status);
        $this->assertSame('basic', $seller->fresh()->effectivePlan());
        $this->actingAsFresh($seller)->get('/payments')->assertOk()->assertSee($reference);
        $this->actingAsFresh($admin)->get('/admin/tab/payments')->assertOk()
            ->assertSee('Manual plan payments awaiting verification')->assertSee($reference);

        $duplicateUser = $this->user('seller', '03003333333');
        $duplicateResponse = $this->actingAsFresh($duplicateUser)->post('/plans/checkout', [
            'plan' => 'silver',
            'payment_method' => 'jazzcash',
            'transaction_id' => $reference,
            'idempotency_key' => (string) \Illuminate\Support\Str::uuid(),
        ]);
        $duplicateResponse->assertSessionHasErrors('payment');
        $this->assertDatabaseCount('plan_payments', 1);

        $this->actingAsFresh($admin)->from('/admin/tab/payments')->post("/admin/plan-payments/{$payment->id}/approve")->assertRedirect('/admin/tab/payments');
        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertSame($admin->id, $payment->fresh()->reviewer_id);
        $this->assertSame('silver', $seller->fresh()->effectivePlan());
        $this->assertTrue($seller->fresh()->plan_expires_at->isFuture());

        $rejectedUser = $this->user('seller', '03004444444');
        $this->actingAsFresh($rejectedUser)->post('/plans/checkout', [
            'plan' => 'gold',
            'payment_method' => 'jazzcash',
            'transaction_id' => 'TX-PLAN-1002',
            'idempotency_key' => (string) \Illuminate\Support\Str::uuid(),
        ])->assertRedirect(route('payments'));
        $rejectedPayment = PlanPayment::where('provider_reference', 'TX-PLAN-1002')->firstOrFail();
        $this->actingAsFresh($admin)->from('/admin/tab/payments')->post("/admin/plan-payments/{$rejectedPayment->id}/reject", ['note' => 'Transfer not found'])
            ->assertRedirect('/admin/tab/payments');
        $this->assertSame('rejected', $rejectedPayment->fresh()->status);
        $this->assertSame('basic', $rejectedUser->fresh()->effectivePlan());
        $this->actingAsFresh($admin)->post("/admin/plan-payments/{$rejectedPayment->id}/approve")
            ->assertSessionHasErrors('payment');
    }

    public function test_doctor_flow_and_private_documents(): void
    {
        Storage::fake('public'); Storage::fake('private');
        $d = $this->user('doctor', '03004444444'); $admin = $this->user('admin', '03000000000'); $owner = $this->user('buyer', '03005555555');
        $payload = ['name' => 'Dr X', 'phone' => '03004444444', 'qual' => 'DVM', 'uni' => 'UVAS', 'reg' => 'R-1', 'exp' => 5, 'clinic' => 'C', 'city' => 'lhr', 'consent' => 1,
            'cert' => UploadedFile::fake()->create('c.pdf', 100, 'application/pdf'), 'lic' => UploadedFile::fake()->create('l.pdf', 100, 'application/pdf')];
        $this->actingAs($d)->post('/doctor/register', $payload)->assertRedirect('/doctor/dashboard');
        $doc = Doctor::first(); $this->assertSame('pending', $doc->status);
        $this->assertDatabaseHas('admin_notifications', [
            'text' => "New doctor registration: Dr X ({$doc->ref}) waiting for verification",
        ]);
        $this->actingAsFresh($d)->get('/doctor/dashboard')->assertOk()
            ->assertSee(__('Verification status'))->assertSee(__('ds_pending'))
            ->assertSee(__('Degree certificate'))->assertSee(__('Verification progress'));
        $this->get('/doctors')->assertDontSee('Dr X');
        $this->actingAsFresh($d)->post("/admin/doctors/{$doc->id}/approve")->assertForbidden();          // a doctor can never approve themselves
        $rejectResponse = $this->actingAsFresh($admin)->post("/admin/doctors/{$doc->id}/reject", []);
        $rejectResponse->assertSessionHasErrors('note');   // reason required
        $this->actingAsFresh($admin)->get('/admin/tab/doctors')->assertOk()
            ->assertSee('Veterinary doctor verification')->assertSee('Approve & publish', false);
        $certPath = $doc->cert_path;
        $doc->update(['cert_path' => null]);
        $this->actingAsFresh($admin)->post("/admin/doctors/{$doc->id}/approve")
            ->assertSessionHasErrors('doctor');
        $doc->update(['cert_path' => $certPath]);
        $this->actingAs($admin)->post("/admin/doctors/{$doc->id}/approve");
        $this->get('/doctors')->assertSee('Dr X');
        $this->getJson('/api/v1/doctors')->assertOk()->assertJsonMissing(['reg' => 'R-1']);
        $this->actingAsFresh($owner)->get("/admin/doctors/{$doc->id}/file/cert")->assertForbidden();
        $this->actingAsFresh($admin)->get("/admin/doctors/{$doc->id}/file/cert")->assertOk();
        $this->actingAsFresh($d)->post("/doctors/{$doc->id}/consult", ['text' => 'my cow is sick for days', 'name' => 'D', 'phone' => '03004444444'])->assertSessionHasErrors('text'); // not yourself
        $this->actingAsFresh($owner)->post("/doctors/{$doc->id}/consult", ['text' => 'my cow is sick for days', 'name' => 'O', 'phone' => '03005555555'])->assertRedirect('/consultations');
        $consultation = \App\Models\Consultation::first();
        $this->assertDatabaseHas('admin_notifications', [
            'text' => "New consultation {$consultation->ref} for Dr X",
        ]);
        $this->actingAs($owner)->post('/doctor/consultations/1/reply', ['reply' => 'hello there'])->assertForbidden();
        $this->assertSame('verified', $d->fresh()->doctor->status);
        $this->assertDatabaseCount('consultations', 1);
        $replyResponse = $this->actingAsFresh($d)->post('/doctor/consultations/1/reply', ['reply' => 'give water and see a vet']);
        $this->assertSame(302, $replyResponse->status(), 'Doctor reply route did not redirect to the prior page.');
        $replyResponse->assertSessionHasNoErrors();
        $this->assertDatabaseHas('consultations', ['status' => 'answered']);
        $this->actingAsFresh($admin)->post("/admin/doctors/{$doc->id}/approve")
            ->assertSessionHasErrors('doctor');
        $this->actingAsFresh($admin)->post("/admin/doctors/{$doc->id}/suspend", ['note' => 'Compliance review requested'])
            ->assertRedirect();
        $this->actingAsFresh($admin)->post("/admin/doctors/{$doc->id}/approve")
            ->assertSessionHasErrors('doctor');
        $this->actingAsFresh($admin)->post("/admin/doctors/{$doc->id}/reinstate")
            ->assertRedirect();
        $this->assertSame('verified', $doc->fresh()->status);
    }

    public function test_contact_report_favorite_and_xss_escaping(): void
    {
        $s = $this->user('seller', '03002222222'); $ad = $this->ad($s); $ad->update(['title' => '<script>alert(1)</script>']);
        $this->get('/animals')->assertDontSee('<script>alert(1)</script>', false);
        $this->post('/contact', ['type' => 'other', 'message' => 'hello', 'phone' => '03001234567'])->assertSessionHas('ok');
        $this->post("/animals/{$ad->ref}/report", ['reason' => 'Fake or fraud'])->assertSessionHas('ok');
        $this->assertDatabaseCount('contact_messages', 1); $this->assertDatabaseCount('ad_reports', 1);
        $b = $this->user('buyer', '03003333333');
        $this->actingAs($b)->post("/favorites/{$ad->ref}"); $this->assertDatabaseCount('favorites', 1);
        $this->actingAs($b)->post("/favorites/{$ad->ref}"); $this->assertDatabaseCount('favorites', 0);
    }

    public function test_only_active_listings_can_be_favorited(): void
    {
        $seller = $this->user('seller', '03002222222');
        $active = $this->ad($seller);
        $pending = $this->ad($seller, 'pending');
        $buyer = $this->user('buyer', '03003333333');

        $this->actingAs($buyer)->post("/favorites/{$pending->ref}")->assertNotFound();
        $this->assertDatabaseCount('favorites', 0);
        $this->post("/favorites/{$active->ref}")->assertRedirect();
        $this->get('/favorites')->assertOk()->assertSee($active->ref)->assertDontSee($pending->ref);
    }

    public function test_forms_carry_a_csrf_token(): void
    {
        foreach (['/login', '/register', '/contact'] as $u) $this->get($u)->assertSee('name="_token"', false);
    }

    public function test_horse_is_available_as_an_animal_category(): void
    {
        $this->assertDatabaseHas('categories', ['key' => 'horse', 'name_en' => 'Horse', 'name_ur' => 'گھوڑا', 'icon' => '🐎']);
        $this->get('/lang/en')->assertRedirect();
        $this->get('/')->assertOk()->assertSee('Horse')->assertSee('href="/animals?cat=horse"', false)->assertSee('pop-horse', false);
        $this->get('/animals?cat=horse')->assertOk();

        $seller = $this->user('seller', '03002222223');
        $this->actingAs($seller)->get('/sell')->assertOk()->assertSee('value="horse"', false);
    }

    public function test_language_switch(): void
    {
        $this->get('/lang/en')->assertRedirect();
        $this->get('/')->assertSee('lang="en" dir="ltr"', false)
            ->assertDontSee('class="wm"', false)
            ->assertSee('Buy or sell your animal')
            ->assertSee('Horse')
            ->assertSee('href="/animals?cat=horse"', false)
            ->assertDontSee('Punjab')
            ->assertSee('Alipur')
            ->assertSee('Muzaffargarh')
            ->assertSee('Multan')
            ->assertSee('Faisalabad')
            ->assertSee('Lahore')
            ->assertSee('Bahawalpur')
            ->assertSee('Rawalpindi')
            ->assertSee('Islamabad')
            ->assertDontSee('Sindh')
            ->assertSee('Karachi')
            ->assertSee('English', false)
            ->assertSee('id="menuBack"', false)
            ->assertSee('Back', false);
        $this->get('/lang/ur')->assertRedirect();
        $this->get('/')->assertSee('lang="ur" dir="rtl"', false)
            ->assertSee('جانور مارٹ')
            ->assertDontSee('class="wm"', false)
            ->assertSee('اپنا جانور خریدیں یا فروخت کریں')
            ->assertSee('گھوڑا')
            ->assertSee('شہری مقامات')
            ->assertDontSee('پنجاب')
            ->assertSee('علی پور')
            ->assertSee('مظفرگڑھ')
            ->assertSee('ملتان')
            ->assertSee('فیصل آباد')
            ->assertSee('لاہور')
            ->assertSee('بہاولپور')
            ->assertSee('راولپنڈی')
            ->assertSee('اسلام آباد')
            ->assertDontSee('سندھ')
            ->assertSee('کراچی')
            ->assertSee('جانور کی صحت سے متعلق مشورہ چاہیے؟')
        ->assertSee('اردو', false)
        ->assertSee('واپس');
    }
}
