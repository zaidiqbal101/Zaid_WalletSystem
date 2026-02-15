<?php
namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WalletController extends Controller
{
    public function index()
    {
        $wallet = Wallet::where('user_id', auth()->id())->first();

        $transactions = Transaction::with(['sender','receiver'])
            ->where(function ($q) {
                $q->where('sender_id', auth()->id())
                  ->orWhere('receiver_id', auth()->id());
            })
            ->latest()
            ->take(10)
            ->get();

        $users = User::where('id', '!=', auth()->id())->get();

        return view('wallet.index', compact('wallet','transactions','users'));
    }

    public function sendGift(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1'
        ]);

        try {
            DB::beginTransaction();

            $senderWallet = Wallet::where('user_id', auth()->id())
                ->lockForUpdate()
                ->first();

            if ($senderWallet->balance < $request->amount) {
                throw new \Exception("Insufficient balance");
            }

            $receiverWallet = Wallet::where('user_id', $request->receiver_id)
                ->lockForUpdate()
                ->first();

            $senderWallet->balance -= $request->amount;
            $senderWallet->save();

            $receiverWallet->balance += $request->amount;
            $receiverWallet->save();

            Transaction::create([
                'sender_id' => auth()->id(),
                'receiver_id' => $request->receiver_id,
                'amount' => $request->amount,
                'reference_id' => uniqid('gift_'),
                'status' => 'success'
            ]);

            DB::commit();

            return redirect()->back()->with('success','Gift sent successfully');

        } catch (\Exception $e) {

            DB::rollBack();
            Log::error($e->getMessage());

            return redirect()->back()->with('error',$e->getMessage());
        }
    }
}
