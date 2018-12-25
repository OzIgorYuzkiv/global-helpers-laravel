<?php
/**
 * Created by PhpStorm.
 * User: dinisimys
 * Date: 17.12.18
 * Time: 20:33
 */

namespace GlobalHelpers\Models;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    protected $table = 'logger_records';

    protected $guarded = [];
}