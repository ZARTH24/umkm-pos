<div class="overflow-x-auto">
    <div class="table-container">
        <table class="modern-table">
            <thead>
                <tr>
                    <th class="text-left">Produk</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-left">Harga Modal</th>
                    <th class="text-left">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi->details as $index => $detail)
                <tr class="fade-slide" style="animation-delay: {{ $index * 0.1 }}s">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="category-badge" style="background: linear-gradient(135deg, #10b981, #059669);">
                                <i class="fas fa-box mr-2"></i>
                                {{ $detail->produk->nama_produk ?? '-' }}
                            </div>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                            {{ $detail->jumlah }}
                        </span>
                    </td>
                    <td class="text-gray-700 font-medium">
                        Rp {{ number_format($detail->harga_modal,0,',','.') }}
                    </td>
                    <td class="text-green-700 font-bold">
                        Rp {{ number_format($detail->subtotal,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right font-semibold px-4 py-3 text-lg">Total:</td>
                    <td class="font-bold px-4 py-3 text-lg text-green-700">
                        Rp {{ number_format($transaksi->total,0,',','.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>