<?php

namespace App\Http\Controllers;

use App\Models\candidates;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    public function index(){
        $candidates = candidates::all();
        return view('index', compact('candidates'));
    }

    public function store(Request $request){
        $validated = $request->validate([
            'first_name' => 'required|string',
            'middle_name' => 'nullable|string',
            'last_name' => 'required|string',
            'gender' => 'required|in:Male,Female',
            'address' => 'required|string',
            'position' => 'required|string',
            'party' => 'required|string'
        ]);

        candidates::create($validated);
        return redirect('/candidates')->with('success', 'Candidate added successfully!');
    }

    public function edit($id){
        $candidate = candidates::find($id);
        if(!$candidate){
            return redirect('/candidates')->with('error', 'Candidate not found!');
        }
        return view('edit', compact('candidate'));
    }

    public function update(Request $request, $id){
        $candidate = candidates::find($id);
        if(!$candidate){
            return redirect('/candidates')->with('error', 'Candidate not found!');
        }

        $validated = $request->validate([
            'first_name' => 'required|string',
            'middle_name' => 'nullable|string',
            'last_name' => 'required|string',
            'gender' => 'required|in:Male,Female',
            'address' => 'required|string',
            'position' => 'required|string',
            'party' => 'required|string'
        ]);

        $candidate->update($validated);
        return redirect('/candidates')->with('success', 'Candidate updated successfully!');
    }

    public function destroy($id){
        $candidate = candidates::find($id);
        if(!$candidate){
            return redirect('/candidates')->with('error', 'Candidate not found!');
        }

        $candidate->delete();
        return redirect('/candidates')->with('success', 'Candidate deleted successfully!');
    }

    public function search(Request $request){
        $search = $request->get('search', '');
        $candidates = candidates::where('first_name', 'like', "%$search%")
                                ->orWhere('middle_name', 'like', "%$search%")
                                ->orWhere('last_name', 'like', "%$search%")
                                ->orWhere('position', 'like', "%$search%")
                                ->orWhere('party', 'like', "%$search%")
                                ->get();
        return view('index', compact('candidates'));
    }
}
