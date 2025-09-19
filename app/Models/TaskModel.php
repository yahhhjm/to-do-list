<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskModel extends Model
{
    use HasFactory;

    protected $table = 'tasks'; // Define the table name

    protected $primaryKey = 'task_id'; // Set primary key

    protected $fillable = [
        'user_id', 'title', 'description', 'due_date', 'priority', 'status', 'project'
    ];


    // Define relationship with User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
