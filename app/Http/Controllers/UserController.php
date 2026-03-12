<?php   
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // GET /api/users — list all users (admin only)
    public function index()
    {
        return response()->json(
            User::orderBy('created_at', 'desc')->get()
        );
    }

    // POST /api/users — create a new user (admin only)
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,cashier,customer',
        ]);

        $user = User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'role'      => $data['role'],
            'is_active' => true,
        ]);

        return response()->json($user, 201);
    }

    // PATCH /api/users/{user} — update role or is_active (admin only)
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role'      => 'sometimes|in:admin,cashier,customer',
            'is_active' => 'sometimes|boolean',
        ]);

        $user->update($data);
        return response()->json($user);
    }

    // DELETE /api/users/{user} — delete user (admin only)
    public function destroy(User $user)
    {
        // Prevent deleting yourself
        if ($user->id === request()->user()->id) {
            return response()->json(['message' => 'You cannot delete your own account.'], 422);
        }
        $user->delete();
        return response()->json(['message' => 'User deleted.']);
    }
}
