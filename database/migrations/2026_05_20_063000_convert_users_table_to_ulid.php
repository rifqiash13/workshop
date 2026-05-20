<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Check if users.id is already a string/char. If so, skip (already migrated).
        if (in_array(Schema::getColumnType('users', 'id'), ['string', 'guid', 'char'])) {
            return;
        }

        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Add temporary new columns to users and all related tables
        Schema::table('users', function (Blueprint $table) {
            $table->char('new_id', 26)->nullable()->after('id');
        });

        Schema::table('sessions', function (Blueprint $table) {
            $table->char('new_user_id', 26)->nullable()->after('user_id');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->char('new_user_id', 26)->nullable()->after('user_id');
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->char('new_user_id', 26)->nullable()->after('user_id');
        });

        if (Schema::hasTable('point_redemptions')) {
            Schema::table('point_redemptions', function (Blueprint $table) {
                $table->char('new_user_id', 26)->nullable()->after('user_id');
            });
        }

        if (Schema::hasTable('booking_messages')) {
            Schema::table('booking_messages', function (Blueprint $table) {
                $table->char('new_sender_id', 26)->nullable()->after('sender_id');
            });
        }

        // Generate ULIDs and map relationships
        $users = DB::table('users')->select('id')->get();
        foreach ($users as $user) {
            $ulid = strtolower((string) Str::ulid());
            
            DB::table('users')->where('id', $user->id)->update(['new_id' => $ulid]);
            DB::table('sessions')->where('user_id', $user->id)->update(['new_user_id' => $ulid]);
            DB::table('bookings')->where('user_id', $user->id)->update(['new_user_id' => $ulid]);
            DB::table('contact_messages')->where('user_id', $user->id)->update(['new_user_id' => $ulid]);
            
            if (Schema::hasTable('point_redemptions')) {
                DB::table('point_redemptions')->where('user_id', $user->id)->update(['new_user_id' => $ulid]);
            }
            if (Schema::hasTable('booking_messages')) {
                DB::table('booking_messages')->where('sender_id', $user->id)->update(['new_sender_id' => $ulid]);
            }
        }

        // Drop the old auto-increment and foreign keys
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->change(); // remove auto_increment
        });
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropPrimary('PRIMARY');
            $table->dropColumn('id');
        });

        // Rename new_id to id and set it as primary key
        Schema::table('users', function (Blueprint $table) {
            $table->char('new_id', 26)->nullable(false)->change();
            $table->renameColumn('new_id', 'id');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->primary('id');
        });

        // Update sessions table
        Schema::table('sessions', function (Blueprint $table) {
            $table->dropColumn('user_id');
            $table->renameColumn('new_user_id', 'user_id');
            $table->index('user_id');
        });

        // Update bookings table
        Schema::table('bookings', function (Blueprint $table) {
            try {
                $table->dropForeign(['user_id']);
            } catch (\Exception $e) {}
            $table->dropColumn('user_id');
            $table->renameColumn('new_user_id', 'user_id');
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Update contact_messages table
        Schema::table('contact_messages', function (Blueprint $table) {
            try {
                $table->dropForeign(['user_id']);
            } catch (\Exception $e) {}
            $table->dropColumn('user_id');
            $table->renameColumn('new_user_id', 'user_id');
        });
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });

        // Update point_redemptions table
        if (Schema::hasTable('point_redemptions')) {
            Schema::table('point_redemptions', function (Blueprint $table) {
                try {
                    $table->dropForeign(['user_id']);
                } catch (\Exception $e) {}
                $table->dropColumn('user_id');
                $table->renameColumn('new_user_id', 'user_id');
            });
            Schema::table('point_redemptions', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        // Update booking_messages table
        if (Schema::hasTable('booking_messages')) {
            Schema::table('booking_messages', function (Blueprint $table) {
                try {
                    $table->dropForeign(['sender_id']);
                } catch (\Exception $e) {}
                $table->dropColumn('sender_id');
                $table->renameColumn('new_sender_id', 'sender_id');
            });
            Schema::table('booking_messages', function (Blueprint $table) {
                $table->foreign('sender_id')->references('id')->on('users')->onDelete('set null');
            });
        }

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No rollback required as this is a permanent migration to ULID.
    }
};
