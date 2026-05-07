<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
       use HasFactory;

       // Champs autorisés à être remplis via formulaire
       protected $fillable = [
           'title',
           'description',
           'completed',
           'user_id',
       ];
    // Relation : une tache appartient a un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
