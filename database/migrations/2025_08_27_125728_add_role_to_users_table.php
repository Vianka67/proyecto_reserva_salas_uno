public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('role')->default('estudiante'); // valores: admin, docente, estudiante
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('role');
    });
}
