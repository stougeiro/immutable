<?php

    use STDW\Immutable\Immutable;


    it('P8 property access is fast', function () {
        $obj = Immutable::fromArray([
            'name' => 'Sidney',
            'email' => 'test@example.com',
            'age' => 30,
        ]);

        $iterations = 100_000;

        $start = hrtime(true);
        for ($i = 0; $i < $iterations; $i++) {
            $name = $obj->name;
            $email = $obj->email;
            $age = $obj->age;
        }
        $elapsed = (hrtime(true) - $start) / 1e6;

        // 300k property accesses should complete in under 500ms
        expect($elapsed)->toBeLessThan(500);
    });

    it('P9 index access is fast', function () {
        $list = Immutable::fromArray([10, 20, 30, 40, 50]);

        $iterations = 100_000;

        $start = hrtime(true);
        for ($i = 0; $i < $iterations; $i++) {
            $a = $list[0];
            $b = $list[1];
            $c = $list[2];
            $d = $list[3];
            $e = $list[4];
        }
        $elapsed = (hrtime(true) - $start) / 1e6;

        // 500k index accesses should complete in under 500ms
        expect($elapsed)->toBeLessThan(500);
    });

    it('P10 nested property access chain is fast', function () {
        $data = Immutable::fromArray(nestedUserData());

        $iterations = 50_000;

        $start = hrtime(true);
        for ($i = 0; $i < $iterations; $i++) {
            $city = $data->user->addresses[0]->city;
        }
        $elapsed = (hrtime(true) - $start) / 1e6;

        // 50k chained accesses should complete in under 500ms
        expect($elapsed)->toBeLessThan(500);
    });

    it('P11 isset check is fast', function () {
        $obj = Immutable::fromArray([
            'name' => 'Sidney',
            'email' => 'test@example.com',
        ]);

        $iterations = 100_000;

        $start = hrtime(true);
        for ($i = 0; $i < $iterations; $i++) {
            isset($obj->name);
            isset($obj->email);
            isset($obj->nonExistent);
        }
        $elapsed = (hrtime(true) - $start) / 1e6;

        // 300k isset checks should complete in under 500ms
        expect($elapsed)->toBeLessThan(500);
    });

    it('P12 iteration over list is fast', function () {
        $size = 10_000;
        $list = Immutable::fromArray(range(1, $size));

        $iterations = 10;

        $start = hrtime(true);
        for ($i = 0; $i < $iterations; $i++) {
            foreach ($list as $item) {
                // iterate
            }
        }
        $elapsed = (hrtime(true) - $start) / 1e6;

        // 10 iterations of 10k items should complete in under 500ms
        expect($elapsed)->toBeLessThan(500);
    });
