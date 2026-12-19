<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Portfolio Owner
    |--------------------------------------------------------------------------
    |
    | Only the user with this email address may open Manage Projects and the
    | Inbox. Every other signed-in user gets a "403 Forbidden" response.
    | If it is not set in .env, nobody is the owner.
    |
    */

    'owner_email' => env('PORTFOLIO_OWNER_EMAIL'),

];
