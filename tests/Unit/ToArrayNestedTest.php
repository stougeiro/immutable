<?php

    use STDW\Immutable\Immutable;


    it('71 converts nested immutable objects to arrays using chained access', function () {
        $data = Immutable::fromArray([
            'user' => [
                'name' => 'Sidney',
                'roles' => ['admin', 'editor'],
                'addresses' => [
                    [
                        'type' => 'home',
                        'street' => 'Rua das Flores, 123',
                        'city' => 'São Paulo',
                        'zip' => '01000-000',
                    ],
                    [
                        'type' => 'work',
                        'street' => 'Av. Central, 456',
                        'city' => 'Rio de Janeiro',
                        'zip' => '20000-000',
                    ],
                ],
            ],
        ]);

        // user object → array
        $userArray = $data->user->toArray();

        expect($userArray)->toBe([
            'name' => 'Sidney',
            'roles' => ['admin', 'editor'],
            'addresses' => [
                [
                    'type' => 'home',
                    'street' => 'Rua das Flores, 123',
                    'city' => 'São Paulo',
                    'zip' => '01000-000',
                ],
                [
                    'type' => 'work',
                    'street' => 'Av. Central, 456',
                    'city' => 'Rio de Janeiro',
                    'zip' => '20000-000',
                ],
            ],
        ]);

        // addresses list → array
        $addressesArray = $data->user->addresses->toArray();

        expect($addressesArray)->toBe([
            [
                'type' => 'home',
                'street' => 'Rua das Flores, 123',
                'city' => 'São Paulo',
                'zip' => '01000-000',
            ],
            [
                'type' => 'work',
                'street' => 'Av. Central, 456',
                'city' => 'Rio de Janeiro',
                'zip' => '20000-000',
            ],
        ]);

        // deep access still works
        expect($data->user->addresses[0]->type)->toBe('home');
        expect($data->user->addresses[1]->city)->toBe('Rio de Janeiro');
    });

    it('72 throws when calling toArray on a list item that is not immutable', function () {
        $data = Immutable::fromArray([
            'roles' => [
                [
                    'name' => 'admin',
                    'permissions' => ['read', 'write'],
                ],
                [
                    'name' => 'editor',
                    'permissions' => ['read'],
                ],
            ],
        ]);

        // roles[0]->name is NOT immutable → Error
        expect(fn() => $data->roles[0]->name->toArray())
            ->toThrow(Error::class);
    });
