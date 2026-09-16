<?php

    use STDW\Immutable\Immutable;


    beforeEach(function () {
        $this->data = Immutable::fromArray(nestedUserData());
    });


    it('51 accesses nested properties correctly', function () {
        expect($this->data->user->name)->toBe('Sidney');
        expect($this->data->user->roles[0])->toBe('admin');
        expect($this->data->user->roles[1])->toBe('editor');
        expect($this->data->user->addresses[0]->type)->toBe('home');
        expect($this->data->user->addresses[0]->street)->toBe('Rua das Flores, 123');
        expect($this->data->user->addresses[0]->city)->toBe('São Paulo');
        expect($this->data->user->addresses[0]->zip)->toBe('01000-000');
    });

    it('52 isset returns true for existing nested properties', function () {
        expect(isset($this->data->user->name))->toBe(true);
        expect(isset($this->data->user->roles))->toBe(true);
        expect(isset($this->data->user->roles[0]))->toBe(true);
        expect(isset($this->data->user->roles[1]))->toBe(true);
        expect(isset($this->data->user->addresses))->toBe(true);
        expect(isset($this->data->user->addresses[0]))->toBe(true);
        expect(isset($this->data->user->addresses[1]))->toBe(true);
        expect(isset($this->data->user->addresses[0]->type))->toBe(true);
        expect(isset($this->data->user->addresses[0]->street))->toBe(true);
    });

    it('53 isset returns false for non-existent nested properties', function () {
        expect(isset($this->data->user->fullname))->toBe(false);
        expect(isset($this->data->user->roles[2]))->toBe(false);
        expect(isset($this->data->user->addresses[0]->country))->toBe(false);
        expect(isset($this->data->user->addresses[2]->type))->toBe(false);
    });

    it('54 non-existent root properties return null via __get', function () {
        expect($this->data->nonExistent)->toBeNull();
        expect($this->data->user->nonExistent)->toBeNull();
    });
