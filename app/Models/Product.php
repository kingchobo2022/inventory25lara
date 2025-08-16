<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $guarded = []; // 대량할당에서 빼야할 필드 지정

    static public function searchKeyword($search = null, $sort = 'name', $order = 'asc', $perPage = 20)
    {
        $sortMap = [
            'name'     => 'name',
            'quantity' => 'quantity', // 실제 컬럼명 확인 필요
        ];

        $sortCol = $sortMap[$sort] ?? 'name';

        $query = self::select('id', 'name', 'sku', 'price', 'quantity', 'created_at');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $query->orderBy($sortCol, $order);

        return $query->paginate($perPage)->withQueryString();
    }

    public function stockLogs()
    {
        return $this->hasMany(StockLog::class);
    }
}

