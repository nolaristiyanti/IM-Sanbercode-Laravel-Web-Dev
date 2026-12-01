<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index() {
        $user = Auth::user();

        if($user->role === 'admin') {
            $transactions = Transaction::get();
        } else {
            $transactions = Transaction::where('user_id', $user->id)->get();
        }

        // return $user->id;
        return view('transaction.index', ["transactions" => $transactions]);
    }

    public function create() {
        $product = Product::get();

        return view('transaction.create', ["products" => $product]);
    }

    public function store(Request $request) {
        $request->validate([
            "product_id" => ["required"],
            "type" => ["required"],
            "amount" => ["required", "min:1"],
            "notes" => ["required"],
        ]);

        $type = $request->input("type");
        $amount = $request->input("amount");
        $product = Product::find($request->input("product_id"));

        if($type === 'out') {
            if ($product->stock === 0) {
                return redirect("/transaction")->with('error', 'Stock kosong');
            } else if($product->stock < $amount) {
                return redirect("/transaction")->with('error', 'Stock kurang');
            } else {
                $product->decrement('stock', $amount);
            }  
        } else {
            $product->increment('stock', $amount);
        }

        $userId = Auth::id();

        $transaction =  new Transaction;
        $transaction->product_id = $request->input("product_id");
        $transaction->type = $type;
        $transaction->amount = $amount;
        $transaction->user_id = $userId;
        $transaction->notes = $request->input("notes");
        $transaction->save();

        return redirect("/transaction")->with("success", "Transaction berhasil!");
    }
}
