<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AiBotKeyword extends Model
{
    use HasFactory;

    protected $fillable = [
        'ai_bot_id',
        'company_id',
        'keyword',
        'match_type',
        'case_sensitive',
        'reply_type',
        'reply_text',
        'reply_media_path',
        'reply_media_original_name',
        'reply_media_mime',
        'reply_media_size',
        'ai_instruction_override',
        'buttons',
        'priority',
        'is_active',
        'respond_in_groups',
        'respond_in_private',
        'hit_count',
    ];

    protected $casts = [
        'case_sensitive'      => 'boolean',
        'is_active'           => 'boolean',
        'respond_in_groups'   => 'boolean',
        'respond_in_private'  => 'boolean',
        'buttons'             => 'array',
        'priority'            => 'integer',
        'hit_count'           => 'integer',
        'reply_media_size'    => 'integer',
    ];

    public function aiBot()
    {
        return $this->belongsTo(AiBot::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function logs()
    {
        return $this->hasMany(AiBotLog::class, 'keyword_id');
    }

    /**
     * Check if incoming text matches this keyword.
     */
    public function matches(string $text): bool
    {
        $keyword = $this->keyword;
        $incoming = $text;

        if (!$this->case_sensitive) {
            $keyword = mb_strtolower($keyword);
            $incoming = mb_strtolower($incoming);
        }

        return match ($this->match_type) {
            'exact'       => $incoming === $keyword,
            'contains'    => str_contains($incoming, $keyword),
            'starts_with' => str_starts_with($incoming, $keyword),
            'regex'       => (bool) @preg_match($keyword, $text),
            default       => str_contains($incoming, $keyword),
        };
    }

    public function getReplyMediaUrlAttribute(): ?string
    {
        if ($this->reply_media_path) {
            return Storage::disk('public')->url($this->reply_media_path);
        }
        return null;
    }

    public function getMatchTypeLabelAttribute(): string
    {
        return match ($this->match_type) {
            'exact'       => 'Exact Match',
            'contains'    => 'Contains',
            'starts_with' => 'Starts With',
            'regex'       => 'Regex',
            default       => ucfirst($this->match_type),
        };
    }

    public function getReplyTypeLabelAttribute(): string
    {
        return match ($this->reply_type) {
            'text'  => '📝 Text',
            'image' => '🖼️ Image',
            'video' => '🎬 Video',
            'audio' => '🎵 Audio',
            'file'  => '📎 File',
            'ai'    => '🧠 AI Reply',
            default => ucfirst($this->reply_type),
        };
    }

    public function getFormattedMediaSizeAttribute(): string
    {
        if (!$this->reply_media_size) return '—';
        $bytes = $this->reply_media_size;
        if ($bytes >= 1073741824) return number_format($bytes / 1073741824, 2) . ' GB';
        if ($bytes >= 1048576) return number_format($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024) return number_format($bytes / 1024, 2) . ' KB';
        return $bytes . ' B';
    }
}