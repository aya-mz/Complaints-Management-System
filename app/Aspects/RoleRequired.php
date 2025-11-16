<?php

namespace App\Aspects;

use Attribute;

#[Attribute(Attribute::TARGET_ALL)]
class RoleRequired
{
    public string $role;

    public function __construct(string $role)
    {
        $this->role = $role;
    }

     public function before()
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['message'=>'Unauthorized'],403);
            // abort(403, 'Unauthorized');
        }

        $roleClassMap = [
            'admin' => \App\Models\admin::class,
            'employee' => \App\Models\employee::class,
            'user' => \App\Models\User::class,
        ];

        if (!isset($roleClassMap[$this->role])) {
            return response()->json(['message'=>'Invalid role defined in RoleRequired attribute'],500);
            // abort(500, "Invalid role defined in RoleRequired attribute");
        }

        if (get_class($user) !== $roleClassMap[$this->role]) {
            return response()->json(['message'=>'Forbidden: insufficient role'],403);
            // abort(403, 'Forbidden: insufficient role');
        }
        return null;
    }
}

