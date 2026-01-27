<?php

return [
    'tf_file_max' => 1, // 파일 업로드 갯수

    'round' => [ // 등록 구분
        '1' => 'Early Bird',
        '2' => 'Regular',
        '3' => 'On Site',
    ],

    'price_unit' => [
        'domestic' => 'KRW',
        'overseas' => 'USD',
    ],

    'reg_gubun' => [ //접수 구분
        'I' => 'Individual',
        'G' => 'Group',
    ],

    'complete' => [ //등록상태
        'Y' => 'Complete',
        'N' => 'In process',
    ],

    'payment_method' => [
        'C' => 'Credit Card',
        'B' => 'Bank Transfer',
        'F' => 'Free',
    ],

    'payment_status' => [
        'C' => 'Completed',
        'N' => 'Payment needed',
        'F' => 'Free',
    ],

    'category' => [
        'A' => 'DR. / MD (APKASS Member)',
        'B' => 'DR. / MD (Non-member)',
        'C' => 'Clinical & Research Fellow',
        'D' => 'Resident',
        'E' => 'Student',
        'F' => 'Nurse',
        'G' => 'Therapist',
        'H' => 'Exhibitor / Company',
//        'I' => 'Company',
    ],

    'special_diet' => [
        'N' => 'None',
        'V' => 'Vegetarian',
        'H' => 'Halal',
    ],

    'golf_limit' => 100,
    'reception_limit' => 100,
    'dinner_limit' => 70,

    'option_price' => [
        // 국내
        'domestic' => [
            'golf' => [
                '1'=>[ //round
                    '0' => 0, //single가격
                    '1' => 0, //accompany 1 동원1가격
                    '2' => 0, //accompany 2
                    '3' => 0, //accompany 3
                ],
                '2'=>[ //round
                    '0' => 0, //single가격
                    '1' => 0, //accompany 1 동원1가격
                    '2' => 0, //accompany 2
                    '3' => 0, //accompany 3
                ],
                '3'=>[ //round
                    '0' => 0, //single가격
                    '1' => 0, //accompany 1 동원1가격
                    '2' => 0, //accompany 2
                    '3' => 0, //accompany 3
                ],

            ],
            'reception' => [
                '1'=>[ //round
                    '0' => 0,
                    '1' => 0, //accompany 1
                    '2' => 0, //accompany 2
                    '3' => 0, //accompany 3
                ],
                '2'=>[ //round
                    '0' => 0,
                    '1' => 0, //accompany 1
                    '2' => 0, //accompany 2
                    '3' => 0, //accompany 3
                ],
                '3'=>[ //round
                    '0' => 0,
                    '1' => 0, //accompany 1
                    '2' => 0, //accompany 2
                    '3' => 0, //accompany 3
                ],

            ],
            'dinner' => [
                '1'=>[ //round
                    '0' => 100000,
                    '1' => 100000, //accompany 1
                    '2' => 200000, //accompany 2
                    '3' => 300000, //accompany 3
                ],
                '2'=>[ //round
                    '0' => 100000,
                    '1' => 100000, //accompany 1
                    '2' => 200000, //accompany 2
                    '3' => 300000, //accompany 3
                ],
                '3'=>[ //round
                    '0' => 100000,
                    '1' => 100000, //accompany 1
                    '2' => 200000, //accompany 2
                    '3' => 300000, //accompany 3
                ],

            ],
            'registration' => [
                '1'=>[ //round
                    '0' => 0,
                    '1' => 150000, //accompany 1
                    '2' => 300000, //accompany 2
                    '3' => 450000, //accompany 3
                ],
                '2'=>[ //round
                    '0' => 0,
                    '1' => 200000, //accompany 1
                    '2' => 400000, //accompany 2
                    '3' => 600000, //accompany 3
                ],
                '3'=>[ //round
                    '0' => 0,
                    '1' => 250000, //accompany 1
                    '2' => 500000, //accompany 2
                    '3' => 750000, //accompany 3
                ],

            ],
        ],

        // 국외
        'overseas' => [
            'golf' => [
                '1'=>[ //round
                    '0' => 0,
                    '1' => 0, //accompany 1
                    '2' => 0, //accompany 2
                    '3' => 0, //accompany 2
                ],
                '2'=>[ //round
                    '0' => 0,
                    '1' => 0, //accompany 1
                    '2' => 0, //accompany 2
                    '3' => 0, //accompany 2
                ],
                '3'=>[ //round
                    '0' => 0,
                    '1' => 0, //accompany 1
                    '2' => 0, //accompany 2
                    '3' => 0, //accompany 2
                ],
            ],
            'reception' => [
                '1'=>[ //round
                    '0' => 0,
                    '1' => 0, //accompany 1
                    '2' => 0, //accompany 2
                    '3' => 0, //accompany 2
                ],
                '2'=>[ //round
                    '0' => 0,
                    '1' => 0, //accompany 1
                    '2' => 0, //accompany 2
                    '3' => 0, //accompany 2
                ],
                '3'=>[ //round
                    '0' => 0,
                    '1' => 0, //accompany 1
                    '2' => 0, //accompany 2
                    '3' => 0, //accompany 2
                ],

            ],
            'dinner' => [
                '1'=>[ //round
                    '0' => 100,
                    '1' => 100, //accompany 1
                    '2' => 150, //accompany 2
                    '3' => 300, //accompany 2
                ],
                '2'=>[ //round
                    '0' => 100,
                    '1' => 100, //accompany 1
                    '2' => 150, //accompany 2
                    '3' => 300, //accompany 2
                ],
                '3'=>[ //round
                    '0' => 100,
                    '1' => 100, //accompany 1
                    '2' => 150, //accompany 2
                    '3' => 300, //accompany 2
                ],

            ],
            'registration' => [
                '1'=>[ //round
                    '0' => 0,
                    '1' => 100, //accompany 1
                    '2' => 200, //accompany 2
                    '3' => 300, //accompany 2
                ],
                '2'=>[ //round
                    '0' => 0,
                    '1' => 140, //accompany 1
                    '2' => 280, //accompany 2
                    '3' => 420, //accompany 2
                ],
                '3'=>[ //round
                    '0' => 0,
                    '1' => 180, //accompany 1
                    '2' => 360, //accompany 2
                    '3' => 540, //accompany 2
                ],

            ],
        ],

    ],

    'price' => [
        // 국내
        'domestic' => [
            'A' => [ // DR. / MD (APKASS Member)
                '1' => 500000,
                '2' => 600000,
                '3' => 700000,
            ],
            'B' => [ // DR. / MD (Non-Member)
                '1' => 600000,
                '2' => 700000,
                '3' => 800000,
            ],
            'C' => [ // Clinical & Research Fellow
                '1' => 350000,
                '2' => 450000,
                '3' => 550000,
            ],
            'D' => [ // Resident
                '1' => 350000,
                '2' => 450000,
                '3' => 550000,
            ],
            'E' => [ // Student
                '1' => 200000,
                '2' => 280000,
                '3' => 350000,
            ],
            'F' => [ // Nurse
                '1' => 200000,
                '2' => 280000,
                '3' => 350000,
            ],
            'G' => [ // Therapist
                '1' => 200000,
                '2' => 280000,
                '3' => 350000,
            ],
            'H' => [ // Exhibitor / Company
                '1' => 150000,
                '2' => 200000,
                '3' => 250000,
            ],
//            'I' => [ // Company
//                '1' => 150000,
//                '2' => 200000,
//                '3' => 250000,
//            ],
        ],

        // 국외
        'overseas' => [
            'A' => [ // DR. / MD (APKASS Member)
                '1' => 350,
                '2' => 450,
                '3' => 500,
            ],
            'B' => [ // DR. / MD (Non-Member)
                '1' => 450,
                '2' => 550,
                '3' => 600,
            ],
            'C' => [ // Clinical & Research Fellow
                '1' => 250,
                '2' => 350,
                '3' => 400,
            ],
            'D' => [ // Resident
                '1' => 250,
                '2' => 350,
                '3' => 400,
            ],
            'E' => [ // Student
                '1' => 150,
                '2' => 200,
                '3' => 250,
            ],
            'F' => [ // Nurse
                '1' => 150,
                '2' => 200,
                '3' => 250,
            ],
            'G' => [ // Therapist
                '1' => 150,
                '2' => 200,
                '3' => 250,
            ],
            'H' => [ // Exhibitor / Company
                '1' => 100,
                '2' => 140,
                '3' => 180,
            ],
//            'I' => [ // Company
//                '1' => 100,
//                '2' => 140,
//                '3' => 180,
//            ],
        ],

    ],


];
