<!-- Modal Detail -->
<div id="detailModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center pb-3 border-b">
            <h3 class="text-xl font-bold text-gray-800">Detail Penjualan</h3>
            <button onclick="closeDetail()" class="text-gray-400 hover:text-gray-600 text-2xl">
                &times;
            </button>
        </div>
        <div id="modalContent" class="py-4 max-h-96 overflow-y-auto">
            <!-- Content will be loaded here -->
        </div>
        <div class="flex justify-end pt-4 border-t">
            <button onclick="closeDetail()" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
function showDetail(id) {
    fetch(`/penjualan/${id}/detail`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.text();
        })
        .then(html => {
            document.getElementById('modalContent').innerHTML = html;
            document.getElementById('detailModal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('modalContent').innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-exclamation-triangle text-3xl text-red-500 mb-4"></i>
                    <p class="text-red-500">Gagal memuat detail penjualan</p>
                </div>
            `;
            document.getElementById('detailModal').classList.remove('hidden');
        });
}

function closeDetail() {
    document.getElementById('detailModal').classList.add('hidden');
}

document.getElementById('detailModal').addEventListener('click', function(e) {
    if (e.target.id === 'detailModal') closeDetail();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDetail();
});
</script>
