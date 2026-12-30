<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;

class PassportClientSeeder extends Seeder
{
    /**
     * Create the personal access client each API user provider needs to issue tokens.
     */
    public function run(ClientRepository $clients): void
    {
        foreach (['customer', 'admin'] as $provider) {
            $hasClient = Passport::client()->newQuery()
                ->where('provider', $provider)
                ->where('revoked', false)
                ->get()
                ->contains(fn ($client) => $client->hasGrantType('personal_access'));

            if (! $hasClient) {
                $clients->createPersonalAccessGrantClient("{$provider} personal access", $provider);
            }
        }
    }
}
