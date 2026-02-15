<x-app-layout>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Wallet Card -->
            <div class="bg-white shadow rounded-xl p-6 mb-6">
                <h2 class="text-xl font-bold">My Wallet</h2>
                <p class="text-3xl text-green-600 font-bold mt-2">
                    ₹ {{ number_format($wallet->balance,2) }}
                </p>
            </div>

            <!-- Send Gift -->
            <div class="bg-white shadow rounded-xl p-6 mb-6">
                <h3 class="font-semibold mb-4">Send Gift</h3>

                <form method="POST" action="{{ route('wallet.send') }}">
                    @csrf

                    <div class="mb-4">
                        <select name="receiver_id"
                                class="w-full border rounded p-2"
                                required>
                            <option value="">Select User</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <input type="number"
                               name="amount"
                               placeholder="Enter amount"
                               min="1"
                               class="w-full border rounded p-2"
                               required>
                    </div>

                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                        Send Gift
                    </button>
                </form>
            </div>

            <!-- Transactions -->
            <div class="bg-white shadow rounded-xl p-6">
                <h3 class="font-semibold mb-4">Last 10 Transactions</h3>

                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2 text-left">Type</th>
                            <th class="py-2 text-left">User</th>
                            <th class="py-2 text-left">Amount</th>
                            <th class="py-2 text-left">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $txn)
                            <tr class="border-b">
                                <td class="py-2">
                                    {{ $txn->sender_id == auth()->id() ? 'Sent' : 'Received' }}
                                </td>
                                <td class="py-2">
                                    {{ $txn->sender_id == auth()->id()
                                        ? $txn->receiver->name
                                        : $txn->sender->name }}
                                </td>
                                <td class="py-2 font-bold">
                                    @if($txn->sender_id == auth()->id())
                                        <span class="text-red-600">- ₹{{ $txn->amount }}</span>
                                    @else
                                        <span class="text-green-600">+ ₹{{ $txn->amount }}</span>
                                    @endif
                                </td>
                                <td class="py-2">
                                    {{ $txn->created_at->format('d M Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</x-app-layout>
