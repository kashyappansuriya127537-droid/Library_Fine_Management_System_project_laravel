<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('library_fines',function(Blueprint $t){$t->id();$t->string('student_name',100);$t->string('enrollment_no',30);$t->string('book_name',150);$t->decimal('fine_amount',10,2);$t->date('due_date');$t->enum('status',['Pending','Paid'])->default('Pending');$t->text('remarks')->nullable();$t->timestamps();});}public function down():void{Schema::dropIfExists('library_fines');}};
