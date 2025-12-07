<?php


namespace App\Helpers;


use App\Models\CustomerRating;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpParser\Node\Expr\Cast\Double;

class Constants
{
    public static $VAT = 0.075;
}
