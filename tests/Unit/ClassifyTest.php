<?php

    use STDW\Immutable\Immutable;
    use STDW\Immutable\Exception\ImmutableException;


    class TestableImmutable extends Immutable
    {
        public function testableIsList(): bool
        { return parent::isList(); }

        public function testableIsAssoc(): bool
        { return parent::isAssoc(); }

        public function testableClassify(array $array): string
        { return parent::classify($array); }
    }


    it('11 classifies lists correctly', function () {
        $array = [10, 20, 30];
        $test = new TestableImmutable($array);

        expect($test->testableIsList())->toBeTrue();
        expect($test->testableIsAssoc())->toBeFalse();
        expect($test->testableClassify($array))->toBe('list');
    });

    it('12 classifies objects correctly', function () {
        $array = [
            'name' => 'Sidney',
            'email' => 'sidney@example.com'
        ];
        $test = new TestableImmutable($array);

        expect($test->testableIsAssoc())->toBeTrue();
        expect($test->testableIsList())->toBeFalse();
        expect($test->testableClassify($array))->toBe('assoc');
    });

    it('13 detects mixed arrays', function () {
        $array = ['x', 'name' => 'Sidney'];

        expect(fn() => new Immutable($array))
            ->toThrow(ImmutableException::class);
    });
