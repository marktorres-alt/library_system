<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
            'role' => ['required', 'string', 'in:librarian,assistant,borrower'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
        ])->validate();

        // Generate membership ID based on role - optimized query
        $rolePrefixes = [
            'librarian' => 'LIB', 
            'assistant' => 'AST',
            'borrower' => 'BOR'
        ];
        $rolePrefix = $rolePrefixes[$input['role']] ?? 'USR';
        $userCount = User::max('id') ?? 0;
        $membershipId = 'DESTINY-' . $rolePrefix . '-' . str_pad($userCount + 1, 4, '0', STR_PAD_LEFT);

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'role' => $input['role'], // Use the role from form
            'phone' => $input['phone'] ?? null,
            'address' => $input['address'] ?? null,
            'membership_date' => now(),
            'membership_expiry' => now()->addYear(),
            'is_active' => true,
            'membership_id' => $membershipId,
        ]);
    }
}
