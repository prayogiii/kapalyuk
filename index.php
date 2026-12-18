<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Admin langsung masuk dashboard
if (isLoggedIn() && checkRole('admin')) {
    redirect('/admin/index.php');
}

// --- Sertakan fungsi-fungsi golongan kendaraan ---
require_once 'includes/vehicle_groups.php';

$ports = $pdo->query("SELECT * FROM ports ORDER BY name")->fetchAll();
$vehicle_groups = getAllVehicleGroups();

$schedules = [];
$searchPerformed = false;
$errorMessage = '';

// Default penumpang
$adult = 1; $elderly = 0; $child = 0; $infant = 0;
$totalPassenger = 1;
$vehicle_group = 0; // 0 = pejalan kaki

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['origin'], $_GET['destination'], $_GET['date'])) {
    $searchPerformed = true;
    $origin = $_GET['origin'];
    $destination = $_GET['destination'];
    $date = $_GET['date'];
    $service_class = $_GET['service_class'] ?? '';

    $adult   = max(0, intval($_GET['adult'] ?? 0));
    $elderly = max(0, intval($_GET['elderly'] ?? 0));
    $child   = max(0, intval($_GET['child'] ?? 0));
    $infant  = max(0, intval($_GET['infant'] ?? 0));
    $totalPassenger = $adult + $elderly + $child + $infant;
    if ($totalPassenger < 1) {
        $totalPassenger = 1;
        $adult = 1;
    }

    $vehicle_group = intval($_GET['vehicle_group'] ?? 0);

    try {
        $routeStmt = $pdo->prepare("SELECT id FROM routes WHERE origin_port_id=? AND destination_port_id=?");
        $routeStmt->execute([$origin, $destination]);
        $route = $routeStmt->fetch();

        if ($route) {
            $sql = "
                SELECT s.*, sh.name AS ship_name, sh.capacity_passenger,
                       (sh.capacity_passenger - COALESCE(SUM(b.total_booked),0)) AS sisa
                FROM schedules s
                JOIN ships sh ON s.ship_id = sh.id
                LEFT JOIN (
                    SELECT schedule_id, COUNT(*) AS total_booked 
                    FROM bookings WHERE payment_status = 'paid'
                    GROUP BY schedule_id
                ) b ON s.id = b.schedule_id
                WHERE s.route_id = ? AND DATE(s.departure_time) = ? AND s.status = 'scheduled'
            ";
            $params = [$route['id'], $date];

            if (!empty($service_class)) {
                $sql .= " AND s.service_class = ?";
                $params[] = $service_class;
            }

            $sql .= " GROUP BY s.id HAVING sisa >= ?";
            $params[] = $totalPassenger;

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $schedules = $stmt->fetchAll();
        }
    } catch (PDOException $e) {
        $errorMessage = "Terjadi kesalahan pada database: " . $e->getMessage();
    }
}

include 'includes/header.php';
?>

