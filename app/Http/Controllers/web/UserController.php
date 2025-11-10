<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;   // ✅ Add this line
use App\Http\Resources\UserResource;
use App\Http\Requests\CreateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
class UserController extends Controller
{
    public function show(string $id)
    {
        return view('admin.users.show');
        
    }

    public function index()
    {
        return view('admin.users.list');
    }

    public function create()
    {
        return view('admin.users.create');
    }


    // ✅ Fixed store() method
    public function store(CreateUserRequest $request) {
        // $validated = $request->validated();  // Data flow: Raw input → Validated array
        // $user = User::create($validated);    // Data flow: Validated → Database → User model
        // return new UserResource($user);      // Data flow: User model → Transformed JSON
       
        $data = $request->validated();
        // dd($data);
        
        return redirect()->back()
                ->with('error', 'Error deleting publisher. Please try again.');
    }

    public function edit(Request $request, $id){
        // $user = User::findOrFail($id);
        return view('admin.users.edit');
    }
}
