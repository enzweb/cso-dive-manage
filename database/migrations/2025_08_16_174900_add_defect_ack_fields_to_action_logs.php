. <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('action_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('action_logs', 'acknowledged_by')) {
                $table->unsignedInteger('acknowledged_by')->nullable()->after('created_by');
                $table->index('acknowledged_by');
            }
            if (!Schema::hasColumn('action_logs', 'acknowledged_at')) {
                $table->dateTime('acknowledged_at')->nullable()->after('acknowledged_by');
            }
            if (!Schema::hasColumn('action_logs', 'is_acknowledged')) {
                $table->boolean('is_acknowledged')->default(false)->after('acknowledged_at');
                $table->index('is_acknowledged');
            }
            if (!Schema::hasColumn('action_logs', 'acknowledgement_notes')) {
                $table->text('acknowledgement_notes')->nullable()->after('note');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('action_logs', function (Blueprint $table) {
            if (Schema::hasColumn('action_logs', 'acknowledged_by')) {
                $table->dropIndex(['acknowledged_by']);
                $table->dropColumn('acknowledged_by');
            }
            if (Schema::hasColumn('action_logs', 'acknowledged_at')) {
                $table->dropColumn('acknowledged_at');
            }
            if (Schema::hasColumn('action_logs', 'is_acknowledged')) {
                $table->dropIndex(['is_acknowledged']);
                $table->dropColumn('is_acknowledged');
            }
            if (Schema::hasColumn('action_logs', 'acknowledgement_notes')) {
                $table->dropColumn('acknowledgement_notes');
            }
        });
    }
};
