<?php

return [
    'prediction_iterations' => env('LEAGUE_PREDICTION_ITERATIONS', 500),
    'simulation' => [
        'home_advantage' => 0.22,
        'max_goals' => 6,
    ],
    'teams' => [
        [
            'name' => 'Liverpool',
            'power' => 92,
            'attack_rating' => 0.91,
            'defense_rating' => 0.86,
            'supporter_strength' => 88.0,
        ],
        [
            'name' => 'Manchester City',
            'power' => 94,
            'attack_rating' => 0.93,
            'defense_rating' => 0.89,
            'supporter_strength' => 85.0,
        ],
        [
            'name' => 'Chelsea',
            'power' => 84,
            'attack_rating' => 0.81,
            'defense_rating' => 0.79,
            'supporter_strength' => 82.0,
        ],
        [
            'name' => 'Arsenal',
            'power' => 89,
            'attack_rating' => 0.88,
            'defense_rating' => 0.84,
            'supporter_strength' => 86.0,
        ],
    ],
];
