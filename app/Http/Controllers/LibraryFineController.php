<?php
namespace App\Http\Controllers;
use App\Models\LibraryFine;
use Illuminate\Http\Request;
class LibraryFineController extends Controller {
 public function index(Request $request) {
  $q=LibraryFine::query();
  if($request->filled('search')) $q->where(function($x) use($request){$x->where('student_name','like','%'.$request->search.'%')->orWhere('enrollment_no','like','%'.$request->search.'%')->orWhere('book_name','like','%'.$request->search.'%');});
  if($request->filled('status')) $q->where('status',$request->status);
  $fines=$q->latest()->paginate(10)->withQueryString();
  return view('fines.index',['fines'=>$fines,'total'=>LibraryFine::count(),'pending'=>LibraryFine::where('status','Pending')->sum('fine_amount'),'paid'=>LibraryFine::where('status','Paid')->sum('fine_amount')]);
 }
 public function create(){return view('fines.create',['fine'=>new LibraryFine]);}
 public function store(Request $r){$data=$this->validated($r);LibraryFine::create($data);return redirect()->route('fines.index')->with('success','Fine record added successfully.');}
 public function edit(LibraryFine $fine){return view('fines.edit',compact('fine'));}
 public function update(Request $r,LibraryFine $fine){$fine->update($this->validated($r));return redirect()->route('fines.index')->with('success','Fine record updated successfully.');}
 public function destroy(LibraryFine $fine){$fine->delete();return redirect()->route('fines.index')->with('success','Fine record deleted successfully.');}
 private function validated(Request $r){return $r->validate([
  'student_name'=>'required|string|max:100','enrollment_no'=>'required|string|max:30',
  'book_name'=>'required|string|max:150','fine_amount'=>'required|numeric|min:0.01|max:999999',
  'due_date'=>'required|date','status'=>'required|in:Pending,Paid','remarks'=>'nullable|string|max:500'
 ]);}
}
