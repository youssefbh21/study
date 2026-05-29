<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Flashcard extends Model {
    protected $fillable = ['course_id','question','answer','order'];
    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
}
