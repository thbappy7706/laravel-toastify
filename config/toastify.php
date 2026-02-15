<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Toast Position
    |--------------------------------------------------------------------------
    |
    | Available positions: 'top-left', 'top-center', 'top-right',
    | 'bottom-left', 'bottom-center', 'bottom-right'
    |
    */
    'position' => env('TOASTIFY_POSITION', 'top-right'),

    /*
    |--------------------------------------------------------------------------
    | Default Transition Animation
    |--------------------------------------------------------------------------
    |
    | Available transitions: 'bounce', 'slide', 'zoom', 'flip'
    |
    */
    'transition' => env('TOASTIFY_TRANSITION', 'bounce'),

    /*
    |--------------------------------------------------------------------------
    | Auto Close Duration (milliseconds)
    |--------------------------------------------------------------------------
    |
    | Set to false to disable auto close
    |
    */
    'autoClose' => env('TOASTIFY_AUTO_CLOSE', 5000),

    /*
    |--------------------------------------------------------------------------
    | Hide Progress Bar
    |--------------------------------------------------------------------------
    |
    | Show/hide the progress bar
    |
    */
    'hideProgressBar' => env('TOASTIFY_HIDE_PROGRESS_BAR', false),

    /*
    |--------------------------------------------------------------------------
    | Close Button
    |--------------------------------------------------------------------------
    |
    | Show/hide the close button
    |
    */
    'closeButton' => env('TOASTIFY_CLOSE_BUTTON', true),

    /*
    |--------------------------------------------------------------------------
    | Pause On Hover
    |--------------------------------------------------------------------------
    |
    | Pause the timer when hovering over a toast
    |
    */
    'pauseOnHover' => env('TOASTIFY_PAUSE_ON_HOVER', true),

    /*
    |--------------------------------------------------------------------------
    | Pause On Focus Loss
    |--------------------------------------------------------------------------
    |
    | Pause the timer when window loses focus
    |
    */
    'pauseOnFocusLoss' => env('TOASTIFY_PAUSE_ON_FOCUS_LOSS', true),

    /*
    |--------------------------------------------------------------------------
    | Draggable
    |--------------------------------------------------------------------------
    |
    | Enable drag to dismiss
    |
    */
    'draggable' => env('TOASTIFY_DRAGGABLE', true),

    /*
    |--------------------------------------------------------------------------
    | Drag Threshold (percentage)
    |--------------------------------------------------------------------------
    |
    | Percentage of toast width needed to dismiss
    |
    */
    'draggablePercent' => env('TOASTIFY_DRAGGABLE_PERCENT', 80),

    /*
    |--------------------------------------------------------------------------
    | RTL Support
    |--------------------------------------------------------------------------
    |
    | Enable right-to-left text direction
    |
    */
    'rtl' => env('TOASTIFY_RTL', false),

    /*
    |--------------------------------------------------------------------------
    | Newest On Top
    |--------------------------------------------------------------------------
    |
    | Display newest notifications on top
    |
    */
    'newestOnTop' => env('TOASTIFY_NEWEST_ON_TOP', true),

    /*
    |--------------------------------------------------------------------------
    | Theme
    |--------------------------------------------------------------------------
    |
    | Available themes: 'light', 'dark', 'colored'
    |
    */
    'theme' => env('TOASTIFY_THEME', 'light'),
];
