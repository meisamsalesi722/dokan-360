<?php

namespace App\Models\Ticket;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TicketFile extends Model
{
     use HasFactory , SoftDeletes;

    protected $fillable = ['ticket_id', 'user_id', 'file_path', 'file_size', 'file_type', 'status'];

    protected $table = 'ticket_files';

    public function user(){
       return $this->belongsTo(User::class);
    }
    public function ticket(){
       return $this->belongsTo(Ticket::class);
    }
}
