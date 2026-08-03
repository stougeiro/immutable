<?php

    use STDW\Immutable\Immutable;


    it('61 converts a list immutable back to a plain array', function () {
        $list = Immutable::fromArray([10, 20, 30]);

        $array = $list->toArray();

        expect($array)->toBe([10, 20, 30]);
        expect(array_is_list($array))->toBeTrue();
    });

    it('62 converts an object immutable back to an associative array', function () {
        $obj = Immutable::fromArray([
            'name' => 'Sidney',
            'email' => 'sidney@example.com',
        ]);

        $array = $obj->toArray();

        expect($array)->toBe([
            'name' => 'Sidney',
            'email' => 'sidney@example.com',
        ]);
        expect(array_is_list($array))->toBeFalse();
    });

    it('63 converts nested immutable structures to nested arrays', function () {
        $data = Immutable::fromArray([
            'user' => [
                'name' => 'Sidney',
                'roles' => ['admin', 'editor'],
            ],
        ]);

        $array = $data->toArray();

        expect($array)->toBe([
            'user' => [
                'name' => 'Sidney',
                'roles' => ['admin', 'editor'],
            ],
        ]);

        expect($array['user']['roles'][0])->toBe('admin');
    });

    it('64 does not leak internal references when using toArray', function () {
        $data = Immutable::fromArray([
            'numbers' => [1, 2, 3],
        ]);

        $array = $data->toArray();

        $array['numbers'][0] = 999;

        // original immutable must remain unchanged
        $original = $data->toArray();

        expect($original['numbers'][0])->toBe(1);
    });
