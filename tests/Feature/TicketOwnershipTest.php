<?php

namespace Tests\Feature;

use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketCategory;
use App\Models\Ticket\TicketPriority;
use App\Models\User;
use Tests\TestCase;

class TicketOwnershipTest extends TestCase
{
    public function test_user_cannot_view_another_users_ticket()
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ticket = $this->createTicket($owner);

        $this->actingAs($otherUser)
            ->get(route('customer.profile.my-tickets.show', $ticket))
            ->assertForbidden();
    }

    public function test_user_cannot_change_status_of_another_users_ticket()
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ticket = $this->createTicket($owner);

        $this->actingAs($otherUser)
            ->post(route('customer.profile.my-tickets.change', $ticket))
            ->assertForbidden();

        $this->assertSame(0, (int) $ticket->fresh()->status);
    }

    public function test_user_can_change_status_of_their_own_ticket()
    {
        $owner = User::factory()->create();
        $ticket = $this->createTicket($owner);

        $this->actingAs($owner)
            ->post(route('customer.profile.my-tickets.change', $ticket))
            ->assertRedirect();

        $this->assertSame(1, (int) $ticket->fresh()->status);
    }

    private function createTicket(User $user): Ticket
    {
        $category = TicketCategory::firstOrCreate(['name' => 'Support'], ['status' => 1]);
        $priority = TicketPriority::firstOrCreate(['name' => 'Normal'], ['status' => 1]);

        return Ticket::create([
            'subject' => 'Test ticket',
            'description' => 'Test ticket description',
            'user_id' => $user->id,
            'category_id' => $category->id,
            'priority_id' => $priority->id,
        ]);
    }
}
