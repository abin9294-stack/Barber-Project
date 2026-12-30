const branchSelect  = document.getElementById('branch_id');
const dateInput     = document.getElementById('booking_date');
const timeSelect    = document.getElementById('booking_time');
const serviceSelect = document.getElementById('service_name');
const nameInput     = document.getElementById('customer_name');
const phoneInput    = document.getElementById('customer_phone');
const barberList    = document.getElementById('barberList');
const barberInput   = document.getElementById('barber_id');
const bookingForm   = document.getElementById('bookingForm');
const messageBox    = document.getElementById('messageBox');
const summaryCard   = document.getElementById('summaryCard');
const summaryMsg    = document.getElementById('summaryMessage');
const confirmBtn    = document.getElementById('confirmBtn');

let selectedBarberName = '';
let requestNo = 0;

function showError(box, text) {
    box.textContent = text;
    box.className = 'message-box error';
}

function hideMessage(box) {
    box.textContent = '';
    box.className = 'message-box';
}

function showHint(text) {
    barberList.innerHTML = '';
    const p = document.createElement('p');
    p.className = 'hint';
    p.textContent = text;
    barberList.appendChild(p);
}

// Nonaktifkan jam yang sudah lewat (patokan WIB)
function updateTimeSlots() {
    const now = Date.now();
    [...timeSelect.options].forEach(opt => {
        opt.disabled = new Date(`${dateInput.value}T${opt.value}:00+07:00`).getTime() <= now;
    });
    if (timeSelect.selectedOptions[0]?.disabled || timeSelect.selectedIndex < 0) {
        const next = [...timeSelect.options].find(o => !o.disabled);
        timeSelect.value = next ? next.value : '';
    }
}

async function loadBarbers() {
    const current = ++requestNo; // abaikan respons lama kalau pilihan sudah diganti
    const branchId = branchSelect.value;
    const date     = dateInput.value;
    const time     = timeSelect.value;

    barberInput.value = '';
    selectedBarberName = '';

    if (date && !time) {
        showHint('Jam hari ini sudah habis, silakan pilih tanggal lain.');
        return;
    }
    if (!branchId || !date || !time) {
        showHint('Silakan pilih cabang terlebih dahulu untuk melihat ketersediaan barber.');
        return;
    }

    showHint('Memuat ketersediaan barber...');

    try {
        const res = await fetch(`api/get_barbers.php?${new URLSearchParams({ branch_id: branchId, date, time })}`);
        const barbers = await res.json();
        if (current !== requestNo) return;

        barberList.innerHTML = '';

        barbers.forEach(barber => {
            const isAvailable = barber.status === 'available';
            const card = document.createElement('div');
            card.className = `barber-card ${isAvailable ? '' : 'disabled'}`;
            card.innerHTML = `
                <div>
                    <div class="barber-name"></div>
                    <div class="barber-spec"></div>
                </div>
                <span class="badge ${isAvailable ? 'available' : 'unavailable'}">
                    ${isAvailable ? 'Available' : 'Unavailable'}
                </span>
            `;
            card.querySelector('.barber-name').textContent = barber.name;
            card.querySelector('.barber-spec').textContent = barber.specialty;

            if (isAvailable) {
                card.addEventListener('click', () => {
                    document.querySelectorAll('.barber-card').forEach(c => c.classList.remove('selected'));
                    card.classList.add('selected');
                    barberInput.value = barber.id;
                    selectedBarberName = barber.name;
                    hideMessage(messageBox);
                });
            }

            barberList.appendChild(card);
        });
    } catch (err) {
        if (current === requestNo) showHint('Gagal memuat data barber.');
    }
}

function showForm() {
    summaryCard.hidden = true;
    bookingForm.hidden = false;
    window.scrollTo({ top: 0 });
}

branchSelect.addEventListener('change', loadBarbers);
dateInput.addEventListener('change', () => { updateTimeSlots(); loadBarbers(); });
timeSelect.addEventListener('change', loadBarbers);

// Langkah 1: form lengkap -> tampilkan ringkasan (belum disimpan)
bookingForm.addEventListener('submit', (e) => {
    e.preventDefault();
    hideMessage(messageBox);

    if (!barberInput.value) {
        showError(messageBox, 'Silakan pilih barber yang Available terlebih dahulu.');
        return;
    }
    if (!/^08\d{8,12}$/.test(phoneInput.value.trim())) {
        showError(messageBox, 'Nomor WhatsApp harus diawali 08 dan berisi 10-14 angka.');
        return;
    }

    const [service, price] = serviceSelect.selectedOptions[0].text.split(' - ');
    const set = (id, text) => document.getElementById(id).textContent = text;

    set('sumBranch', branchSelect.selectedOptions[0].text.trim().split(' - ')[0]);
    set('sumDate', new Date(`${dateInput.value}T00:00:00`).toLocaleDateString('id-ID',
        { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }));
    set('sumTime', `${timeSelect.value} WIB`);
    set('sumBarber', selectedBarberName);
    set('sumService', service);
    set('sumName', nameInput.value.trim());
    set('sumPhone', phoneInput.value.trim());
    set('sumPrice', price);

    hideMessage(summaryMsg);
    bookingForm.hidden = true;
    summaryCard.hidden = false;
    window.scrollTo({ top: 0 });
});

document.getElementById('backBtn').addEventListener('click', () => {
    showForm();
    loadBarbers(); // cek ulang status, pilih barber lagi
});

// Langkah 2: konfirmasi -> simpan ke database
confirmBtn.addEventListener('click', async () => {
    confirmBtn.disabled = true; // cegah klik dobel
    hideMessage(summaryMsg);

    const payload = {
        branch_id: branchSelect.value,
        barber_id: barberInput.value,
        booking_date: dateInput.value,
        booking_time: timeSelect.value,
        service_name: serviceSelect.value,
        customer_name: nameInput.value.trim(),
        customer_phone: phoneInput.value.trim()
    };

    try {
        const res = await fetch('api/book.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const result = await res.json();

        if (result.success) {
            window.location.href = `tiket.php?kode=${encodeURIComponent(result.booking_code)}`;
            return;
        }
        showError(summaryMsg, result.message);
    } catch (err) {
        showError(summaryMsg, 'Terjadi kesalahan jaringan.');
    }
    confirmBtn.disabled = false;
});

updateTimeSlots();
loadBarbers();
