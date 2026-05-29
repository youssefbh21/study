<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model {
    use HasFactory;
    protected $fillable = ['user_id','title','description','file_path','file_type','file_name','file_size','extracted_text','status','progress'];
    
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function summary(): HasOne { return $this->hasOne(Summary::class); }
    public function roadmap(): HasOne { return $this->hasOne(Roadmap::class); }
    public function flashcards(): HasMany { return $this->hasMany(Flashcard::class)->orderBy('order'); }
    public function quiz(): HasOne { return $this->hasOne(Quiz::class); }
    public function aiMessages(): HasMany { return $this->hasMany(AiMessage::class)->orderBy('created_at'); }
    
    public function getFileSizeFormattedAttribute(): string {
        $bytes = $this->file_size;
        if ($bytes >= 1073741824) return number_format($bytes / 1073741824, 2) . ' GB';
        if ($bytes >= 1048576) return number_format($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024) return number_format($bytes / 1024, 2) . ' KB';
        return $bytes . ' B';
    }
    
    public function isCompleted(): bool { return $this->status === 'completed'; }
    public function isProcessing(): bool { return $this->status === 'processing'; }
    public function isPending(): bool { return $this->status === 'pending'; }
    public function isFailed(): bool { return $this->status === 'failed'; }
}
