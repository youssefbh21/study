<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Roadmap extends Model {
    protected $fillable = ['course_id','steps'];
    protected $casts = ['steps' => 'array'];
    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
}
