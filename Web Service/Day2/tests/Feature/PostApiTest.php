<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tymon\JWTAuth\Facades\JWTAuth;

class PostApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_posts_can_be_read_publicly(): void
    {
        $post = Post::factory()->create();

        $this->getJson('/api/posts')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.0.id', $post->id)
            ->assertJsonPath('data.0.content', $post->content);

        $this->getJson("/api/posts/{$post->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $post->id);
    }

    public function test_unknown_post_returns_not_found_response(): void
    {
        $this->getJson('/api/posts/999')
            ->assertNotFound()
            ->assertJson([
                'success' => false,
                'message' => 'Post with id 999 not found',
                'errors' => [],
            ]);
    }

    public function test_user_can_login_and_receive_a_jwt(): void
    {
        User::factory()->create([
            'email' => 'student@example.com',
            'password' => 'password123',
        ]);

        $this->postJson('/api/login', [
            'email' => 'student@example.com',
            'password' => 'password123',
        ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonStructure(['data' => ['token', 'user']]);
    }

    public function test_protected_writes_require_authentication(): void
    {
        $this->postJson('/api/posts', [
            'title' => 'Protected post',
            'content' => 'This cannot be stored without a token.',
        ])
            ->assertUnauthorized()
            ->assertJson([
                'success' => false,
                'message' => 'Unauthenticated.',
                'errors' => [],
            ]);
    }

    public function test_api_authentication_failure_returns_json_without_accept_header(): void
    {
        $this->put('/api/posts/1', [
            'title' => 'Edited post',
            'content' => 'Edited post content.',
        ])
            ->assertUnauthorized()
            ->assertJson([
                'success' => false,
                'message' => 'Unauthenticated.',
                'errors' => [],
            ]);
    }

    public function test_expired_token_returns_unauthorized_response(): void
    {
        $user = User::factory()->create();
        $validToken = JWTAuth::fromUser($user);
        $payload = JWTAuth::setToken($validToken)->getPayload()->toArray();
        $payload['exp'] = now()->subMinute()->timestamp;
        $token = app('tymon.jwt.provider.jwt')->encode($payload);

        $this->withToken($token)->postJson('/api/posts', [
            'title' => 'Expired token post',
            'content' => 'This request must be rejected.',
        ])
            ->assertUnauthorized()
            ->assertJson([
                'success' => false,
                'message' => 'Unauthenticated.',
                'errors' => [],
            ]);
    }

    public function test_validation_errors_have_the_required_json_shape(): void
    {
        $user = User::factory()->create();

        $this->withBearerToken($user)->postJson('/api/posts', [
            'title' => 'No',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Validation Failed')
            ->assertJsonValidationErrors(['title', 'content']);
    }

    public function test_authenticated_user_can_create_update_and_delete_own_post(): void
    {
        $user = User::factory()->create();

        $createResponse = $this->withBearerToken($user)->postJson('/api/posts', [
            'title' => 'My first post',
            'content' => 'Original post content.',
        ]);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user_id', $user->id);

        $postId = $createResponse->json('data.id');

        $this->withBearerToken($user)->putJson("/api/posts/{$postId}", [
            'title' => 'My updated post',
            'content' => 'Updated post content.',
        ])
            ->assertOk()
            ->assertJsonPath('data.content', 'Updated post content.');

        $this->withBearerToken($user)->deleteJson("/api/posts/{$postId}")
            ->assertOk()
            ->assertJsonPath('message', 'Post deleted successfully');

        $this->assertDatabaseMissing('posts', ['id' => $postId]);
    }

    public function test_authenticated_user_can_partially_update_own_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create([
            'title' => 'Original title',
            'content' => 'Original content.',
        ]);

        $this->withBearerToken($user)->putJson("/api/posts/{$post->id}", [
            'content' => 'Only the content changed.',
        ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Original title')
            ->assertJsonPath('data.content', 'Only the content changed.');

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Original title',
            'content' => 'Only the content changed.',
        ]);
    }

    public function test_user_cannot_modify_another_users_post(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $post = Post::factory()->for($owner)->create();

        $this->withBearerToken($otherUser)->putJson("/api/posts/{$post->id}", [
            'title' => 'Changed title',
            'content' => 'This change must not be saved.',
        ])
            ->assertForbidden()
            ->assertJsonPath('message', 'You are not allowed to update this post');

        $this->withBearerToken($otherUser)->deleteJson("/api/posts/{$post->id}")
            ->assertForbidden()
            ->assertJsonPath('message', 'You are not allowed to delete this post');

        $this->assertDatabaseHas('posts', ['id' => $post->id]);
    }

    private function withBearerToken(User $user): static
    {
        $token = auth('api')->login($user);

        return $this->withToken($token);
    }
}
