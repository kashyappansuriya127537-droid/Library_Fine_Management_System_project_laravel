<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class LibraryFine extends Model {
 use HasFactory;
 protected $fillable=['student_name','enrollment_no','book_name','fine_amount','due_date','status','remarks'];
 protected $casts=['due_date'=>'date','fine_amount'=>'decimal:2'];
}
