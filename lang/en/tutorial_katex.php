<?php

return [
    'title' => 'Guide to Creating Math Questions with KaTeX',
    'heading' => 'How to Create Math Questions Using KaTeX',
    'intro_1' => 'Our question builder is integrated with KaTeX (LaTeX) to make writing math, physics, and chemistry formulas precise and simple.',
    'intro_2' => 'You can write mathematical formulas inline within text or as a separate block display. Follow the steps below to learn how to use it.',
    'section_title' => 'Step-by-Step Guide to Writing Formulas',
    'steps' => [
        '1' => 'To create inline formulas within text, wrap your LaTeX syntax with single dollar signs ($). Example: $x^2 + y^2 = r^2$.',
        '2' => 'To create block formulas on a new line, wrap your LaTeX syntax with double dollar signs ($$). Example: $$\\int_{0}^{\\pi} \\sin(x)dx$$.',
        '3' => 'Use the \\frac{numerator}{denominator} syntax to create mathematical fractions.',
        '4' => 'To format matrices or equation systems, use \\begin{bmatrix}...\\end{bmatrix} or \\begin{cases}...\\end{cases} environments.',
        '5' => 'Click the Preview button to inspect the rendered formula before saving your question.',
        '6' => 'Save your question, and KaTeX will render the mathematical formulas automatically on the student exam page.'
    ],
    'cheatsheet_title' => 'LaTeX Syntax Reference (Math & Physics)',
    'cheatsheet_intro' => 'Below is a comprehensive cheat sheet of common LaTeX formulas used for Math and Physics questions:',
    'categories' => [
        'algebra' => 'Basic Math & Algebra',
        'trigonometry' => 'Trigonometry & Geometry',
        'calculus' => 'Calculus & Analysis',
        'matrices' => 'Matrices & Systems of Equations',
        'physics' => 'Physics Symbols & Vectors',
        'greek' => 'Greek Letters'
    ],
    'footer' => 'Good luck! If you run into issues with LaTeX syntax, you can use the math helper button available in the editor toolbar.'
];
