<?php

    use STDW\Immutable\Immutable;


    it('P1 constructs flat assoc array within acceptable time', function () {
        $sizes = [100, 1_000, 10_000];
        $results = [];

        foreach ($sizes as $size) {
            $data = array_fill_keys(range(0, $size - 1), 'value');

            $start = hrtime(true);
            Immutable::fromArray($data);
            $elapsed = (hrtime(true) - $start) / 1e6;

            $results[$size] = $elapsed;
        }

        // 10k elements should complete in under 500ms
        expect($results[10_000])->toBeLessThan(500);
    });

    it('P2 constructs flat list array within acceptable time', function () {
        $sizes = [100, 1_000, 10_000];
        $results = [];

        foreach ($sizes as $size) {
            $data = range(1, $size);

            $start = hrtime(true);
            Immutable::fromArray($data);
            $elapsed = (hrtime(true) - $start) / 1e6;

            $results[$size] = $elapsed;
        }

        // 10k elements should complete in under 500ms
        expect($results[10_000])->toBeLessThan(500);
    });

    it('P3 constructs nested array within acceptable time', function () {
        $data = [];
        for ($i = 0; $i < 100; $i++) {
            $data["key$i"] = [
                'name' => "item$i",
                'values' => range(1, 10),
                'nested' => [
                    'a' => 1,
                    'b' => 2,
                    'c' => 3,
                ],
            ];
        }

        $start = hrtime(true);
        Immutable::fromArray($data);
        $elapsed = (hrtime(true) - $start) / 1e6;

        // 100 nested structures should complete in under 200ms
        expect($elapsed)->toBeLessThan(200);
    });

    it('P4 constructs deeply nested array within acceptable time', function () {
        // Build: a -> b -> c -> ... (20 levels deep)
        $data = ['value' => 'bottom'];
        for ($i = 0; $i < 20; $i++) {
            $data = ['child' => $data];
        }

        $start = hrtime(true);
        Immutable::fromArray($data);
        $elapsed = (hrtime(true) - $start) / 1e6;

        // 20 levels deep should complete in under 50ms
        expect($elapsed)->toBeLessThan(50);
    });
