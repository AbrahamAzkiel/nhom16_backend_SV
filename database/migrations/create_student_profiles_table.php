Schema::create('student_profiles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('student_code')->unique();
    $table->string('full_name');
    $table->date('date_of_birth')->nullable();
    $table->string('gender')->nullable();
    $table->string('phone')->nullable();
    $table->string('class')->nullable();
    $table->string('faculty')->nullable();
    $table->timestamps();
});