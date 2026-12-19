<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Portfolio Owner
    |--------------------------------------------------------------------------
    |
    | Only the user with this email address may open Manage Projects and the
    | Inbox. Every other signed-in user gets a "403 Forbidden" response.
    |
    */

    'owner_email' => env('PORTFOLIO_OWNER_EMAIL', 'owner@nthniel.dev'),

];
