<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;


#[Fillable(['title', 'body', 'user_id', 'post_status_id'])]
class Post extends Model
{
    //
}
