
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menambahkan kode unik untuk identitas menu. */
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->string('code', 30)
                ->unique()
                ->after('id');
        });
    }

    /** Menghapus kolom kode menu ketika migration dibatalkan. */
    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn('code');
        });
    }
};
