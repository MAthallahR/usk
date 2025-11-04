<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Komentar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-2xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Komentar</h1>
            <p class="text-gray-600 mt-2">Bagikan pendapat Anda</p>
        </div>

        <!-- Form Komentar -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <form id="commentForm" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama *
                    </label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Masukkan nama Anda"
                    >
                </div>

                <div>
                    <label for="comment" class="block text-sm font-medium text-gray-700 mb-1">
                        Komentar *
                    </label>
                    <textarea 
                        id="comment" 
                        name="comment"
                        rows="4"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Tulis komentar Anda di sini..."
                    ></textarea>
                </div>

                <button 
                    type="submit"
                    class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium"
                >
                    Kirim Komentar
                </button>
            </form>
        </div>

        <!-- Daftar Komentar -->
        <div id="commentsSection">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Komentar Terbaru</h2>
            
            <div id="commentsList" class="space-y-4">
                <!-- Komentar akan ditampilkan di sini -->
                <div class="text-center text-gray-500 py-8">
                    Belum ada komentar. Jadilah yang pertama berkomentar!
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript untuk handling form -->
    <script>
        document.getElementById('commentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('name').value;
            const comment = document.getElementById('comment').value;
            
            if (name.trim() === '' || comment.trim() === '') {
                alert('Harap isi nama dan komentar!');
                return;
            }
            
            // Simulasi pengiriman data (dalam implementasi nyata, ini akan AJAX ke Laravel)
            addComment(name, comment);
            
            // Reset form
            document.getElementById('commentForm').reset();
        });

        function addComment(name, comment) {
            const commentsList = document.getElementById('commentsList');
            const noComments = commentsList.querySelector('.text-center');
            
            // Hapus pesan "belum ada komentar" jika ada
            if (noComments) {
                noComments.remove();
            }
            
            const commentElement = document.createElement('div');
            commentElement.className = 'bg-white rounded-lg shadow-sm p-4 border border-gray-200';
            commentElement.innerHTML = `
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <span class="text-blue-600 font-semibold">${name.charAt(0).toUpperCase()}</span>
                        </div>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold text-gray-800">${name}</h3>
                            <span class="text-sm text-gray-500">Baru saja</span>
                        </div>
                        <p class="text-gray-700 mt-2">${comment}</p>
                    </div>
                </div>
            `;
            
            // Tambah komentar baru di atas
            commentsList.insertBefore(commentElement, commentsList.firstChild);
        }
    </script>
</body>
</html>