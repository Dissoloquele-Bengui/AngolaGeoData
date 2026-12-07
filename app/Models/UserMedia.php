<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model de Média para User
 */
class UserMedia extends Model
{
    protected $table = 'users_media';
    protected $guarded = [];

    // ── Relacionamentos ───────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'it_id_user');
    }

    // ── Media Capability Accessors ────────────────────────────────────────────

    public function getUrlAttribute(): string 
    {
        if (empty($this->vc_path)) return '';
        return asset('storage/' . $this->vc_path);
    }

    public function getFileNameAttribute(): string 
    {
        return $this->vc_file_name ?? 'file';
    }

    public function getMimeTypeAttribute(): string 
    {
        return $this->vc_mime_type ?? 'application/octet-stream';
    }

    public function getSizeAttribute(): int 
    {
        return (int) ($this->it_file_size ?? 0);
    }

    public function getIsImageAttribute(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }
}