<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockLog;
use App\Services\StockService;
use Illuminate\Http\Request;

class StockLogController extends Controller
{
    public function Index(Request $request)
    {
        // 페이지당 개수는 기본 20, 필요 시 쿼리스트링 per_page로 조정 가능
        $perPage = (int) $request->input('per_page', 20);

        $title = '입출고 이력';

        // 제품 정보까지 함께 로드해서 뷰에서 이름/SKU 바로 사용
        $logs = StockLog::with(['product:id,name,sku'])
            ->latestFirst()
            ->paginate($perPage);

        return view('stock_log.list', compact('title', 'logs'));
    }

    public function Input(Request $request, $id)
    {
        // queryString action 의 default value 는 in 으로 한다.
        $action = $request->query('action', 'in'); 

        if (!in_array($action, ['in', 'out'])) {
            abort(400, '잘못된 action 값입니다.'); // 400화면. in, out 외의 경우
        }

        $title = ($action == 'in') ? '입고 등록' : '출고 등록';

        // Product 조회 ( or 404 )
        $product = Product::findOrFail($id);

        // Blade 뷰에 Product 전달
        return view('stock.input', compact('product', 'title', 'action'));
    } 

    public function Store(Request $request, $id, StockService $stock)
    {
        // $request->input() 은 GET + POST 둘 다 읽음
        // $request->query() 는 GET 만 읽음
        $action = $request->input('action', 'in');

        if (!in_array($action, ['in', 'out'])) {
            
            abort(404, '잘못된 action 값입니다');
        }
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1']
        ]);

        // StockLog::create([
        //     'product_id' => $product->id,
        //     'change_type' => $action,
        //     'change_amount' => $validated['amount']
        // ]);
        $stock->adjust($product, $action, (int) $validated['amount']);

        return redirect()
            ->route('product')
            ->with('success', $action === 'in' ? '입고 처리 완료' : '출고 처리 완료');
    }
}
