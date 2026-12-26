<?php

return [
    // general
    'category' => 'Category',
    'points' => 'Points',
    'questions' => 'Questions',
    'time' => 'Time',
    'published' => 'Published',
    'please_login' => 'Please login to Start Quiz',
    'start_quiz' => 'Start Quiz',
    'take_quiz' => 'Take Quiz',
    'all' => 'All',

    /*
    |--------------------------------------------------------------------------
    | Quiz Creation
    |--------------------------------------------------------------------------
    */

    'create' => [
        'title' => 'Add New Quiz',
        'new' => 'Create Quiz',
        'add_question' => 'Add question',
    ],

    'edit' => [
        'title' => 'Edit Quiz',
    ],

    'delete' => [
        'title' => 'Delete Quiz',
    ],

    'fields' => [
        'category' => 'Category',
        'type' => 'Type',
        'title' => 'Title',
        'description' => 'Description',
        'tags' => 'Tags',
        'url' => 'Url',
        'difficulty' => 'Difficulty',
        'display_mode' => 'Display Mode',
        'locale' => 'Locale',
        'time' => 'Time',
    ],

    /*
    |--------------------------------------------------------------------------
    | Instruction
    |--------------------------------------------------------------------------
    */

    'instruction' => 'Quiz Instruction',
    'instruction_desc' => 'Please read carefully this instruction before taking quiz.',
    'instruction_info' => 'Ensure you are in a comfortable location with a stable internet connection, and do not close your browser while the quiz is in progress.',

    'number_of_questions' => 'Questions',
    'time_limit' => 'Duration',
    'attempts_allowed' => 'Attempts',
    'passmark' => 'Passmark',
    'unlimited' => 'Unlimited',
    'limited' => 'Limited',
    'display_mode' => 'Display Mode',

    'display_all_on_one_page' => 'On one page',
    'display_one_on_one_page' => 'One by one',
    'question_shuffle' => 'Questions are shuffled',
    'option_shuffle' => 'Options are shuffled',
    'can_go_back' => 'You can go back and change your answer',
    'correct_score' => 'Correct Score',
    'wrong_score' => 'Wrong Score',

    'continue' => 'Continue',

    'passed' => [
        'title' => 'Congratulations',
        'message' => 'You have passed the minimum passing score',
        'score' => 'Your score',
        'continue' => 'Continue',
    ],

    'correct' => 'Correct',
    'unanswered' => 'Unanswered',
    'incorrect' => 'Incorrect',

    //
    'question_count' => 'Questions',
    'duration' => 'Duration',
    'select_mode' => 'Select Completion Mode',

    'test_mode' => [
        'title' => 'Test Mode',
        'description' => 'Uses the official timer. Detailed explanations will be available after completing all questions.',
    ],

    'practice_mode' => [
        'title' => 'Practice Mode',
        'description' => 'No timer. Answers, correct solutions, and explanations are shown immediately after you confirm each question.',
    ],

    'quiz_mode' => [
        'all' => [
            'title' => 'All Questions at Once',
            'description' => 'All questions are displayed on a single long page (scroll down).',
        ],
        'one_by_one' => [
            'title' => 'One by One',
            'description' => 'Displays one question per page with a Next button.',
        ],
        'cbt' => [
            'title' => 'CBT Mode (Computer Based Test)',
            'description' => 'Official exam simulation with timer, question grid navigation, and screen protection.',
        ],
    ]
];
