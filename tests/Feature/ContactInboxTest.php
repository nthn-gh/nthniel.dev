<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactInboxTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_can_send_a_message()
    {
        $this->post(route('contact.store'), [
            'name' => 'Juan',
            'email' => 'juan@example.com',
            'message' => 'Hello!',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('messages', ['email' => 'juan@example.com', 'read_at' => null]);
    }

    public function test_contact_form_requires_all_fields()
    {
        $this->post(route('contact.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_only_the_owner_can_read_the_inbox()
    {
        $visitor = User::factory()->create(['email' => 'visitor@example.com']);
        $owner = User::factory()->create(['email' => config('portfolio.owner_email')]);

        $this->get(route('inbox.index'))->assertRedirect(route('login'));
        $this->actingAs($visitor)->get(route('inbox.index'))->assertForbidden();
        $this->actingAs($owner)->get(route('inbox.index'))->assertOk();
    }

    public function test_owner_can_mark_a_message_as_read()
    {
        $owner = User::factory()->create(['email' => config('portfolio.owner_email')]);
        $message = Message::create(['name' => 'Juan', 'email' => 'juan@example.com', 'message' => 'Hi']);

        $this->actingAs($owner)->patch(route('inbox.read', $message))->assertRedirect(route('inbox.index'));

        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_guests_and_non_owners_cannot_mark_messages_as_read()
    {
        $visitor = User::factory()->create(['email' => 'visitor@example.com']);
        $message = Message::create(['name' => 'Juan', 'email' => 'juan@example.com', 'message' => 'Hi']);

        $this->patch(route('inbox.read', $message))->assertRedirect(route('login'));
        $this->actingAs($visitor)->patch(route('inbox.read', $message))->assertForbidden();

        $this->assertNull($message->fresh()->read_at);
    }
}
