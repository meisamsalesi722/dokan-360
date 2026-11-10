<?php

namespace Tests\Feature;

use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketCategory;
use App\Models\Ticket\TicketFile;
use App\Models\Ticket\TicketPriority;
use Tests\Concerns\CreatesCompleteUsers;
use Tests\TestCase;

class TicketFileAccessTest extends TestCase
{
    use CreatesCompleteUsers;

    private function createTicketFile(int $userId, string $path): TicketFile
    {
        $category = TicketCategory::create(['name' => 'General', 'status' => 1]);
        $priority = TicketPriority::create(['name' => 'Normal', 'status' => 1]);

        $ticket = Ticket::create([
            'subject' => 'Test ticket',
            'description' => 'Test ticket body',
            'status' => 1,
            'user_id' => $userId,
            'category_id' => $category->id,
            'priority_id' => $priority->id,
        ]);

        return TicketFile::create([
            'ticket_id' => $ticket->id,
            'user_id' => $userId,
            'file_path' => $path,
            'file_size' => 10,
            'file_type' => 'txt',
        ]);
    }

    public function test_user_cannot_download_another_users_ticket_file()
    {
        $owner = $this->createCompleteUser();
        $other = $this->createCompleteUser();
        $file = $this->createTicketFile($owner->id, storage_path('app/private.txt'));

        $this->actingAs($other)
            ->get(route('customer.profile.my-tickets.download', $file))
            ->assertForbidden();
    }

    public function test_owner_gets_404_when_the_stored_file_is_missing()
    {
        $owner = $this->createCompleteUser();
        $file = $this->createTicketFile($owner->id, storage_path('app/does-not-exist.txt'));

        $this->actingAs($owner)
            ->get(route('customer.profile.my-tickets.download', $file))
            ->assertNotFound();
    }

    public function test_owner_can_download_an_existing_file()
    {
        $owner = $this->createCompleteUser();
        $path = storage_path('app/test-ticket-file.txt');
        file_put_contents($path, 'ticket attachment');
        $file = $this->createTicketFile($owner->id, $path);

        try {
            $this->actingAs($owner)
                ->get(route('customer.profile.my-tickets.download', $file))
                ->assertOk();
        } finally {
            @unlink($path);
        }
    }

    public function test_guest_cannot_download_ticket_files()
    {
        $owner = $this->createCompleteUser();
        $file = $this->createTicketFile($owner->id, storage_path('app/private.txt'));

        $this->get(route('customer.profile.my-tickets.download', $file))->assertRedirect();
    }
}
