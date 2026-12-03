<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Email - I4 Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-lg p-8 max-w-md w-full">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Test Email Aktivasi</h1>
        
        <form method="POST" action="{{ route('test.email.send') }}" id="emailForm">
            @csrf
            
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Alamat Email Tujuan
                </label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="ra.atmoko@ub.ac.id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    required
                >
            </div>
            
            <button 
                type="submit" 
                class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 transition-colors font-medium"
                id="submitBtn"
            >
                Kirim Email Test
            </button>
        </form>
        
        <div id="result" class="mt-6 hidden">
            <div id="successMessage" class="bg-green-50 border border-green-200 rounded-md p-4 hidden">
                <p class="text-green-800 font-medium">Email berhasil dikirim!</p>
                <p class="text-green-600 text-sm mt-2" id="successText"></p>
            </div>
            
            <div id="errorMessage" class="bg-red-50 border border-red-200 rounded-md p-4 hidden">
                <p class="text-red-800 font-medium">Gagal mengirim email!</p>
                <p class="text-red-600 text-sm mt-2" id="errorText"></p>
            </div>
        </div>
        
        <div class="mt-6 text-sm text-gray-600">
            <p class="font-medium mb-2">Catatan:</p>
            <ul class="list-disc list-inside space-y-1">
                <li>Pastikan konfigurasi SMTP sudah benar di file .env</li>
                <li>Email ini hanya untuk testing</li>
                <li>Link aktivasi di email tidak akan bekerja (hanya untuk test)</li>
            </ul>
        </div>
    </div>
    
    <script>
        document.getElementById('emailForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const resultDiv = document.getElementById('result');
            const successDiv = document.getElementById('successMessage');
            const errorDiv = document.getElementById('errorMessage');
            const successText = document.getElementById('successText');
            const errorText = document.getElementById('errorText');
            
            // Reset
            successDiv.classList.add('hidden');
            errorDiv.classList.add('hidden');
            resultDiv.classList.add('hidden');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Mengirim...';
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('{{ route("test.email.send") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                });
                
                const data = await response.json();
                
                resultDiv.classList.remove('hidden');
                
                if (data.success) {
                    successDiv.classList.remove('hidden');
                    successText.textContent = data.message;
                } else {
                    errorDiv.classList.remove('hidden');
                    errorText.textContent = data.message || 'Terjadi kesalahan';
                }
            } catch (error) {
                resultDiv.classList.remove('hidden');
                errorDiv.classList.remove('hidden');
                errorText.textContent = 'Terjadi kesalahan: ' + error.message;
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Kirim Email Test';
            }
        });
    </script>
</body>
</html>
