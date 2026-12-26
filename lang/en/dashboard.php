<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Analyze
    |--------------------------------------------------------------------------
    */

    'analyze' => [
        'title' => 'Quiz Analyzing',
        'users_taken' => 'Users taken quiz',
        'latest_taken' => 'This is a list of latest taken',
        'attempts_chart' =>    'Attempts Chart',
        'question' =>    'Question',
        'correct' => 'Correct',
        'attempts' =>    'Attempts',
        'most_chosen' => 'Most Chosen',
    ],

    /*
    |--------------------------------------------------------------------------
    | Publishing
    |--------------------------------------------------------------------------
    */

    'publish' => [
        'title' => 'Publishing Quiz',

        'quiz_link' => [
            'title' => 'Quiz Link',
            'description' => 'Get a URL linking to your quiz so you can post your quiz anywhere you want.',
            'allow_url' => 'Allow access with quiz URL',
            'copy_share' => 'Copy and share this URL using your email, social media, website, blog etc.',
        ],

        'access_code' => [
            'title' => 'Access Code',
            'description' => 'Generate access codes to share users who are authorized to take the quiz.',
            'url' => 'Access codes',
            'provide_code' => 'Provide this code to your respondents to enable them to access this quiz',
        ],

        'private_quiz' => [
            'title' => 'Private Quiz',
            'description' => 'Set quiz private to only allowed user or already have access code can playing quiz',
        ],

        'download_pdf' => [
            'title' => 'Download PDF',
            'description' => 'Generate pdf files',
            'print_download' => 'Print or download your quiz in a PDF format',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuration
    |--------------------------------------------------------------------------
    */

    'configuration' => [
        'title' => 'Quiz Configuration',

        'publish_quiz' => [
            'title' => 'Publish Quiz',
            'description' => 'Set quiz publish to store in listing quizzes',
        ],

        'private_quiz' => [
            'title' => 'Private Quiz',
            'description' => 'Set quiz private so only allowed users or users with an access code can play the quiz',
        ],

        'replayable_quiz' => [
            'title' => 'Replayable Quiz',
            'description' => 'Users can replay the quiz unlimited times',
        ],

        'shuffle_questions' => [
            'title' => 'Shuffle Questions',
            'description' => 'Randomize the order of questions',
        ],

        'shuffle_options' => [
            'title' => 'Shuffle Options',
            'description' => 'Randomize the order of answer options',
        ],

        'show_questions' => [
            'title' => 'Show Questions',
            'description' => 'Show questions preview on quiz detail page',
        ],

        'show_review' => [
            'title' => 'Show Review',
            'description' => 'Show review on result page after completing the quiz',
        ],

        'display_mode' => 'Display Mode',
        'difficulty' => 'Difficulty',

        'expire_quiz' => [
            'title' => 'Expire Quiz',
            'description' => 'Set expire quiz',
        ],

        'max_attempt' => [
            'title' => 'Maximum Attempt',
            'description' => 'Set 0 for unlimited attempt',
        ],

        'theme_color' => [
            'title' => 'Theme Color',
            'description' => 'Select theme color for quiz',
        ],

        'limit_time' => 'Limit time (second)',

        'grades' => [
            'title' => 'Grades',
            'value' => 'Value',
            'unit' => 'Unit',
            'description' => 'Define grade ranges on the basis of points or percents',
            'grade_unit' => 'Grade unit',
            'select_unit' => 'Select unit',
            'from' => 'From',
            'not_less_than' => 'not less than',
            'grade' => 'Grade',
            'descriptive_grade' => 'Descriptive grade',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Question Management
    |--------------------------------------------------------------------------
    */

    'manage' => [
        'title' => 'Manage Questions',
        'add_question' => 'Add Questions',
    ],

    'import_csv' => 'Import Questions',
    'import_csv_description' => 'Upload a CSV file containing questions and options.',

    'question_bank' => [
        'title' => 'Question Bank',
        'show_question' => 'Showing questions from:',
        'search_quiz_placeholder' => 'Type at least 2 characters to search quiz...',
        'search_question_placeholder' => 'Type to search question bank...',
    ],

    /*
    |--------------------------------------------------------------------------
    | Question Form
    |--------------------------------------------------------------------------
    */

    'fields' => [
        'question' => 'Question',
        'explanation' => 'Explanation',
        'hint' => 'Hint',
        'type' => 'Type',
        'difficulty' => 'Difficulty',
        'points' => 'Points',
        'time' => 'Time (sec)',
        'options' => 'Options',
        'question_text' => 'Question Text',
    ],

    /*
    |--------------------------------------------------------------------------
    | Scoring Options
    |--------------------------------------------------------------------------
    */

    'scoring' => [
        'enable_correct_only' => 'Enable score for correct answer only',
        'points_correct' => 'Points for correct answer',
        'points_incorrect' => 'Points for incorrect answer',
    ],

    /*
    |--------------------------------------------------------------------------
    | Profile page
    |--------------------------------------------------------------------------
    */

    'profile' => [
        'joined' => 'Joined',
        'statistics' => 'Statistics',
        'edit_profile' => 'Edit profile',
        'create_quiz' => 'Create Quiz',
        'taken_quiz' => 'Taken Quiz',
        'bookmarks' => 'Bookmarks',
        'total_points' => 'Total Points',
        'see_all' => 'See All',
        'warning_taken' => 'You haven’t taken any quizzes yet.',
        'warning_quizzes' => ' You haven’t created any quizzes yet.',
    ],

    'all_quizzes' => 'All Quizzes',
    'back_quizzes' => 'Back to quizzes',
];
