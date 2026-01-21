<?php

return [
    'maxAddCnt' => 30, // affiMax갯수

    'tf_file_max' => 3, // Table & Figure 파일 업로드 갯수

//    'round' => [ // 접수구분
//        '1' => '1차',
//        '2' => '2차',
//    ],

    'complete' => [ // 접수상태
        'Y' => 'Complete',
        'N' => 'In-process',
    ],

    'disclose' => [
        'N' => 'No, it doesn’t.',
        'A' => 'Yes, it has conflicts of interest (COI), only.',
        'B' => 'Yes, it has financial support, only.',
        'C' => 'Yes, it has both conflicts of interest (COI) and financial support.',
    ],

    'agree' => [
        'Y' => 'I agree',
        'N' => 'I do not agree',
    ],

    'type' => [
        'A' => 'Oral Presentation',
        'B' => 'E-Poster',
        'C' => 'Either Oral Presentation or E-Poster',
    ],

    'topic' => [
        'A' => 'Knee',
        'B' => 'Shoulder & Elbow',
        'C' => 'Hip & Pelvis',
        'D' => 'Foot & Ankle',
        'E' => 'Wrist & Hand',
        'F' => 'Spine',
        'G' => 'Miscellaneous',
    ],

    'subtopic' => [
        'A' => 'Al/Technological/Engineering Innovation',
        'B' => 'Arthroplasty',
        'C' => 'Arthroscopy',
        'D' => 'Basic Science',
        'E' => 'Fracture',
        'F' => 'Joint Preservation',
        'G' => 'Muscle and Tendon',
        'H' => 'Non-operative Treatment',
        'I' => 'Orthobiologics',
        'J' => 'Osteoarthritis',
        'K' => 'Osteotomy',
        'L' => 'Injury Prevention and Rehabilitation',
        'M' => 'Sports Medicine',
        'N' => 'Sports Rehabilitation',
        'O' => 'Miscellaneous',
    ],

//    'topic' => [
//        'A' => [
//            'name' => 'Knee',
//            'sub' => [
//                'A' => 'Al/Technological/Engineering Innovation',
//                'B' => 'Arthroplasty',
//                'C' => 'Arthroscopy',
//                'D' => 'Basic Science',
//                'E' => 'Fracture',
//                'F' => 'Joint Preservation',
//            ],
//        ],
//        'B' => [
//            'name' => 'Shoulder',
//            'sub' => [
//                'A' => 'Al/Technological/Engineering Innovation',
//                'B' => 'Arthroplasty',
//                'C' => 'Arthroscopy',
//                'D' => 'Basic Science',
//                'E' => 'Fracture',
//                'F' => 'Joint Preservation',
//            ],
//        ],
//        'C' => [
//            'name' => 'Hip & Pelvis',
//            'sub' => [
//                'A' => 'Al/Technological/Engineering Innovation',
//                'B' => 'Arthroplasty',
//                'C' => 'Arthroscopy',
//                'D' => 'Basic Science',
//                'E' => 'Fracture',
//                'F' => 'Joint Preservation',
//            ],
//        ],
//        'D' => [
//            'name' => 'Foot & Ankle',
//            'sub' => [
//                'A' => 'Al/Technological/Engineering Innovation',
//                'B' => 'Arthroplasty',
//                'C' => 'Arthroscopy',
//                'D' => 'Basic Science',
//                'E' => 'Fracture',
//                'F' => 'Joint Preservation',
//            ],
//        ],
//        'E' => [
//            'name' => 'Wrist & Elbow',
//            'sub' => [
//                'A' => 'Al/Technological/Engineering Innovation',
//                'B' => 'Arthroplasty',
//                'C' => 'Arthroscopy',
//                'D' => 'Basic Science',
//                'E' => 'Fracture',
//                'F' => 'Joint Preservation',
//            ],
//        ],
//        'F' => [
//            'name' => 'Spine',
//            'sub' => [
//                'A' => 'Al/Technological/Engineering Innovation',
//                'B' => 'Arthroplasty',
//                'C' => 'Arthroscopy',
//                'D' => 'Basic Science',
//                'E' => 'Fracture',
//                'F' => 'Joint Preservation',
//            ],
//        ],
//        'G' => [
//            'name' => 'Miscellaneous',
//            'sub' => [
//                'A' => 'Muscle and Tendon',
//                'B' => 'Non-operative Treatment',
//                'C' => 'Orthobiologics',
//                'D' => 'Osteoarthritis',
//                'E' => 'Osteotomy',
//                'F' => 'Injury Prevention and Rehabilitation',
//                'G' => 'Sports Medicine',
//                'H' => 'Sports Rehabilitation',
//                'I' => 'Miscellaneous',
//            ]
//        ],
//    ],

    'filetype' => [
        'F' => 'Figure',
        'T' => 'Table',
    ],
];
