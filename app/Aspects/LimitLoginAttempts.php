<?php

namespace App\Aspects;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
class LimitLoginAttempts
{
    public string $role;

    public function __construct(string $role)
    {
        $this->role = $role;
    }

     public function handle()
    {

        return null;
    }
}

