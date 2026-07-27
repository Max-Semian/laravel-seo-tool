<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Category extends Model
{
    protected $fillable = ["slug", "name", "description", "type", "sort_order"];
}
