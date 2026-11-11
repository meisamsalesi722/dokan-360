<?php

namespace Tests\Feature;

use App\Models\Content\Comment;
use App\Models\Market\Delivery;
use App\Models\Market\Order;
use App\Models\Market\Product;
use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketCategory;
use App\Models\Ticket\TicketPriority;
use App\Models\User;
use Tests\Concerns\CreatesProducts;
use Tests\TestCase;

class AdminBulkUpdateTest extends TestCase
{
    use CreatesProducts;

    public function test_new_orders_endpoint_marks_only_unseen_orders()
    {
        $admin = User::factory()->create(['user_type' => 1]);
        $customer = User::factory()->create();
        $delivery = Delivery::create(['name' => 'Post', 'status' => 1]);

        $pending = Order::create([
            'user_id' => $customer->id,
            'delivery_id' => $delivery->id,
            'order_status' => 0,
        ]);
        $confirmed = Order::create([
            'user_id' => $customer->id,
            'delivery_id' => $delivery->id,
            'order_status' => 1,
        ]);
        $canceled = Order::create([
            'user_id' => $customer->id,
            'delivery_id' => $delivery->id,
            'order_status' => 4,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.market.order.newOrders'))
            ->assertOk();

        $this->assertDatabaseHas('orders', ['id' => $pending->id, 'order_status' => 1]);
        $this->assertDatabaseHas('orders', ['id' => $confirmed->id, 'order_status' => 1]);
        $this->assertDatabaseHas('orders', ['id' => $canceled->id, 'order_status' => 4]);
    }

    public function test_new_tickets_endpoint_marks_all_unseen_tickets()
    {
        $admin = User::factory()->create(['user_type' => 1]);
        $customer = User::factory()->create();
        $category = TicketCategory::create(['name' => 'General', 'status' => 1]);
        $priority = TicketPriority::create(['name' => 'Low', 'status' => 1]);

        $first = $this->createTicket($customer, $category, $priority, 0);
        $second = $this->createTicket($customer, $category, $priority, 0);
        $alreadySeen = $this->createTicket($customer, $category, $priority, 1);

        $this->actingAs($admin)
            ->post(route('admin.ticket.newTickets'))
            ->assertOk();

        $this->assertDatabaseHas('tickets', ['id' => $first->id, 'seen' => 1]);
        $this->assertDatabaseHas('tickets', ['id' => $second->id, 'seen' => 1]);
        $this->assertDatabaseHas('tickets', ['id' => $alreadySeen->id, 'seen' => 1]);
    }

    public function test_admin_market_comment_index_marks_unseen_comments()
    {
        $admin = User::factory()->create(['user_type' => 1]);
        $author = User::factory()->create();
        $product = $this->createProduct();

        $comment = Comment::create([
            'body' => 'Pending review',
            'author_id' => $author->id,
            'commentable_id' => $product->id,
            'commentable_type' => Product::class,
            'approved' => 0,
            'status' => 1,
            'seen' => 0,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.market.comment.index'))
            ->assertOk();

        $this->assertDatabaseHas('comments', ['id' => $comment->id, 'seen' => 1]);
    }

    private function createTicket(User $user, TicketCategory $category, TicketPriority $priority, int $seen): Ticket
    {
        return Ticket::create([
            'subject' => 'Test ticket',
            'description' => 'Test ticket description',
            'status' => 0,
            'seen' => $seen,
            'user_id' => $user->id,
            'category_id' => $category->id,
            'priority_id' => $priority->id,
        ]);
    }
}
