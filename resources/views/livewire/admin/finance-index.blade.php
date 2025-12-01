<div class="max-w-7xl mx-auto">
    
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Laporan Keuangan</h1>
            <p class="text-gray-500 mt-1">Periode: {{ date('F', mktime(0, 0, 0, $month, 10)) }} {{ $year }}</p>
        </div>
        
        <div class="flex gap-2 mt-4 md:mt-0">
            <select wire:model.live="month" class="rounded-lg border-gray-300 text-sm focus:ring-[#6F4E37]">
                @foreach(range(1,12) as $m)
                    <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 10)) }}</option>
                @endforeach
            </select>
            <select wire:model.live="year" class="rounded-lg border-gray-300 text-sm focus:ring-[#6F4E37]">
                <option value="2024">2024</option>
                <option value="2025">2025</option>
            </select>
            
            <button wire:click="downloadReport" class="flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm font-medium shadow-sm gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Export Excel
            </button>
        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase">Total Pemasukan</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($income, 0, ',', '.') }}</p>
            </div>
            <div class="p-3 bg-green-50 rounded-full text-green-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-red-500 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase">Total Pengeluaran</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
            </div>
            <div class="p-3 bg-red-50 rounded-full text-red-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 {{ $profit >= 0 ? 'border-blue-500' : 'border-orange-500' }} flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase">Keuntungan Bersih</p>
                <p class="text-2xl font-bold {{ $profit >= 0 ? 'text-blue-700' : 'text-orange-600' }} mt-1">
                    Rp {{ number_format($profit, 0, ',', '.') }}
                </p>
            </div>
            <div class="p-3 {{ $profit >= 0 ? 'bg-blue-50 text-blue-600' : 'bg-orange-50 text-orange-600' }} rounded-full">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Catat Pengeluaran</h3>
                
                @if (session()->has('success'))
                    <div class="bg-green-100 text-green-700 px-4 py-2 rounded text-sm mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <form wire:submit.prevent="saveExpense" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Keterangan</label>
                        <input type="text" wire:model="description" placeholder="Contoh: Beli Susu Diamond 10L" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6F4E37]">
                        @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nominal (Rp)</label>
                        <input type="number" wire:model="amount" placeholder="0" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6F4E37]">
                        @error('amount') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                            <input type="date" wire:model="transaction_date" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6F4E37]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kategori</label>
                            <select wire:model="category" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6F4E37]">
                                <option value="bahan_baku">Bahan Baku</option>
                                <option value="operasional">Operasional</option>
                                <option value="gaji">Gaji</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-[#6F4E37] text-white py-2 rounded-lg font-bold hover:bg-[#5a3f2b] transition text-sm">
                        + Simpan Pengeluaran
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="font-bold text-gray-700">Riwayat Pengeluaran Bulan Ini</h3>
                </div>
                
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($expenses as $exp)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $exp->transaction_date->format('d M') }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 font-medium">
                                {{ $exp->description }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">
                                    {{ ucfirst(str_replace('_', ' ', $exp->category)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-right text-red-600 font-bold">
                                - Rp {{ number_format($exp->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button wire:confirm="Hapus data ini?" wire:click="deleteExpense({{ $exp->id }})" class="text-gray-400 hover:text-red-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-400 text-sm">
                                Belum ada pengeluaran bulan ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>