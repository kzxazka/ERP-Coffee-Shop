<div class="max-w-7xl mx-auto py-10 px-4">
    
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-serif font-bold text-[#6F4E37]">Dapur Admin (Order List)</h1>
        <div class="text-sm text-gray-500">
            Halo, {{ auth()->user()->name }}
        </div>
    </div>

    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-[#FDFBF7]">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe Order</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pesanan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($orders as $order)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-[#6F4E37]">
                                {{ substr($order->order_number, -6) }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <div class="font-bold">{{ $order->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $order->table_number ? 'Meja ' . $order->table_number : 'Takeaway' }}</div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($order->order_type == 'dine_in')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-orange-100 text-[#6F4E37] border border-orange-200">
                                        Dine In
                                    </span>
                                @else
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-blue-100 text-blue-700 border border-blue-200">
                                        Takeaway
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-900">
                                <div class="flex flex-col gap-1 min-w-[150px]"> @foreach($order->orderItems as $item)
                                        <div class="text-xs border-b border-dashed border-gray-200 pb-1 mb-1 last:border-0 last:mb-0 last:pb-0">
                                            <span class="font-bold text-gray-700">{{ $item->product->name ?? '-' }}</span>
                                            <span class="text-[#6F4E37] font-extrabold ml-1">x{{ $item->quantity }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $colors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'paid' => 'bg-green-100 text-green-800',
                                        'processing' => 'bg-blue-100 text-blue-800',
                                        'completed' => 'bg-gray-100 text-gray-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                    ];
                                    $statusColor = $colors[$order->status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColor }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $order->created_at->format('d/m H:i') }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex items-center gap-2">
                                <a href="{{ route('admin.print', $order->id) }}" target="_blank" class="text-gray-400 hover:text-[#6F4E37]" title="Print">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                </a>
                                <select wire:change="updateStatus({{ $order->id }}, $event.target.value)" class="text-xs border-gray-300 rounded-md shadow-sm focus:border-[#6F4E37] focus:ring focus:ring-[#6F4E37] focus:ring-opacity-50">
                                    <option value="" disabled>Update</option>
                                    <option value="paid">Paid</option>
                                    <option value="processing">Proses</option>
                                    <option value="completed">Selesai</option>
                                    <option value="cancelled">Batal</option>
                                </select>
                            </td>
                        </tr>
                        @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="p-4">
            {{ $orders->links() }}
        </div>
    </div>
</div>