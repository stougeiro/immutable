<?php

    use STDW\Immutable\Immutable;


    it('51 accesses nested properties correctly', function () {
        $data = Immutable::fromArray(nestedUserData());

        expect($data->user->name)->toBe('Sidney');
        expect($data->user->roles[0])->toBe('admin');
        expect($data->user->roles[1])->toBe('editor');
        expect($data->user->addresses[0]->type)->toBe('home');
        expect($data->user->addresses[0]->street)->toBe('Rua das Flores, 123');
        expect($data->user->addresses[0]->city)->toBe('São Paulo');
        expect($data->user->addresses[0]->zip)->toBe('01000-000');
    });

    it('52 isset returns true for existing nested properties', function () {
        $data = Immutable::fromArray(nestedUserData());

        expect(isset($data->user->name))->toBe(true);
        expect(isset($data->user->roles))->toBe(true);
        expect(isset($data->user->roles[0]))->toBe(true);
        expect(isset($data->user->roles[1]))->toBe(true);
        expect(isset($data->user->addresses))->toBe(true);
        expect(isset($data->user->addresses[0]))->toBe(true);
        expect(isset($data->user->addresses[1]))->toBe(true);
        expect(isset($data->user->addresses[0]->type))->toBe(true);
        expect(isset($data->user->addresses[0]->street))->toBe(true);
    });

    it('53 isset returns false for non-existent nested properties', function () {
        $data = Immutable::fromArray(nestedUserData());

        expect(isset($data->user->fullname))->toBe(false);
        expect(isset($data->user->roles[2]))->toBe(false);
        expect(isset($data->user->addresses[0]->country))->toBe(false);
        expect(isset($data->user->addresses[2]->type))->toBe(false);
    });

    it('54 non-existent root properties return null via __get', function () {
        $data = Immutable::fromArray(nestedUserData());

        expect($data->nonExistent)->toBeNull();
        expect($data->user->nonExistent)->toBeNull();
    });
