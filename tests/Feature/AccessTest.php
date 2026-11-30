<?php

namespace Tests\Feature;

use App\Models\Parcel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_cannot_open_officer_queue(): void
    {
        $this->seed();
        $seller = User::where('email', 'seller@trideca.test')->first();
        $this->actingAs($seller)->get('/officer/queue')->assertStatus(403);
    }

    public function test_pending_parcels_are_not_public(): void
    {
        $this->seed();
        $seller = User::where('email', 'seller@trideca.test')->first();
        $p = Parcel::create([
            'seller_id' => $seller->id, 'parcel_number' => 'T/1', 'title' => 'Test',
            'county' => 'Kajiado', 'location_description' => 'X',
            'size_acres' => 1, 'price' => 1000, 'status' => 'Pending',
        ]);
        $this->get('/parcels/' . $p->id)->assertStatus(404);
    }

    public function test_full_workflow_seller_submits_officer_approves_buyer_sees_it(): void
    {
        $this->seed();
        Storage::fake('local');

        $seller = User::where('email', 'seller@trideca.test')->first();
        $officer = User::where('email', 'officer@trideca.test')->first();

        $pdf = function (string $name) {
            return UploadedFile::fake()->create($name, 10, 'application/pdf');
        };

        // Seller submits a parcel with three documents.
        $this->actingAs($seller)->post('/seller/parcels', [
            'parcel_number' => 'KJD/2026/001',
            'title' => 'Prime plot in Kajiado',
            'county' => 'Kajiado',
            'location_description' => 'Near Kitengela town',
            'size_acres' => 0.5,
            'price' => 1500000,
            'description' => 'Flat, fenced plot.',
            'title_deed' => $pdf('title_deed.pdf'),
            'survey_map' => $pdf('survey_map.pdf'),
            'identification' => $pdf('id.pdf'),
        ])->assertRedirect(route('seller.parcels.index'));

        $parcel = Parcel::where('parcel_number', 'KJD/2026/001')->first();
        $this->assertNotNull($parcel);
        $this->assertSame('Pending', $parcel->status);
        $this->assertCount(3, $parcel->documents);

        // Not public while pending.
        $this->get('/parcels/' . $parcel->id)->assertStatus(404);
        $this->get('/')->assertDontSee('Prime plot in Kajiado');

        // Officer approves it.
        $this->actingAs($officer)->post('/officer/review/' . $parcel->id, [
            'decision' => 'Approved',
            'comments' => 'Title matches the seller ID and the official search is clean.',
            'identity_matches' => '1',
            'details_consistent' => '1',
            'search_verified' => '1',
            'green_card_verified' => '1',
            'beacons_confirmed' => '1',
            'encumbrances_checked' => '1',
            'official_search_number' => 'Search ref LS/2026/8841 - clean',
        ])->assertRedirect(route('officer.queue'));

        $parcel->refresh();
        $this->assertSame('Approved', $parcel->status);
        $this->assertNotNull($parcel->published_at);
        $this->assertCount(1, $parcel->reports);
        $this->assertTrue($parcel->reports()->first()->audit_checklist['identity_matches']);
        $this->assertSame(
            'Search ref LS/2026/8841 - clean',
            $parcel->reports()->first()->audit_checklist['official_search_number'],
        );

        // Now public.
        $this->get('/')->assertOk()->assertSee('Prime plot in Kajiado');
        $this->get('/parcels/' . $parcel->id)->assertOk()->assertSee('VERIFIED');

        // Seller was notified.
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $seller->id,
            'message' => 'Parcel KJD/2026/001: Approved',
        ]);

        // A second decision is refused.
        $this->actingAs($officer)->post('/officer/review/' . $parcel->id, [
            'decision' => 'Rejected',
            'comments' => 'Second try.',
        ])->assertStatus(409);
    }

    public function test_officer_cannot_approve_without_required_verification_checks(): void
    {
        $this->seed();
        $seller = User::where('email', 'seller@trideca.test')->first();
        $officer = User::where('email', 'officer@trideca.test')->first();

        $parcel = Parcel::create([
            'seller_id' => $seller->id,
            'parcel_number' => 'T/3',
            'title' => 'Unverified plot',
            'county' => 'Kajiado',
            'location_description' => 'Z',
            'description' => 'Parcel created to test approval validation.',
            'size_acres' => 1,
            'price' => 1000,
            'status' => 'Pending',
        ]);

        $this->actingAs($officer)->post('/officer/review/' . $parcel->id, [
            'decision' => 'Approved',
            'comments' => 'Approve this parcel despite missing verification.',
        ])->assertSessionHasErrors([
            'identity_matches',
            'details_consistent',
            'search_verified',
            'green_card_verified',
            'beacons_confirmed',
            'encumbrances_checked',
            'official_search_number',
        ]);

        $this->assertSame('Pending', $parcel->fresh()->status);
        $this->assertDatabaseCount('verification_reports', 0);

        $parcel->update(['ownership_type' => 'Matrimonial']);
        $this->actingAs($officer)->post('/officer/review/' . $parcel->id, [
            'decision' => 'Approved',
            'comments' => 'All listed checks are complete for this matrimonial parcel.',
            'identity_matches' => '1',
            'details_consistent' => '1',
            'search_verified' => '1',
            'green_card_verified' => '1',
            'beacons_confirmed' => '1',
            'encumbrances_checked' => '1',
            'official_search_number' => 'LS/2026/8843',
        ])->assertSessionHasErrors(['spousal_consent_verified']);

        $this->assertSame('Pending', $parcel->fresh()->status);
        $this->assertDatabaseCount('verification_reports', 0);
    }

    public function test_officer_can_approve_parcel_after_all_required_checks(): void
    {
        $this->seed();
        $seller = User::where('email', 'seller@trideca.test')->first();
        $officer = User::where('email', 'officer@trideca.test')->first();

        $parcel = Parcel::create([
            'seller_id' => $seller->id,
            'parcel_number' => 'T/4',
            'title' => 'Verified plot',
            'county' => 'Kajiado',
            'location_description' => 'A',
            'description' => 'Parcel created to test officer approval.',
            'size_acres' => 1,
            'price' => 1000,
            'status' => 'Pending',
        ]);

        $this->actingAs($officer)->post('/officer/review/' . $parcel->id, [
            'decision' => 'Approved',
            'comments' => 'All checks are complete and the search is clear.',
            'identity_matches' => '1',
            'details_consistent' => '1',
            'search_verified' => '1',
            'green_card_verified' => '1',
            'beacons_confirmed' => '1',
            'encumbrances_checked' => '1',
            'official_search_number' => 'LS/2026/8842',
        ])->assertRedirect(route('officer.queue'));

        $this->assertSame('Approved', $parcel->fresh()->status);
        $this->assertNotNull($parcel->fresh()->published_at);
        $this->assertTrue($parcel->reports()->first()->audit_checklist['identity_matches']);
        $this->assertSame(
            'LS/2026/8842',
            $parcel->reports()->first()->audit_checklist['official_search_number'],
        );

        $this->actingAs($officer)->post('/officer/review/' . $parcel->id, [
            'decision' => 'Rejected',
            'comments' => 'Do not allow a second decision.',
        ])->assertStatus(409);
    }

    public function test_buyer_cannot_open_seller_pages_and_admin_pages(): void
    {
        $this->seed();
        $buyer = User::where('email', 'buyer@trideca.test')->first();
        $this->actingAs($buyer)->get('/seller/parcels')->assertStatus(403);
        $this->actingAs($buyer)->get('/admin')->assertStatus(403);
        $this->actingAs($buyer)->get('/admin/users')->assertStatus(403);
    }

    public function test_registration_as_seller_creates_role_2_user(): void
    {
        $this->seed();

        $this->post('/register', [
            'name' => 'Test Seller',
            'email' => 'testseller@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'account_type' => 'Seller',
            'phone' => '0712345678',
        ]);

        $user = User::where('email', 'testseller@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame(2, (int) $user->role_id);
        $this->assertSame('Seller', $user->role->name);
        $this->assertSame('0712345678', $user->phone);
        $this->assertAuthenticatedAs($user);
    }

    public function test_suspended_user_is_blocked_by_role_middleware(): void
    {
        $this->seed();
        $seller = User::where('email', 'seller@trideca.test')->first();
        $seller->update(['status' => 'Suspended']);

        $this->actingAs($seller)->get('/seller/parcels')->assertStatus(403);
    }

    public function test_buyer_can_save_and_inquire_on_approved_parcel(): void
    {
        $this->seed();
        $seller = User::where('email', 'seller@trideca.test')->first();
        $buyer = User::where('email', 'buyer@trideca.test')->first();

        $parcel = Parcel::create([
            'seller_id' => $seller->id, 'parcel_number' => 'T/2', 'title' => 'Approved plot',
            'county' => 'Narok', 'location_description' => 'Y',
            'size_acres' => 2, 'price' => 2000000, 'status' => 'Approved',
            'published_at' => now(),
        ]);

        $this->actingAs($buyer)->post('/parcels/' . $parcel->id . '/save')
            ->assertRedirect();
        $this->assertDatabaseHas('saved_parcels', [
            'buyer_id' => $buyer->id,
            'parcel_id' => $parcel->id,
        ]);
        $this->actingAs($buyer)->get('/saved')->assertOk()->assertSee('Approved plot');

        $this->actingAs($buyer)->post('/parcels/' . $parcel->id . '/inquire', [
            'message' => 'Is this plot still available?',
        ])->assertRedirect();
        $this->assertDatabaseHas('inquiries', [
            'buyer_id' => $buyer->id,
            'parcel_id' => $parcel->id,
        ]);
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $seller->id,
            'message' => 'New inquiry on parcel T/2',
        ]);
    }
}
