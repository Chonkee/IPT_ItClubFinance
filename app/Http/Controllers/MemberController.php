<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = Member::with('user')->paginate(10);
        return view('members.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('members.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_email' => 'required|string',
            'student_id' => 'required|string|unique:members,student_id',
            'course' => 'required|string',
            'year_level' => 'required|string',
            'status' => 'required|in:active,inactive',
        ]);

        $userInput = $data['user_email'];

        if (filter_var($userInput, FILTER_VALIDATE_EMAIL)) {
            $user = User::firstOrCreate(
                ['email' => $userInput],
                ['name' => explode('@', $userInput)[0], 'password' => Hash::make('password')]
            );
        } else {
            $user = User::firstOrCreate(
                ['name' => $userInput],
                ['email' => $userInput . '@example.com', 'password' => Hash::make('password')]
            );
        }

        $member = Member::create([
            'user_id' => $user->id,
            'student_id' => $data['student_id'],
            'course' => $data['course'],
            'year_level' => $data['year_level'],
            'status' => $data['status'],
        ]);

        return redirect()->route('members.index')->with('success', 'Member added successfully.');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
