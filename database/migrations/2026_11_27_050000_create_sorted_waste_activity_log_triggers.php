<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Pastikan hanya dijalankan pada database MySQL
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // Trigger 1: Otomatis mencatat ke activity_logs setelah pemilahan sampah baru diinput (INSERT)
        DB::unprepared('
            CREATE TRIGGER tr_after_sorted_waste_insert
            AFTER INSERT ON sorted_wastes
            FOR EACH ROW
            BEGIN
                INSERT INTO activity_logs (
                    user_id,
                    floor_id,
                    activity_date,
                    activity_type,
                    description,
                    photo,
                    created_at,
                    updated_at
                ) VALUES (
                    NEW.user_id,
                    NULL,
                    NEW.sorted_date,
                    "sorting",
                    CONCAT("Telah memilah sampah: Organik ", NEW.organic_weight, " kg, Anorganik ", NEW.inorganic_weight, " kg, Residu ", NEW.residue_weight, " kg."),
                    NULL,
                    NOW(),
                    NOW()
                );
            END;
        ');

        // Trigger 2: Otomatis memperbarui activity_logs jika data pemilahan sampah diubah (UPDATE)
        DB::unprepared('
            CREATE TRIGGER tr_after_sorted_waste_update
            AFTER UPDATE ON sorted_wastes
            FOR EACH ROW
            BEGIN
                UPDATE activity_logs
                SET description = CONCAT("Pembaruan pemilahan sampah: Organik ", NEW.organic_weight, " kg, Anorganik ", NEW.inorganic_weight, " kg, Residu ", NEW.residue_weight, " kg."),
                    user_id = NEW.user_id,
                    updated_at = NOW()
                WHERE activity_date = NEW.sorted_date
                  AND activity_type = "sorting"
                  AND user_id = OLD.user_id;
            END;
        ');

        // Trigger 3: Otomatis menghapus catatan di activity_logs jika data pemilahan sampah dihapus (DELETE)
        DB::unprepared('
            CREATE TRIGGER tr_after_sorted_waste_delete
            AFTER DELETE ON sorted_wastes
            FOR EACH ROW
            BEGIN
                DELETE FROM activity_logs
                WHERE user_id = OLD.user_id
                  AND activity_date = OLD.sorted_date
                  AND activity_type = "sorting";
            END;
        ');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared('DROP TRIGGER IF EXISTS tr_after_sorted_waste_insert;');
        DB::unprepared('DROP TRIGGER IF EXISTS tr_after_sorted_waste_update;');
        DB::unprepared('DROP TRIGGER IF EXISTS tr_after_sorted_waste_delete;');
    }
};
