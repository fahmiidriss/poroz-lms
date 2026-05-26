<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'transaction_id', 'user_id', 'course_id', 'amount',
        'bank_name', 'proof_image', 'notes', 'status',
        'verified_by', 'verified_at'
    ];

    protected $casts = ['verified_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function course() { return $this->belongsTo(Course::class); }

    public static function generateTransactionId(): string
    {
        return 'TRX-' . strtoupper(substr(uniqid(), -8));
    }
}