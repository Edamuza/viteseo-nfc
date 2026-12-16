<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Profile page: row of brand icons under the name
    |--------------------------------------------------------------------------
    | Switched off on 2026-09-11 at the owner's request: every link already
    | has its own row in the Accounts panel, and the page reads cleaner with
    | a plain rule under the name instead. Off rather than deleted, so the
    | row and the tests guarding it (no borrowed brands, no dead marks) stay
    | intact for the day it comes back - set this to true.
    */
    'profile_icon_row' => false,

    /*
    |--------------------------------------------------------------------------
    | Insights: the owner's clock
    |--------------------------------------------------------------------------
    | Events are stored in UTC like everything else. The Insights page groups
    | them into days and hours in this time zone, so a morning tap in Manila
    | lands on that morning rather than on the previous evening.
    */
    'insights_timezone' => env('NFC_INSIGHTS_TIMEZONE', 'Asia/Manila'),

];
