<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    protected $fillable = ['book_id', 'issued_by', 'borrower_name', 'borrower_contact', 'borrowed_at', 'due_date', 'returned_at', 'status'];
    protected function casts(): array { return ['borrowed_at' => 'date', 'due_date' => 'date', 'returned_at' => 'date']; }
    public function book(): BelongsTo { return $this->belongsTo(Book::class); }
    public function issuer(): BelongsTo { return $this->belongsTo(User::class, 'issued_by'); }
    public function getIsOverdueAttribute(): bool { return $this->status === 'Borrowed' && $this->due_date->isPast() && ! $this->due_date->isToday(); }
}
