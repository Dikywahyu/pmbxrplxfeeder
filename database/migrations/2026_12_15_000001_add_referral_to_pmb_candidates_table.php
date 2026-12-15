<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pmb_candidates', function (Blueprint $table) {
            if (! Schema::hasColumn('pmb_candidates', 'referral_id')) {
                $table->foreignId('referral_id')->nullable()->after('user_id')->constrained('pmb_referrals')->nullOnDelete();
            }
            if (! Schema::hasColumn('pmb_candidates', 'referral_by')) {
                $table->foreignId('referral_by')->nullable()->after('referral_id')->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pmb_candidates', function (Blueprint $table) {
            if (Schema::hasColumn('pmb_candidates', 'referral_by')) {
                $table->dropConstrainedForeignId('referral_by');
            }
            if (Schema::hasColumn('pmb_candidates', 'referral_id')) {
                $table->dropConstrainedForeignId('referral_id');
            }
        });
    }
};
