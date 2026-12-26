<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class InventoryController
{
    public function index() {
        $products=DB::table('products')->orderBy('name')->get();
        $movements=DB::table('movements')->join('products','products.id','=','movements.product_id')->select('movements.*','products.name')->latest('movements.id')->limit(20)->get();
        $sales=DB::table('movements')->where('kind','sale')->sum('amount_cents');
        $purchases=DB::table('movements')->where('kind','receipt')->sum('amount_cents');
        return view('dashboard',compact('products','movements','sales','purchases'));
    }
    public function create(Request $request) {
        $data=$request->validate(['sku'=>'required|string|max:40|unique:products,sku','name'=>'required|string|max:120','cost_cents'=>'required|integer|min:0|max:100000000','price_cents'=>'required|integer|min:0|max:100000000']);
        DB::table('products')->insert($data+['stock'=>0,'created_at'=>now(),'updated_at'=>now()]);
        return redirect('/')->with('status','Product added');
    }
    public function move(Request $request) {
        $data=$request->validate(['product_id'=>'required|integer|exists:products,id','kind'=>'required|in:sale,receipt','quantity'=>'required|integer|min:1|max:100000']);
        DB::transaction(function()use($data){
            $product=DB::table('products')->where('id',$data['product_id'])->lockForUpdate()->first();
            if(!$product) throw ValidationException::withMessages(['product_id'=>'Product not found']);
            $query=DB::table('products')->where('id',$product->id);
            $qty=(int)$data['quantity'];
            if($data['kind']==='sale'){
                if($query->where('stock','>=',$qty)->decrement('stock',$qty,['updated_at'=>now()])!==1)
                    throw ValidationException::withMessages(['quantity'=>'Insufficient stock']);
                $amount=$qty*$product->price_cents;
            }else{
                if($query->where('stock','<=',100000000-$qty)->increment('stock',$qty,['updated_at'=>now()])!==1)
                    throw ValidationException::withMessages(['quantity'=>'Stock limit exceeded']);
                $amount=$qty*$product->cost_cents;
            }
            DB::table('movements')->insert(['product_id'=>$product->id,'kind'=>$data['kind'],'quantity'=>$qty,'amount_cents'=>$amount,'created_at'=>now()]);
        },3);
        return redirect('/')->with('status','Movement recorded');
    }
}
