<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Laravel\Mcp\Exceptions\JsonRpcException;
use Symfony\Component\HttpKernel\Event\RequestEvent;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $getListUser = User::orderBy('id', 'asc')->paginate(10);
        return view('crm.user', [
            'title' => 'Employee',
            'index' => $getListUser
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateInput = $request->validate([
            'name' => 'required',
            'username' => 'required',
            'email' => 'required|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required'
        ]);
        User::create($validateInput);
        return redirect()
            ->route('user.index')
            ->with('success', 'Successfully added new user!');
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
    public function edit(string $id) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validateInput = $request->validate([
            'name' => 'required',
            'username' => 'required',
            'email' => 'required|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8',
            'role' => 'required'
        ]);
        if (empty($validateInput['password'])) {
            unset($validateInput['password']);
        }

        $user->update($validateInput);
        return redirect()
            ->route('user.index')
            ->with('success', 'User data updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()
            ->route('user.index')
            ->with('success', 'User deleted successfully.');
    }

    public function search(Request $request): JsonResponse
    {
        $query = trim((string) $request->input('query', ''));

        if ($query === '') {
            return response()->json([
                'results' => []
            ]);
        }

        $userReponsible = User::query()
            ->where('name', 'like', '%' . $query . '%')
            ->orderBy('name')
            ->limit(10)
            ->get(['id', 'name']);

        return response()->json([
            'results' => $userReponsible->map(function ($userReponsible) {
                return [
                    'id' => $userReponsible->id,
                    'name' => $userReponsible->name
                ];
            }),
        ]);
    }
}
