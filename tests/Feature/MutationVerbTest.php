<?php

namespace Tests\Feature;

use App\Models\Content\Banner;
use App\Models\User;
use Tests\TestCase;

class MutationVerbTest extends TestCase
{
    /**
     * @dataProvider stateChangingRoutes
     */
    public function test_state_changing_routes_reject_get_requests(string $routeName, array $parameters)
    {
        $this->get(route($routeName, $parameters))->assertStatus(405);
    }

    public static function stateChangingRoutes(): array
    {
        $bannerRoutes = [
            'admin.content.banner.status' => ['banner' => 1],
            'admin.content.category.status' => ['postCategory' => 1],
            'admin.content.comment.status' => ['comment' => 1],
            'admin.content.comment.approved' => ['comment' => 1],
            'admin.content.faq.status' => ['faq' => 1],
            'admin.content.menu.status' => ['menu' => 1],
            'admin.content.page.status' => ['page' => 1],
            'admin.content.post.status' => ['post' => 1],
            'admin.content.post.commentable' => ['post' => 1],
        ];
        $marketRoutes = [
            'admin.market.category.status' => ['productCategory' => 1],
            'admin.market.category.show_in_menu' => ['productCategory' => 1],
            'admin.market.comment.status' => ['comment' => 1],
            'admin.market.comment.approved' => ['comment' => 1],
            'admin.market.delivery.status' => ['delivery' => 1],
            'admin.market.order.newOrders' => [],
            'admin.market.order.changeSendStatus' => ['order' => 1],
            'admin.market.order.changeOrderStatus' => ['order' => 1],
            'admin.market.order.cancelOrder' => ['order' => 1],
            'admin.market.payment.canceled' => ['payment' => 1],
            'admin.market.payment.returned' => ['payment' => 1],
            'admin.market.payment.payed' => ['payment' => 1],
            'admin.market.payment.notPayed' => ['payment' => 1],
        ];
        $notifyRoutes = [
            'admin.notify.email.status' => ['email' => 1],
            'admin.notify.email.send-mail' => ['email' => 1],
            'admin.notify.email-file.status' => ['file' => 1],
            'admin.notify.sms.status' => ['sms' => 1],
            'admin.notify.sms.send-sms' => ['sms' => 1],
        ];
        $ticketRoutes = [
            'admin.ticket.category.status' => ['ticketCategory' => 1],
            'admin.ticket.priority.status' => ['ticketPriority' => 1],
            'admin.ticket.newTickets' => [],
            'admin.ticket.admin.set' => ['admin' => 1],
            'admin.ticket.change' => ['ticket' => 1],
        ];
        $userRoutes = [
            'admin.user.customer.status' => ['customer' => 1],
            'admin.user.customer.activation' => ['customer' => 1],
            'admin.user.user-admin.status' => ['user' => 1],
            'admin.user.user-admin.activation' => ['user' => 1],
        ];

        $cases = [];
        foreach (array_merge($bannerRoutes, $marketRoutes, $notifyRoutes, $ticketRoutes, $userRoutes) as $name => $parameters) {
            $cases[$name] = [$name, $parameters];
        }

        $cases['customer.market.product.add-to-favorite'] = ['customer.market.product.add-to-favorite', ['product' => 'missing']];
        $cases['customer.market.product.add-to-compare'] = ['customer.market.product.add-to-compare', ['product' => 'missing']];
        $cases['auth.customer.login-resend-otp'] = ['auth.customer.login-resend-otp', ['token' => 'missing']];

        return $cases;
    }

    public function test_admin_can_toggle_banner_status_with_post()
    {
        $admin = User::factory()->create(['user_type' => 1]);
        $banner = Banner::create([
            'title' => 'Test banner',
            'url' => 'https://example.com',
            'image' => 'images/banner/test.jpg',
            'position' => 1,
            'status' => 0,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.content.banner.status', $banner))
            ->assertOk()
            ->assertJson(['status' => true, 'checked' => true]);

        $this->assertDatabaseHas('banners', ['id' => $banner->id, 'status' => 1]);
    }

    public function test_new_orders_inbox_marks_orders_on_post()
    {
        $admin = User::factory()->create(['user_type' => 1]);

        $this->actingAs($admin)
            ->post(route('admin.market.order.newOrders'))
            ->assertOk();
    }

    public function test_new_tickets_inbox_marks_tickets_on_post()
    {
        $admin = User::factory()->create(['user_type' => 1]);

        $this->actingAs($admin)
            ->post(route('admin.ticket.newTickets'))
            ->assertOk();
    }
}
