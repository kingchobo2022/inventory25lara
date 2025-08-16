<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockLog extends Model
{
    protected $table = 'stock_logs';

    protected $guarded = [];

    // 타입 캐스팅(숫자/날짜)
    protected $casts = [
        'change_amount' => 'integer',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    /** 가장 최신 순 정렬 스코프 */
    public function scopeLatestFirst($query)
    {
        return $query->orderByDesc('created_at')->orderByDesc('id');
    }    

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // 파스칼 케이스로 명명해서 함수명을 만듬.
    public function getChangeTypeLabelAttribute(): string
    {
        return $this->change_type === 'in' ? '입고' : '출고';
    }

    //  표시용: 입고는 +, 출고는 - 부호가 붙은 수량 
    public function getSignedAmountAttribute(): int
    {
        return $this->change_type === 'in'
            ? (int) $this->change_amount
            : -(int) $this->change_amount;
    }    

}
