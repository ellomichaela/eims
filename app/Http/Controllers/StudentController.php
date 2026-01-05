<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Hash;
use Illuminate\Database\QueryException;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();

        return view('president.student',compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
     
        $student = new Student([

            'name' => $request->get('name'),
            'gender' => $request->get('gender'),
            'grade_level' => $request->get('grade_level'),
            'gender' => $request->get('gender'),
            'division' => $request->get('division'),
            'status' => $request->get('status'),
        ]); 

      
        $student->save();   

        return redirect()->route('students.index')
                        ->with('success','Student created successfully.');
    }


     public function import(Request $request)
     {
         $request->validate([
             'file' => 'required|mimes:csv,txt',
         ]);
     
         $file = $request->file('file');
         $filePath = $file->getRealPath();
     
         // Open the file for reading
         if (($handle = fopen($filePath, 'r')) !== FALSE) {
             // Get the header row
             $header = fgetcsv($handle);
     
             while (($data = fgetcsv($handle)) !== FALSE) {
                 // Check if the header and data row have the same number of elements
                 if (count($header) != count($data)) {
                     continue; // Skip the row if they don't match
                 }
     
                $row = array_combine($header, $data);
                $importedNames[] = $row['name']; // Track the names in the file
     
                 // Check if the student with the same name exists
                 $student = Student::where('name', $row['name'])->first();
     
                 if ($student) {
                     // Update existing student's contact, grade_level, address and division
                     $student->update([
                        
                        'grade_level' => $row['grade_level'],
                        'division' => $row['division'],
                        'gender' => $row['gender'],
                        'status' => 'active' // Set to active
                     ]);
                 } else {
                     // Insert new student
                     Student::create([
                        'name' => $row['name'],
                        'grade_level' => $row['grade_level'],
                        'division' => $row['division'],
                        'gender' => $row['gender'],
                        'status' => 'active' // Set to inactive
                     ]);
                 }
             }
             fclose($handle);
         }

        // After processing the import file, mark other students in the same division as inactive
            if (!empty($importedNames)) {
                $division = $row['division'] ?? null; // Assuming division is consistent in the file
                if ($division) {
                    Student::where('division', $division)
                        ->whereNotIn('name', $importedNames)
                        ->update(['status' => 'inactive']);
                }
            }
     
         return redirect()->back()->with('successimport', 'Students imported successfully!');
     }
     

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $student = Student::find($id);
        return view('president.student-edit',compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $student = Student::find($id);
        $student->name = $request->input('name');
        $student->gender = $request->input('gender');
        $student->grade_level = $request->input('grade_level');
        $student->division = $request->input('division');
        $student->status = $request->input('status');
        $student->update();

        return redirect()->back()->with('success-edit','Student Has Been updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) 
    {
        try {
       
            $student= Student::find($id);
            $student->delete();
            return redirect()->back();
        } catch (QueryException $e) {
            // Check if the error code corresponds to a foreign key constraint violation
            if ($e->getCode() == '23000') {
                // Redirect back with an error message
                return redirect()->back()->with('error', 'Cannot delete this record because it is referenced by another record.');
            }
    
            // If it's another type of error, rethrow it
            throw $e;
        }
    }
}
