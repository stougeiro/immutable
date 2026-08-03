<?php

    use STDW\Immutable\Immutable;


    it('51 creates deep immutable structures', function () {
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

        expect($data->user->name)->toBe('Sidney');
        expect(isset($data->user->name))->toBe(true);
        expect(isset($data->user->fullname))->toBe(false);

        expect($data->user->roles[0])->toBe('admin');
        expect($data->user->roles[1])->toBe('editor');
        expect(isset($data->user->roles))->toBe(true);
        expect(isset($data->user->roles[0]))->toBe(true);
        expect(isset($data->user->roles[1]))->toBe(true);
        expect(isset($data->user->roles[2]))->toBe(false);

        expect(isset($data->user->addresses))->toBe(true);
        expect(isset($data->user->addresses[0]))->toBe(true);
        expect(isset($data->user->addresses[1]))->toBe(true);

        expect($data->user->addresses[0]->type)->toBe('home');
        expect($data->user->addresses[0]->street)->toBe('Rua das Flores, 123');
        expect($data->user->addresses[0]->city)->toBe('São Paulo');
        expect($data->user->addresses[0]->zip)->toBe('01000-000');
        expect(isset($data->user->addresses[0]->type))->toBe(true);
        expect(isset($data->user->addresses[0]->street))->toBe(true);
        expect(isset($data->user->addresses[0]->city))->toBe(true);
        expect(isset($data->user->addresses[0]->zip))->toBe(true);
        expect(isset($data->user->addresses[0]->country))->toBe(false);

        expect(isset($data->user->addresses[2]->type))->toBe(false);

        expect(isset($error->nonExistent->addresses[2]->type))->toBe(false);
    });
