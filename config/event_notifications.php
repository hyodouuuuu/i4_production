<?php

return [
    'test_mode' => env('EVENT_NOTIFICATION_TEST_MODE', false),
    'test_recipients' => array_values(array_filter(array_map(
        static fn (string $email): string => strtolower(trim($email)),
        explode(',', (string) env('EVENT_NOTIFICATION_TEST_RECIPIENTS', ''))
    ))),
];
