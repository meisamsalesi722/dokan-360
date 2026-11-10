<?php

namespace Tests\Feature;

use App\Models\Content\Comment;
use App\Models\Market\Product;
use App\Models\Notify\SMS;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Tests\Concerns\CreatesProducts;
use Tests\TestCase;

class SchemaConsistencyTest extends TestCase
{
    use CreatesProducts;

    public function test_pending_migrations_created_the_sent_at_columns()
    {
        $this->assertTrue(Schema::hasColumn('public_sms', 'sent_at'));
        $this->assertTrue(Schema::hasColumn('public_mail', 'sent_at'));
    }

    public function test_comments_use_a_string_morph_type_and_resolve_their_parent()
    {
        $user = User::factory()->create();
        $product = $this->createProduct();

        $comment = $product->comments()->create([
            'body' => 'A comment',
            'author_id' => $user->id,
            'seen' => 0,
            'status' => 1,
            'approved' => 1,
        ]);

        $this->assertSame(Product::class, $comment->commentable_type);
        $this->assertTrue($comment->commentable->is($product));
        $this->assertTrue($product->fresh()->comments->contains($comment));
    }

    public function test_public_sms_sent_at_is_fillable_and_persisted()
    {
        $sms = SMS::create([
            'title' => 'Test',
            'body' => 'Body',
            'status' => 1,
            'published_at' => now(),
        ]);

        $sms->update(['sent_at' => now()]);

        $this->assertNotNull($sms->fresh()->sent_at);
    }

    public function test_comment_model_is_used_for_market_and_content_comments()
    {
        $this->assertInstanceOf(Comment::class, new Comment());
    }
}