<style>
    .hero-search {
        background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
        border-radius: 20px; padding: 2.5rem; margin-bottom: 2rem;
        color: white; box-shadow: 0 15px 30px rgba(13,110,253,0.3);
    }
    .hero-search h2 { font-weight: 700; margin-bottom: 1.5rem; }
    .search-form .form-control, .search-form .form-select {
        border-radius: 10px; padding: 0.75rem 1rem;
        border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .search-form .btn-search {
        border-radius: 10px; padding: 0.75rem; font-weight: 600;
        background: #fff; color: #0d6efd; border: none; transition: all 0.3s;
    }
    .search-form .btn-search:hover { background: #f8f9fa; transform: translateY(-2px); }
    .schedule-card {
        border-radius: 15px; border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: all 0.3s; margin-bottom: 1rem;
    }
    .schedule-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
    .schedule-card .badge-sisa { background: #198754; color: white; padding: 0.35em 0.65em; border-radius: 50px; }
    .empty-state { text-align: center; padding: 3rem; color: #6c757d; }

    .passenger-picker { position: relative; user-select: none; }
    .passenger-display {
        background: white; border-radius: 10px; padding: 0.75rem 1rem; cursor: pointer;
        display: flex; align-items: center; justify-content: space-between;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1); color: #212529;
    }
    .passenger-dropdown {
        position: absolute; top: 100%; left: 0; width: 280px;
        background: white; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        margin-top: 5px; padding: 1rem; display: none; z-index: 1000; color: #212529;
    }
    .passenger-dropdown.active { display: block; }
    .passenger-item {
        display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;
    }
    .passenger-item:last-child { margin-bottom: 0; }
    .passenger-info .title { font-weight: 600; font-size: 0.9rem; }
    .passenger-info .desc { font-size: 0.75rem; color: #6c757d; }
    .passenger-controls { display: flex; align-items: center; gap: 8px; }
    .passenger-controls button {
        width: 30px; height: 30px; border-radius: 50%;
        border: 1px solid #0d6efd; background: white; color: #0d6efd;
        font-size: 1rem; font-weight: bold; cursor: pointer; transition: all 0.2s;
        display: flex; align-items: center; justify-content: center;
    }
    .passenger-controls button:hover { background: #0d6efd; color: white; }
    .passenger-controls .count { min-width: 20px; text-align: center; font-weight: 600; }
    .btn-done {
        background: #0d6efd; color: white; border: none; border-radius: 8px;
        padding: 0.5rem; width: 100%; font-weight: 600; margin-top: 8px;
    }

    .user-type-card {
        background: #ffffff;
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 1.5rem;
        color: #212529;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border: 1px solid rgba(0,0,0,0.05);
    }
    .user-type-card strong { color: #0d6efd; font-size: 1rem; }
    .user-type-card .form-check-label { font-weight: 500; color: #212529; }
    .user-type-card .form-select { border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
</style>

<div class="hero-search">
    <h2><i class="bi bi-geo-alt me-2"></i>Cari Tiket Ferry</h2>
    <form method="get" class="search-form" id="searchForm">
        <div class="row g-3 align-items-end">
            <!-- Asal -->
            <div class="col-6 col-md-2">
                <label class="form-label text-white mb-1 small">
                    <i class="bi bi-geo-alt-fill me-1"></i>Asal
                </label>
                <select name="origin" class="form-select" required>
                    <option value="">Pilih</option>
                    <?php foreach ($ports as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= ($_GET['origin']??'')==$p['id']?'selected':'' ?>><?= escape($p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <!-- Tujuan -->
            <div class="col-6 col-md-2">
                <label class="form-label text-white mb-1 small">
                    <i class="bi bi-geo-fill me-1"></i>Tujuan
                </label>
                <select name="destination" class="form-select" required>
                    <option value="">Pilih</option>
                    <?php foreach ($ports as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= ($_GET['destination']??'')==$p['id']?'selected':'' ?>><?= escape($p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <!-- Tanggal -->
            <div class="col-6 col-md-2">
                <label class="form-label text-white mb-1 small">
                    <i class="bi bi-calendar3 me-1"></i>Tanggal
                </label>
                <input type="date" name="date" class="form-control" value="<?= $_GET['date'] ?? '' ?>" required>
            </div>
            <!-- Penumpang (custom picker) -->
            <div class="col-12 col-md-2">
                <label class="form-label text-white mb-1 small">
                    <i class="bi bi-people-fill me-1"></i>Penumpang
                </label>
                <div class="passenger-picker" id="passengerPicker">
                    <div class="passenger-display" id="passengerDisplay">
                        <span id="passengerText">1 Penumpang</span>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                    <div class="passenger-dropdown" id="passengerDropdown">
                        <div class="passenger-item">
                            <div class="passenger-info">
                                <div class="title">Dewasa</div><div class="desc">Usia 12+</div>
                            </div>
                            <div class="passenger-controls">
                                <button type="button" data-category="adult" data-action="minus">-</button>
                                <span class="count" id="count-adult">1</span>
                                <button type="button" data-category="adult" data-action="plus">+</button>
                            </div>
                        </div>
                        <div class="passenger-item">
                            <div class="passenger-info">
                                <div class="title">Lansia</div><div class="desc">Usia 60+</div>
                            </div>
                            <div class="passenger-controls">
                                <button type="button" data-category="elderly" data-action="minus">-</button>
                                <span class="count" id="count-elderly">0</span>
                                <button type="button" data-category="elderly" data-action="plus">+</button>
                            </div>
                        </div>
                        <div class="passenger-item">
                            <div class="passenger-info">
                                <div class="title">Anak</div><div class="desc">Usia 2-11</div>
                            </div>
                            <div class="passenger-controls">
                                <button type="button" data-category="child" data-action="minus">-</button>
                                <span class="count" id="count-child">0</span>
                                <button type="button" data-category="child" data-action="plus">+</button>
                            </div>
                        </div>
                        <div class="passenger-item">
                            <div class="passenger-info">
                                <div class="title">Bayi</div><div class="desc">Usia 0-1</div>
                            </div>
                            <div class="passenger-controls">
                                <button type="button" data-category="infant" data-action="minus">-</button>
                                <span class="count" id="count-infant">0</span>
                                <button type="button" data-category="infant" data-action="plus">+</button>
                            </div>
                        </div>
                        <button type="button" id="btnDone" class="btn-done">Selesai</button>
                    </div>
                </div>
                <input type="hidden" name="adult" id="input-adult" value="<?= $adult ?>">
                <input type="hidden" name="elderly" id="input-elderly" value="<?= $elderly ?>">
                <input type="hidden" name="child" id="input-child" value="<?= $child ?>">
                <input type="hidden" name="infant" id="input-infant" value="<?= $infant ?>">
            </div>
            <!-- Kelas -->
            <div class="col-6 col-md-2">
                <label class="form-label text-white mb-1 small">
                    <i class="bi bi-ticket-perforated me-1"></i>Kelas
                </label>
                <select name="service_class" class="form-select">
                    <option value="">Semua</option>
                    <option value="reguler" <?= ($_GET['service_class']??'')=='reguler'?'selected':'' ?>>Reguler</option>
                    <option value="express" <?= ($_GET['service_class']??'')=='express'?'selected':'' ?>>Express</option>
                </select>
            </div>
            <!-- Tombol Cari -->
            <div class="col-12 col-md-2">
                <label class="form-label text-white mb-1 small">&nbsp;</label>
                <button type="submit" class="btn btn-search w-100" id="btnSearch">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
            </div>
        </div>

        <!-- Jenis Pengguna Jasa -->
        <div class="user-type-card">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-md-3">
                    <strong><i class="bi bi-person-badge me-2"></i>Jenis Pengguna Jasa</strong>
                </div>
                <div class="col-6 col-md-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="user_type" id="typePedestrian" value="0" <?= $vehicle_group == 0 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="typePedestrian">
                            <i class="bi bi-person-walking me-1"></i>Pejalan Kaki
                        </label>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="user_type" id="typeVehicle" value="1" <?= $vehicle_group > 0 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="typeVehicle">
                            <i class="bi bi-truck me-1"></i>Kendaraan
                        </label>
                    </div>
                </div>
                <div class="col-12 col-md-3" id="vehicleGroupCol" style="<?= $vehicle_group > 0 ? '' : 'display:none;' ?>">
                    <select class="form-select" id="vehicleGroupSelect">
                        <option value="0">-- Pilih Golongan --</option>
                        <?php foreach ($vehicle_groups as $group): ?>
                            <option value="<?= $group['id'] ?>" <?= $vehicle_group == $group['id'] ? 'selected' : '' ?>>
                                <?= escape($group['name']) ?> - <?= escape($group['description']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <input type="hidden" name="vehicle_group" id="inputVehicleGroup" value="<?= $vehicle_group ?>">
            </div>
        </div>
    </form>
</div>

<?php if ($errorMessage): ?>
    <div class="alert alert-danger"><?= escape($errorMessage) ?></div>
<?php elseif ($searchPerformed): ?>
    <?php if (!empty($schedules)): ?>
        <h4 class="mb-3">Jadwal Tersedia</h4>
        <?php foreach ($schedules as $s): 
            $vehiclePrice = 0;
            if ($vehicle_group > 0) {
                $vehiclePrice = getVehiclePrice($vehicle_group, $s['service_class'] ?? 'reguler');
            }
            $vehicleGroupName = ($vehicle_group > 0 && $selectedGroup = getVehicleGroup($vehicle_group)) ? $selectedGroup['name'] : '';
        ?>
            <div class="card schedule-card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <h5 class="mb-1">
                                <?= escape($s['ship_name']) ?>
                                <?php if (isset($s['service_class'])): ?>
                                <span class="badge bg-<?= $s['service_class'] == 'express' ? 'warning' : 'info' ?> ms-2">
                                    <?= strtoupper($s['service_class']) ?>
                                </span>
                                <?php endif; ?>
                            </h5>
                            <small class="text-muted">
                                <?= date('d M Y', strtotime($s['departure_time'])) ?><br>
                                <?= date('H:i', strtotime($s['departure_time'])) ?> - <?= date('H:i', strtotime($s['arrival_time'])) ?>
                            </small>
                        </div>
                        <div class="col-md-3">
                            <span class="badge-sisa"><i class="bi bi-person-check me-1"></i> <?= $s['sisa'] ?> Kursi</span>
                        </div>
                        <div class="col-md-3">
                            <span class="fs-5 fw-bold text-primary">Rp <?= number_format($s['base_price'],0,',','.') ?></span><br>
                            <small class="text-muted">/ orang</small>
                            <?php if ($vehiclePrice > 0): ?>
                                <br><small class="text-success">+ <?= escape($vehicleGroupName) ?> Rp <?= number_format($vehiclePrice,0,',','.') ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-2 text-end">
                            <a href="customer/booking.php?schedule_id=<?= $s['id'] ?>&pax=<?= $totalPassenger ?>&adult=<?= $adult ?>&elderly=<?= $elderly ?>&child=<?= $child ?>&infant=<?= $infant ?>&vehicle_group=<?= $vehicle_group ?>" 
                               class="btn btn-primary rounded-pill btn-pilih"
                               data-href="customer/booking.php?schedule_id=<?= $s['id'] ?>&pax=<?= $totalPassenger ?>&adult=<?= $adult ?>&elderly=<?= $elderly ?>&child=<?= $child ?>&infant=<?= $infant ?>&vehicle_group=<?= $vehicle_group ?>">
                               Pilih
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-inbox display-1"></i>
            <h4>Tidak ada jadwal</h4>
            <p>Coba ubah tanggal, rute, atau filter kelas.</p>
        </div>
    <?php endif; ?>
<?php else: ?>
    <div class="card border-0 shadow-sm rounded-4 p-4 text-center mt-4">
        <i class="bi bi-map display-1 text-primary"></i>
        <h4 class="mt-3">Temukan Perjalanan Anda</h4>
        <p class="text-muted">Gunakan form di atas untuk mencari jadwal ferry.</p>
    </div>
<?php endif; ?>

<script>
// Pasangan pelabuhan otomatis
const portPairs = {
    "Bakauheni": "Merak",
    "Merak": "Bakauheni",
    "Gilimanuk": "Ketapang",
    "Ketapang": "Gilimanuk"
};
const originSelect = document.querySelector('select[name="origin"]');
const destinationSelect = document.querySelector('select[name="destination"]');
const searchForm = document.getElementById('searchForm');

function autoSetDestination() {
    const selectedOrigin = originSelect.options[originSelect.selectedIndex]?.text.trim();
    const pair = portPairs[selectedOrigin];
    if (pair) {
        for (let i = 0; i < destinationSelect.options.length; i++) {
            if (destinationSelect.options[i].text.trim() === pair) {
                destinationSelect.value = destinationSelect.options[i].value;
                destinationSelect.disabled = true;
                break;
            }
        }
    } else {
        destinationSelect.disabled = false;
    }
}
originSelect.addEventListener('change', autoSetDestination);
searchForm.addEventListener('submit', function() {
    document.querySelectorAll('select:disabled').forEach(sel => sel.disabled = false);
});

window.addEventListener('DOMContentLoaded', () => {
    if (originSelect.value !== '') autoSetDestination();
});

// --- LOADING STATE: tombol Cari ---
const btnSearch = document.getElementById('btnSearch');
searchForm.addEventListener('submit', function() {
    btnSearch.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Mencari...';
    btnSearch.disabled = true;
});
// Jika halaman dimuat ulang (misal klik back), kembalikan tombol
window.addEventListener('pageshow', function() {
    btnSearch.innerHTML = '<i class="bi bi-search me-1"></i>Cari';
    btnSearch.disabled = false;
});

// Passenger Picker (sama seperti sebelumnya)
const passengerDisplay = document.getElementById('passengerDisplay');
const passengerDropdown = document.getElementById('passengerDropdown');
const passengerPicker = document.getElementById('passengerPicker');
const btnDone = document.getElementById('btnDone');

passengerDisplay.addEventListener('click', function(e) {
    e.stopPropagation();
    passengerDropdown.classList.toggle('active');
});
document.addEventListener('click', function(e) {
    if (!passengerPicker.contains(e.target)) passengerDropdown.classList.remove('active');
});
passengerDropdown.addEventListener('click', e => e.stopPropagation());

const categories = ['adult', 'elderly', 'child', 'infant'];
const defaults = {
    adult: <?= $adult ?>,
    elderly: <?= $elderly ?>,
    child: <?= $child ?>,
    infant: <?= $infant ?>
};
categories.forEach(cat => {
    let val = defaults[cat] || 0;
    document.getElementById('count-' + cat).textContent = val;
    document.getElementById('input-' + cat).value = val;
});
updatePassengerText();

document.querySelectorAll('.passenger-controls button').forEach(btn => {
    btn.addEventListener('click', function() {
        const category = this.dataset.category;
        const action = this.dataset.action;
        const countSpan = document.getElementById('count-' + category);
        const input = document.getElementById('input-' + category);
        let current = parseInt(countSpan.textContent) || 0;

        if (action === 'plus') current++;
        else if (action === 'minus' && current > 0) current--;

        if (category === 'adult' && current === 0 && getTotal() === 0) current = 1;

        countSpan.textContent = current;
        input.value = current;
        updatePassengerText();
    });
});

btnDone.addEventListener('click', () => passengerDropdown.classList.remove('active'));

function getTotal() {
    let total = 0;
    categories.forEach(cat => total += parseInt(document.getElementById('count-' + cat).textContent) || 0);
    return total;
}
function updatePassengerText() {
    document.getElementById('passengerText').textContent = getTotal() + ' Penumpang';
}

// Jenis Pengguna Jasa
const radioPedestrian = document.getElementById('typePedestrian');
const radioVehicle = document.getElementById('typeVehicle');
const vehicleGroupCol = document.getElementById('vehicleGroupCol');
const vehicleGroupSelect = document.getElementById('vehicleGroupSelect');
const inputVehicleGroup = document.getElementById('inputVehicleGroup');

function updateVehicleGroup() {
    if (radioVehicle.checked) {
        vehicleGroupCol.style.display = 'block';
        inputVehicleGroup.value = vehicleGroupSelect.value;
    } else {
        vehicleGroupCol.style.display = 'none';
        inputVehicleGroup.value = '0';
    }
}
radioPedestrian.addEventListener('change', updateVehicleGroup);
radioVehicle.addEventListener('change', updateVehicleGroup);
vehicleGroupSelect.addEventListener('change', function() {
    inputVehicleGroup.value = this.value;
});
window.addEventListener('DOMContentLoaded', () => {
    updateVehicleGroup();
});

// ===== TOMBOL PILIH: tampilkan modal login jika belum login =====
const isLoggedIn = <?= isLoggedIn() ? 'true' : 'false' ?>;
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('btn-pilih')) {
        if (!isLoggedIn) {
            e.preventDefault();
            const targetUrl = e.target.getAttribute('data-href');
            const loginForm = document.getElementById('loginForm');
            if (loginForm) {
                loginForm.dataset.redirect = targetUrl;
            }
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
            loginModal.show();
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>