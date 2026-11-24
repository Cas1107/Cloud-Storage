<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CloudStorageDatabaseTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_new_users_receive_the_normal_user_role(): void
    {
        $user = User::factory()->create()->refresh();

        $this->assertSame(1, $user->role_id);
        $this->assertDatabaseHas('roles', ['id' => 1, 'name' => 'user']);
        $this->assertDatabaseHas('roles', ['id' => 2, 'name' => 'admin']);
    }

    public function test_removing_a_share_preserves_the_owners_file_and_other_shares(): void
    {
        $owner = User::factory()->create();
        $recipients = User::factory()->count(2)->create();
        $fileId = $this->createFile($owner);

        foreach ($recipients as $recipient) {
            DB::table('shares')->insert(['file_id' => $fileId, 'recipient_id' => $recipient->id]);
        }

        DB::table('shares')->where('file_id', $fileId)->where('recipient_id', $recipients[0]->id)->delete();

        $this->assertDatabaseHas('files', ['id' => $fileId, 'owner_id' => $owner->id, 'deleted_at' => null]);
        $this->assertDatabaseMissing('shares', ['file_id' => $fileId, 'recipient_id' => $recipients[0]->id]);
        $this->assertDatabaseHas('shares', ['file_id' => $fileId, 'recipient_id' => $recipients[1]->id]);
    }

    public function test_the_same_file_cannot_be_shared_twice_with_the_same_recipient(): void
    {
        $owner = User::factory()->create();
        $recipient = User::factory()->create();
        $share = ['file_id' => $this->createFile($owner), 'recipient_id' => $recipient->id];
        DB::table('shares')->insert($share);

        $this->expectException(UniqueConstraintViolationException::class);

        DB::table('shares')->insert($share);
    }

    public function test_deleted_file_metadata_and_repeated_downloads_can_be_retained_for_statistics(): void
    {
        $owner = User::factory()->create();
        $fileId = $this->createFile($owner);

        DB::table('downloads')->insert([
            ['file_id' => $fileId, 'user_id' => $owner->id],
            ['file_id' => $fileId, 'user_id' => $owner->id],
        ]);
        DB::table('files')->where('id', $fileId)->update(['deleted_at' => now()]);

        $this->assertNotNull(DB::table('files')->where('id', $fileId)->value('deleted_at'));
        $this->assertDatabaseCount('downloads', 2);
        $this->assertNotNull(DB::table('downloads')->first()->downloaded_at);
    }

    public function test_a_file_cannot_reference_a_nonexistent_owner(): void
    {
        $this->expectException(QueryException::class);

        DB::table('files')->insert([
            'owner_id' => 99999,
            'original_name' => 'example.txt',
            'storage_path' => 'private/example.txt',
            'mime_type' => 'text/plain',
            'size_bytes' => 100,
        ]);
    }

    private function createFile(User $owner): int
    {
        return DB::table('files')->insertGetId([
            'owner_id' => $owner->id,
            'original_name' => 'example.txt',
            'storage_path' => 'private/'.fake()->uuid().'.txt',
            'extension' => 'txt',
            'mime_type' => 'text/plain',
            'size_bytes' => 100,
        ]);
    }
}
