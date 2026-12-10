<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private const ROLES = ['admin', 'buyer', 'seller', 'courier'];

    private const USER_FIELDS = ['id', 'name', 'email', 'role', 'phone', 'address'];

    /**
     * Menampilkan seluruh pengguna.
     */
    public function index(): JsonResponse
    {
        $users = User::select(
            'id',
            'name',
            'email',
            'role',
            'phone',
            'address',
            'created_at'
        )->latest()->paginate(20);

        return response()->json([
            'success' => true,
            'data'    => $users,
        ], 200);
    }

    /**
     * Menambahkan pengguna baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role'     => ['required', Rule::in(self::ROLES)],
            'phone'    => ['nullable', 'string', 'max:20'],
            'address'  => ['nullable', 'string'],
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
            'phone'    => $validated['phone'] ?? null,
            'address'  => $validated['address'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengguna berhasil ditambahkan.',
            'data'    => $user->only(self::USER_FIELDS),
        ], 201);
    }

    /**
     * Menampilkan detail pengguna.
     */
    public function show(User $user): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $user->only(self::USER_FIELDS),
        ], 200);
    }

    /**
     * Mengubah data pengguna.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name'     => ['sometimes', 'required', 'string', 'max:255'],
            'email'    => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['sometimes', 'nullable', 'string', 'min:8', 'confirmed'],
            'role'     => ['sometimes', 'required', Rule::in(self::ROLES)],
            'phone'    => ['sometimes', 'nullable', 'string', 'max:20'],
            'address'  => ['sometimes', 'nullable', 'string'],
        ]);

        $adminId = $request->user()->id;

        if ($user->id === $adminId && isset($validated['role']) && $validated['role'] !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Kamu tidak dapat mengubah role akun admin sendiri.',
            ], 422);
        }

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data pengguna berhasil diperbarui.',
            'data'    => $user->only(self::USER_FIELDS),
        ], 200);
    }

    /**
     * Menghapus pengguna.
     */
    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($user->id === $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Kamu tidak dapat menghapus akun sendiri.',
            ], 422);
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return response()->json([
                'success' => false,
                'message' => 'Admin terakhir tidak dapat dihapus.',
            ], 422);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pengguna berhasil dihapus.',
        ], 200);
    }
}
