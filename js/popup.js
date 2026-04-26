const form = document.getElementById('absensiForm');
        const modal = document.getElementById('successModal');
        function showModal() {
            modal.style.display = 'flex';
            setTimeout(() => {
                modal.classList.add('active');
            }, 10);
        }

        function closeModal() {
            modal.classList.remove('active');
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300); 
        }

        form.addEventListener('submit', function(event) {
            event.preventDefault();

            const formData = new FormData(form);

            console.log("Simulasi pengiriman data absensi:");
            for (let [key, value] of formData.entries()) {
                if (key === 'gambar') {
                    console.log(`${key}: ${value.name || 'No file selected'}`);
                } else {
                    console.log(`${key}: ${value}`);
                }
            }
            showModal();

            form.reset();
        });

        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });