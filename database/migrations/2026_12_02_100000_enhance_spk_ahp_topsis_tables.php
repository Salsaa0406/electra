<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('criteria', function (Blueprint $table) {
            if (!Schema::hasColumn('criteria', 'is_default')) {
                $table->boolean('is_default')->default(false)->after('field');
            }
            if (!Schema::hasColumn('criteria', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('is_default');
            }
            if (!Schema::hasColumn('criteria', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('is_active');
            }
        });

        Schema::table('alternatives', function (Blueprint $table) {
            if (!Schema::hasColumn('alternatives', 'code')) {
                $table->string('code', 20)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('alternatives', 'is_default')) {
                $table->boolean('is_default')->default(false)->after('charging_time');
            }
            if (!Schema::hasColumn('alternatives', 'is_selected')) {
                $table->boolean('is_selected')->default(true)->after('is_default');
            }

            $table->decimal('vehicle_price', 12, 2)->nullable()->change();
            $table->decimal('battery_capacity', 10, 2)->nullable()->change();
            $table->integer('range_km')->nullable()->change();
            $table->integer('horsepower')->nullable()->change();
            $table->integer('seating_capacity')->nullable()->change();
            $table->integer('charging_time')->nullable()->change();
        });

        if (!Schema::hasTable('alternative_values')) {
            Schema::create('alternative_values', function (Blueprint $table) {
                $table->id();
                $table->foreignId('alternative_id')->constrained('alternatives')->cascadeOnDelete();
                $table->foreignId('criterion_id')->constrained('criteria')->cascadeOnDelete();
                $table->decimal('value', 16, 4);
                $table->timestamps();

                $table->unique(['alternative_id', 'criterion_id']);
            });
        }

        if (!Schema::hasTable('ahp_comparisons')) {
            Schema::create('ahp_comparisons', function (Blueprint $table) {
                $table->id();
                $table->foreignId('criterion_row_id')->constrained('criteria')->cascadeOnDelete();
                $table->foreignId('criterion_col_id')->constrained('criteria')->cascadeOnDelete();
                $table->string('ratio_label', 10);
                $table->decimal('value', 14, 8);
                $table->timestamps();

                $table->unique(['criterion_row_id', 'criterion_col_id']);
            });
        }

        if (!Schema::hasTable('decision_states')) {
            Schema::create('decision_states', function (Blueprint $table) {
                $table->id();
                $table->string('mode', 20)->nullable();
                $table->string('alternative_mode', 20)->nullable();
                $table->decimal('ahp_lambda_max', 14, 6)->nullable();
                $table->decimal('ahp_ci', 14, 6)->nullable();
                $table->decimal('ahp_ri', 14, 6)->nullable();
                $table->decimal('ahp_cr', 14, 6)->nullable();
                $table->boolean('ahp_is_consistent')->default(false);
                $table->timestamp('ahp_calculated_at')->nullable();
                $table->json('ahp_details')->nullable();
                $table->timestamp('topsis_calculated_at')->nullable();
                $table->timestamps();
            });
        }

        // Backfill existing data non-destructively
        $defaultFieldMap = [
            'C1' => ['field' => 'vehicle_price', 'order' => 1],
            'C2' => ['field' => 'battery_capacity', 'order' => 2],
            'C3' => ['field' => 'range_km', 'order' => 3],
            'C4' => ['field' => 'horsepower', 'order' => 4],
            'C5' => ['field' => 'seating_capacity', 'order' => 5],
            'C6' => ['field' => 'charging_time', 'order' => 6],
        ];

        $criteriaRows = DB::table('criteria')->orderBy('id')->get();
        foreach ($criteriaRows as $idx => $criterion) {
            $updates = [];
            if (isset($defaultFieldMap[$criterion->code])) {
                $meta = $defaultFieldMap[$criterion->code];
                if (empty($criterion->field)) {
                    $existsField = DB::table('criteria')
                        ->where('field', $meta['field'])
                        ->where('id', '!=', $criterion->id)
                        ->exists();
                    if (!$existsField) {
                        $updates['field'] = $meta['field'];
                    }
                }
                $updates['is_default'] = true;
                $updates['sort_order'] = $meta['order'];
            } else {
                $num = (int) preg_replace('/\D/', '', (string) $criterion->code);
                $updates['sort_order'] = $num > 0 ? $num : ($idx + 1);
            }

            if (!empty($updates)) {
                DB::table('criteria')->where('id', $criterion->id)->update($updates);
            }
        }

        $alternativesRows = DB::table('alternatives')->orderBy('id')->get();
        $counter = 1;
        foreach ($alternativesRows as $alternative) {
            if (empty($alternative->code)) {
                $code = 'A' . $counter;
                while (DB::table('alternatives')->where('code', $code)->where('id', '!=', $alternative->id)->exists()) {
                    $counter++;
                    $code = 'A' . $counter;
                }
                DB::table('alternatives')->where('id', $alternative->id)->update([
                    'code' => $code,
                    'is_default' => true,
                    'is_selected' => true,
                ]);
                $counter++;
            }
        }

        // Backfill alternative_values for existing alternatives x criteria with field
        $criteriaWithField = DB::table('criteria')->whereNotNull('field')->get();
        $allAlternatives = DB::table('alternatives')->get();
        $now = now();

        foreach ($allAlternatives as $alternative) {
            foreach ($criteriaWithField as $criterion) {
                $field = $criterion->field;
                if (property_exists($alternative, $field) && $alternative->$field !== null) {
                    DB::table('alternative_values')->updateOrInsert(
                        [
                            'alternative_id' => $alternative->id,
                            'criterion_id' => $criterion->id,
                        ],
                        [
                            'value' => (float) $alternative->$field,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]
                    );
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('decision_states');
        Schema::dropIfExists('ahp_comparisons');
        Schema::dropIfExists('alternative_values');

        Schema::table('alternatives', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn(['code', 'is_default', 'is_selected']);
        });

        Schema::table('criteria', function (Blueprint $table) {
            $table->dropColumn(['is_default', 'is_active', 'sort_order']);
        });
    }
};
