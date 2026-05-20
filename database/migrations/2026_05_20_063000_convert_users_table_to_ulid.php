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
        $isMysql = DB::connection()->getDriverName() === 'mysql';
        if (!$isMysql) {
            return; // Skip complex schema transformation on SQLite test database
        }


        // Disable foreign key checks
        if ($isMysql) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        }

        // 2. Drop the foreign key constraints first using raw DB statements so we can catch exceptions immediately
        if ($isMysql) {
            try {
                DB::statement('ALTER TABLE bookings DROP FOREIGN KEY bookings_user_id_foreign');
            } catch (\Exception $e) {}

            try {
                DB::statement('ALTER TABLE contact_messages DROP FOREIGN KEY contact_messages_user_id_foreign');
            } catch (\Exception $e) {}

            if (Schema::hasTable('point_redemptions')) {
                try {
                    DB::statement('ALTER TABLE point_redemptions DROP FOREIGN KEY point_redemptions_user_id_foreign');
                } catch (\Exception $e) {}
            }

            if (Schema::hasTable('booking_messages')) {
                try {
                    DB::statement('ALTER TABLE booking_messages DROP FOREIGN KEY booking_messages_sender_id_foreign');
                } catch (\Exception $e) {}
            }
        }

        // 3. Add temporary new columns to users and all related tables (only if they do not exist yet)
        if (!Schema::hasColumn('users', 'new_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->char('new_id', 26)->nullable()->after('id');
            });
        }

        if (!Schema::hasColumn('sessions', 'new_user_id')) {
            Schema::table('sessions', function (Blueprint $table) {
                $table->char('new_user_id', 26)->nullable()->after('user_id');
            });
        }

        if (!Schema::hasColumn('bookings', 'new_user_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->char('new_user_id', 26)->nullable()->after('user_id');
            });
        }

        if (!Schema::hasColumn('contact_messages', 'new_user_id')) {
            Schema::table('contact_messages', function (Blueprint $table) {
                $table->char('new_user_id', 26)->nullable()->after('user_id');
            });
        }

        if (Schema::hasTable('point_redemptions') && !Schema::hasColumn('point_redemptions', 'new_user_id')) {
            Schema::table('point_redemptions', function (Blueprint $table) {
                $table->char('new_user_id', 26)->nullable()->after('user_id');
            });
        }

        if (Schema::hasTable('booking_messages') && !Schema::hasColumn('booking_messages', 'new_sender_id')) {
            Schema::table('booking_messages', function (Blueprint $table) {
                $table->char('new_sender_id', 26)->nullable()->after('sender_id');
            });
        }

        // 4. Generate ULIDs and map relationships (preserving any already generated in previous run)
        $users = DB::table('users')->select('id', 'new_id')->get();
        foreach ($users as $user) {
            $ulid = $user->new_id ?: strtolower((string) Str::ulid());
            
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

        // 5. Drop the old auto-increment and foreign keys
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
            $table->dropColumn('user_id');
            $table->renameColumn('new_user_id', 'user_id');
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Update contact_messages table
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn('user_id');
            $table->renameColumn('new_user_id', 'user_id');
        });
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });

        // Update point_redemptions table
        if (Schema::hasTable('point_redemptions')) {
            Schema::table('point_redemptions', function (Blueprint $table) {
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
                $table->dropColumn('sender_id');
                $table->renameColumn('new_sender_id', 'sender_id');
            });
            Schema::table('booking_messages', function (Blueprint $table) {
                $table->foreign('sender_id')->references('id')->on('users')->onDelete('set null');
            });
        }

        // Re-enable foreign key checks
        if ($isMysql) {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No rollback required as this is a permanent migration to ULID.
    }
};
