<?php

    /**
     * Returns a nested test data array used across multiple test files.
     *
     * @return array<string, mixed>
     */
    function nestedUserData(): array
    {
        return [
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
        ];
    }
