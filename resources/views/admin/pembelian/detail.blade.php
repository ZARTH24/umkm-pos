<div class="overflow-x-auto">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Harga Modal</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi->details as $detail)
            <tr class="border-b border-gray-200">
                <td class="px-4 py-2">{{ $detail->produk->nama_produk ?? '-' }}</td>
                <td class="px-4 py-2">{{ $detail->jumlah }}</td>
                <td class="px-4 py-2">Rp {{ number_format($detail->harga_modal,0,',','.') }}</td>
                <td class="px-4 py-2">Rp {{ number_format($detail->subtotal,0,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot class="bg-gray-50">
            <tr>
                <td colspan="3" class="px-4 py-2 text-right font-semibold">Total:</td>
                <td class="px-4 py-2 font-semibold">Rp {{ number_format($transaksi->total,0,',','.') }}</td>
            </tr>
        </tfoot>
    </table>
</div>
