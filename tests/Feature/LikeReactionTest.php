<?php

use App\Models\Category;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;

function createPostForReactions(User $author): Post
{
    $category = Category::create(['name' => 'News', 'slug' => fake()->unique()->slug()]);

    return Post::create([
        'user_id' => $author->id,
        'category_id' => $category->id,
        'title' => fake()->sentence(),
        'slug' => fake()->unique()->slug(),
        'content' => fake()->paragraph(),
        'status' => 'published',
    ]);
}

test('reaction counts likes and dislikes for the given post', function () {
    $user = User::factory()->create();
    $post = createPostForReactions($user);
    $otherPost = createPostForReactions($user);

    Like::create(['post_id' => $post->id, 'user_id' => User::factory()->create()->id, 'status' => 1]);
    Like::create(['post_id' => $post->id, 'user_id' => User::factory()->create()->id, 'status' => 2]);
    Like::create(['post_id' => $otherPost->id, 'user_id' => User::factory()->create()->id, 'status' => 1]);

    $this->actingAs($user, 'sanctum')
        ->getJson('/api/posts/reaction?post_id='.$post->id)
        ->assertOk()
        ->assertJson(['likes' => 1, 'dislike' => 1, 'posts' => $post->id]);
});

test('reaction rejects a missing post_id', function () {
    $user = User::factory()->create();

    $this->actingAs($user, 'sanctum')
        ->getJson('/api/posts/reaction')
        ->assertStatus(400)
        ->assertJsonPath('status', 'failed');
});

test('reacting to a second post creates a new like instead of changing the first', function () {
    $user = User::factory()->create();
    $firstPost = createPostForReactions($user);
    $secondPost = createPostForReactions($user);

    Like::create(['post_id' => $firstPost->id, 'user_id' => $user->id, 'status' => 1]);

    $this->actingAs($user, 'sanctum')
        ->postJson('/api/posts/react', ['post_id' => $secondPost->id, 'status' => 2])
        ->assertOk()
        ->assertJsonPath('message', 'Reaction added successfully');

    expect(Like::where('post_id', $firstPost->id)->where('user_id', $user->id)->value('status'))->toBe(1)
        ->and(Like::where('post_id', $secondPost->id)->where('user_id', $user->id)->value('status'))->toBe(2);
});

test('reacting with the same status on the same post removes the like', function () {
    $user = User::factory()->create();
    $post = createPostForReactions($user);

    Like::create(['post_id' => $post->id, 'user_id' => $user->id, 'status' => 1]);

    $this->actingAs($user, 'sanctum')
        ->postJson('/api/posts/react', ['post_id' => $post->id, 'status' => 1])
        ->assertOk()
        ->assertJsonPath('message', 'success removed');

    expect(Like::where('post_id', $post->id)->where('user_id', $user->id)->exists())->toBeFalse();
});
