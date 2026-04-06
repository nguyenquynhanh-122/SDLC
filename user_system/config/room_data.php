<?php
// config/room_data.php - Global luxury metadata for rooms

function get_room_metadata($room_number) {
    $data = [
        '101' => [
            'title' => 'The Sapphire Shore Oasis',
            'type' => 'Grand Deluxe',
            'features' => ['King Bed', 'Ocean View', 'Private Balcony']
        ],
        '102' => [
            'title' => 'The Velvet Retreat',
            'type' => 'Executive Suite',
            'features' => ['Queen Bed', 'City View', 'Spa Access']
        ],
        '103' => [
            'title' => 'Azure Zen Sanctuary',
            'type' => 'Grand Deluxe',
            'features' => ['King Bed', 'Garden View', 'Yoga Mat']
        ],
        '201' => [
            'title' => 'The Emerald Enclave',
            'type' => 'Grand Deluxe',
            'features' => ['King Bed', 'Pool View', 'Smart TV']
        ],
        '202' => [
            'title' => 'Crimson Sky Loft',
            'type' => 'Executive Suite',
            'features' => ['Queen Bed', 'Skyline View', 'Mini Bar']
        ],
        '203' => [
            'title' => 'The Golden Horizon',
            'type' => 'Grand Deluxe',
            'features' => ['King Bed', 'Mountain View', 'Fireplace']
        ],
        '301' => [
            'title' => 'Ivory Whisper Suite',
            'type' => 'Executive Suite',
            'features' => ['King Bed', 'Terrace', 'Jacuzzi']
        ],
        '302' => [
            'title' => 'The Indigo Infinite',
            'type' => 'Grand Deluxe',
            'features' => ['Queen Bed', 'Sea View', 'Sound System']
        ],
        '303' => [
            'title' => 'Marble Muse Gallery',
            'type' => 'Presidential',
            'features' => ['Royal King', 'Art pieces', 'Butler Service']
        ],
        '401' => [
            'title' => 'The Platinum Peak',
            'type' => 'Executive Suite',
            'features' => ['King Bed', 'Cloud View', 'Coffee Machine']
        ],
        '402' => [
            'title' => 'Silk Road Serenity',
            'type' => 'Grand Deluxe',
            'features' => ['Twin Beds', 'Garden View', 'Library']
        ],
        '403' => [
            'title' => 'The Onyx Observatory',
            'type' => 'Presidential',
            'features' => ['Round Bed', 'Star View', 'Wine Cellar']
        ],
        '501' => [
            'title' => 'Crystal Cascade Villa',
            'type' => 'Presidential',
            'features' => ['King Bed', 'Waterfall View', 'Private Gym']
        ],
        '502' => [
            'title' => 'The Royal Amethyst',
            'type' => 'Executive Suite',
            'features' => ['King Bed', 'Palace View', 'Luxury Linens']
        ],
        '503' => [
            'title' => 'Pearl Pavilion Loft',
            'type' => 'Grand Deluxe',
            'features' => ['Queen Bed', 'Lake View', 'Bathtub']
        ],
        '601' => [
            'title' => 'The Majestic Amber',
            'type' => 'Presidential',
            'features' => ['Emperor Bed', '360 View', 'Chef Kitchen']
        ],
        '602' => [
            'title' => 'The Opal Prestige',
            'type' => 'Suite',
            'features' => ['King Bed', 'Park View', 'Digital Closet']
        ],
        '603' => [
            'title' => 'Jade Blossom Retreat',
            'type' => 'Presidential',
            'features' => ['King Bed', 'Floral Garden', 'Meditation Area']
        ],
        '701' => [
            'title' => 'The Sterling Manor',
            'type' => 'Presidential',
            'features' => ['King Bed', 'Heritage View', 'Piano Room']
        ],
    ];

    return isset($data[$room_number]) ? $data[$room_number] : [
        'title' => 'Moonstone Classic Room ' . $room_number,
        'type' => 'Classic',
        'features' => ['Standard Amenities', 'Wifi', 'TV']
    ];
}
?>
