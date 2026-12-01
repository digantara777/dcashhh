<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('legal_name')->nullable();
            $table->string('business_type')->nullable();
            $table->foreignId('owner_user_id')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->text('address')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('tax_id')->nullable();
            $table->string('timezone')->default('Asia/Jakarta');
            $table->string('currency', 3)->default('IDR');
            $table->string('locale', 10)->default('id');
            $table->string('status')->default('active');
            $table->string('onboarding_status')->default('pending');
            $table->unsignedTinyInteger('onboarding_step')->default(0);
            $table->timestamp('last_activity_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'created_at']);
        });

        Schema::create('tenant_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role')->default('business_owner');
            $table->string('status')->default('active');
            $table->boolean('is_owner')->default(false);
            $table->timestamp('last_accessed_at')->nullable();
            $table->timestamps();
            $table->unique(['tenant_id', 'user_id']);
            $table->index(['user_id', 'status']);
        });

        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('monthly_price')->default(0);
            $table->unsignedBigInteger('annual_price')->default(0);
            $table->unsignedInteger('trial_days')->default(14);
            $table->unsignedInteger('max_outlets')->nullable();
            $table->unsignedInteger('max_users')->nullable();
            $table->unsignedInteger('max_products')->nullable();
            $table->unsignedInteger('max_transactions')->nullable();
            $table->unsignedBigInteger('storage_limit_bytes')->nullable();
            $table->unsignedInteger('api_requests_per_month')->nullable();
            $table->json('features')->nullable();
            $table->string('support_level')->default('standard');
            $table->boolean('is_visible')->default(true);
            $table->string('status')->default('active');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained('subscription_plans')->restrictOnDelete();
            $table->string('status')->default('trial');
            $table->string('billing_interval')->default('monthly');
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('next_billing_at')->nullable();
            $table->timestamp('grace_ends_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->index(['tenant_id', 'status']);
            $table->index(['status', 'next_billing_at']);
        });

        Schema::create('tenant_usage_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->date('period_start');
            $table->date('period_end');
            $table->unsignedInteger('users_count')->default(0);
            $table->unsignedInteger('outlets_count')->default(0);
            $table->unsignedInteger('products_count')->default(0);
            $table->unsignedInteger('transactions_count')->default(0);
            $table->unsignedBigInteger('storage_bytes')->default(0);
            $table->unsignedInteger('api_requests')->default(0);
            $table->timestamps();
            $table->unique(['tenant_id', 'period_start', 'period_end']);
        });

        Schema::create('tenant_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('email');
            $table->string('role')->default('cashier');
            $table->string('token', 64)->unique();
            $table->timestamp('expires_at');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();
            $table->unique(['tenant_id', 'email']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->after('id')->index();
            $table->foreignId('current_outlet_id')->nullable()->after('tenant_id')->index();
            $table->string('platform_role')->nullable()->after('locale');
            $table->string('status')->default('active')->after('platform_role');
            $table->timestamp('last_activity_at')->nullable();
        });

        foreach ([
            'outlets', 'warehouses', 'products', 'categories', 'customers', 'suppliers',
            'transactions', 'transaction_details', 'carts', 'settings', 'audit_logs',
        ] as $tableName) {
            if (! Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'tenant_id')) {
                continue;
            }
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $table->foreignId('tenant_id')->nullable()->after('id')->index();
                $table->index(['tenant_id', 'created_at']);
            });
        }

        $owner = DB::table('users')->orderBy('id')->first();
        $ownerId = $owner?->id;

        $tenantId = DB::table('tenants')->insertGetId([
            'slug' => 'legacy-business',
            'name' => 'Legacy Business',
            'owner_user_id' => $ownerId,
            'email' => $owner?->email,
            'timezone' => 'Asia/Jakarta',
            'currency' => 'IDR',
            'locale' => 'id',
            'status' => 'active',
            'onboarding_status' => 'completed',
            'onboarding_step' => 7,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($ownerId) {
            DB::table('tenant_memberships')->insertOrIgnore([
                'tenant_id' => $tenantId,
                'user_id' => $ownerId,
                'role' => 'business_owner',
                'status' => 'active',
                'is_owner' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('users')->whereNull('tenant_id')->update(['tenant_id' => $tenantId]);

        foreach ([
            'outlets', 'warehouses', 'products', 'categories', 'customers', 'suppliers',
            'transactions', 'transaction_details', 'carts', 'settings', 'audit_logs',
        ] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'tenant_id')) {
                DB::table($tableName)->whereNull('tenant_id')->update(['tenant_id' => $tenantId]);
            }
        }
    }

    public function down(): void
    {
        foreach ([
            'outlets', 'warehouses', 'products', 'categories', 'customers', 'suppliers',
            'transactions', 'transaction_details', 'carts', 'settings', 'audit_logs',
        ] as $tableName) {
            if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, 'tenant_id')) {
                continue;
            }
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $table->dropIndex([$tableName . '_tenant_id_created_at_index']);
                $table->dropIndex([$tableName . '_tenant_id_index']);
                $table->dropColumn('tenant_id');
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropIndex(['tenant_id']);
                $table->dropIndex(['current_outlet_id']);
                $table->dropColumn(['tenant_id', 'current_outlet_id', 'platform_role', 'status', 'last_activity_at']);
            });
        }

        foreach (['tenant_invitations', 'tenant_usage_metrics', 'subscriptions', 'subscription_plans', 'tenant_memberships', 'tenants'] as $tableName) {
            Schema::dropIfExists($tableName);
        }
    }
};
