<?php

return [
    'enabled' => env('DEMO_MODE', false),
    'locked_message' => 'Fitur ini tersedia di Full Version. Hubungi kami untuk upgrade aplikasi.',
    'upgrade_label' => env('DEMO_UPGRADE_LABEL', 'Upgrade Sekarang'),
    'upgrade_url' => env('DEMO_UPGRADE_URL', 'https://wa.me/6281234567890'),
];
