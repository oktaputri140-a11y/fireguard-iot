
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FireGuard - Pemantauan Kebakaran</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f6f7f2;
            color: #35443b;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            background: #fff;
            border-right: 1px solid #e9ece5;
            padding: 30px 20px;
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 45px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 14px;
            background: #e6eee7;
            color: #668773;
            display: grid;
            place-items: center;
            font-size: 22px;
        }

        .brand h2 {
            font-size: 19px;
            color: #34473a;
        }

        .brand p {
            font-size: 11px;
            color: #9aa49c;
            margin-top: 3px;
        }

        .menu-title {
            font-size: 11px;
            color: #a0aaa2;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin: 0 0 15px 12px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu a {
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 12px;
            color: #7c8980;
            font-size: 14px;
        }

        .menu a.active {
            background: #edf3ed;
            color: #5f8069;
            font-weight: 600;
        }

        .sidebar-info {
            margin-top: 45px;
            padding: 17px;
            background: #f5f7f2;
            border-radius: 15px;
            font-size: 12px;
            line-height: 1.7;
            color: #859187;
        }

        /* KONTEN */
        .main {
            flex: 1;
            min-width: 0;
            padding: 35px 42px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 32px;
        }

        .topbar h1 {
            font-size: 25px;
            font-weight: 650;
            color: #35443b;
        }

        .topbar p {
            color: #98a198;
            font-size: 13px;
            margin-top: 7px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .connection {
            background: #eaf2eb;
            color: #64836b;
            border-radius: 30px;
            padding: 10px 15px;
            font-size: 12px;
            white-space: nowrap;
        }

        .connection span {
            display: inline-block;
            width: 7px;
            height: 7px;
            background: #7eaa83;
            border-radius: 50%;
            margin-right: 6px;
        }

        .sound-button {
            border: none;
            border-radius: 30px;
            padding: 10px 15px;
            background: #eaf2eb;
            color: #64836b;
            cursor: pointer;
            font-size: 12px;
            font-family: inherit;
            transition: 0.2s;
        }

        .sound-button:hover {
            background: #dcebdc;
        }

        .sound-button.enabled {
            background: #dcebdc;
            color: #52735a;
        }

        /* STATUS */
        .status-card {
            background: #eaf1e9;
            border: 1px solid #e0e9df;
            border-radius: 22px;
            padding: 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
            transition: 0.3s;
        }

        .status-label {
            color: #829486;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .status-card h2 {
            font-size: 30px;
            color: #62816b;
            margin-bottom: 8px;
        }

        .status-card p {
            font-size: 13px;
            color: #849589;
            line-height: 1.6;
        }

        .status-icon {
            width: 75px;
            height: 75px;
            border-radius: 23px;
            background: #dce9dc;
            display: grid;
            place-items: center;
            font-size: 34px;
            flex-shrink: 0;
        }

        .status-card.gas {
            background: #fbf1e5;
            border-color: #f1e5d5;
        }

        .status-card.gas h2 {
            color: #c18d50;
        }

        .status-card.gas .status-icon {
            background: #f5e5d1;
        }

        .status-card.api {
            background: #f8eae8;
            border-color: #f0ddda;
        }

        .status-card.api h2 {
            color: #bd7771;
        }

        .status-card.api .status-icon {
            background: #f1dcda;
        }

        /* SENSOR */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 17px;
        }

        .section-heading h3 {
            font-size: 17px;
            color: #3e4c42;
        }

        .section-heading span {
            font-size: 12px;
            color: #a0aaa2;
        }

        .sensor-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 32px;
        }

        .sensor-card {
            background: #fff;
            border: 1px solid #e9ece5;
            border-radius: 18px;
            padding: 22px;
            min-width: 0;
        }

        .sensor-top {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 23px;
        }

        .sensor-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: #edf3ed;
            display: grid;
            place-items: center;
            color: #6c8a73;
            font-size: 19px;
        }

        .sensor-top h4 {
            font-size: 14px;
            color: #46544a;
        }

        .sensor-top p {
            color: #a0aaa2;
            font-size: 11px;
            margin-top: 4px;
        }

        .sensor-value {
            font-size: 31px;
            font-weight: 650;
            color: #536d59;
            overflow-wrap: anywhere;
        }

        .sensor-unit {
            color: #9ba69d;
            font-size: 12px;
            margin-top: 5px;
        }

        /* RIWAYAT */
        .history-card {
            background: #fff;
            border: 1px solid #e9ece5;
            border-radius: 18px;
            padding: 23px;
            overflow: hidden;
        }

        .history-list {
            display: flex;
            flex-direction: column;
        }

        .history-item {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f0f1ed;
            font-size: 13px;
        }

        .history-item:last-child {
            border-bottom: none;
        }

        .history-head {
            color: #a0aaa2;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .history-status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            background: #eaf2eb;
            color: #65816c;
            font-size: 11px;
            width: fit-content;
        }

        .history-status.gas {
            background: #fbf0e2;
            color: #bd8b51;
        }

        .history-status.api {
            background: #f8e9e7;
            color: #ba7771;
        }

        .empty {
            padding: 25px 0;
            color: #a0aaa2;
            text-align: center;
            font-size: 13px;
        }

        .footer {
            text-align: center;
            font-size: 11px;
            color: #aab2aa;
            padding: 25px 0 5px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .sidebar {
                width: 200px;
            }

            .main {
                padding: 28px 24px;
            }
        }

        @media (max-width: 650px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 15px 18px;
                border-right: none;
                border-bottom: 1px solid #e9ece5;
            }

            .brand {
                margin-bottom: 15px;
            }

            .menu-title,
            .sidebar-info {
                display: none;
            }

            .menu {
                flex-direction: row;
                gap: 8px;
                overflow-x: auto;
                padding-bottom: 3px;
            }

            .menu a {
                white-space: nowrap;
                padding: 9px 13px;
                font-size: 12px;
                background: #f7f8f5;
            }

            .main {
                padding: 24px 17px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 23px;
            }

            .topbar h1 {
                font-size: 22px;
            }

            .topbar-actions {
                width: 100%;
            }

            .status-card {
                padding: 21px;
                border-radius: 18px;
            }

            .status-card h2 {
                font-size: 25px;
            }

            .status-icon {
                width: 58px;
                height: 58px;
                font-size: 27px;
                border-radius: 18px;
            }

            .sensor-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .sensor-card {
                padding: 19px;
            }

            .history-card {
                padding: 18px;
            }

            .history-item {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
                font-size: 12px;
            }

            .history-head {
                display: none;
            }

            .history-item span:last-child {
                grid-column: 1 / -1;
                color: #98a198;
                font-size: 11px;
            }
        }

        @media (max-width: 360px) {
            .main {
                padding: 20px 12px;
            }

            .status-card {
                padding: 17px;
            }

            .status-card h2 {
                font-size: 22px;
            }

            .status-icon {
                width: 48px;
                height: 48px;
                font-size: 23px;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">⌂</div>
            <div>
                <h2>FireGuard</h2>
                <p>Sistem Pemantauan Kebakaran</p>
            </div>
        </div>

        <p class="menu-title">Menu Utama</p>

        <nav class="menu">
            <a href="/" class="active">⌂ &nbsp; Dashboard</a>
            <a href="#sensor">▤ &nbsp; Data Sensor</a>
            <a href="#riwayat">◷ &nbsp; Riwayat</a>
        </nav>

        <div class="sidebar-info">
            <strong>FireGuard IoT</strong><br>
            Sistem pemantauan kondisi lingkungan untuk membantu mendeteksi indikasi gas dan kebakaran.
        </div>
    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <h1>Dashboard Pemantauan</h1>
                <p>Pantau kondisi perangkat FireGuard secara berkala.</p>
            </div>

            <div class="topbar-actions">
                <div class="connection">
                    <span></span> Sistem Pemantauan
                </div>

                <button
                    class="sound-button"
                    id="soundButton"
                    onclick="enableAlarmSound()">
                    ♫ Aktifkan Suara Alarm
                </button>
            </div>
        </header>

        <section class="status-card" id="statusCard">
            <div>
                <div class="status-label">Kondisi Terkini</div>
                <h2 id="statusText">AMAN</h2>
                <p id="statusDescription">
                    Belum ada indikasi gas atau api terdeteksi.
                </p>
            </div>

            <div class="status-icon" id="statusIcon">✓</div>
        </section>

        <section id="sensor">
            <div class="section-heading">
                <h3>Pemantauan Sensor</h3>
                <span>Data terbaru</span>
            </div>

            <div class="sensor-grid">

                <div class="sensor-card">
                    <div class="sensor-top">
                        <div class="sensor-icon">◉</div>
                        <div>
                            <h4>Sensor MQ-2</h4>
                            <p>Pendeteksi gas dan asap</p>
                        </div>
                    </div>

                    <div class="sensor-value" id="mq2Value">-</div>
                    <div class="sensor-unit">Nilai pembacaan sensor</div>
                </div>

                <div class="sensor-card">
                    <div class="sensor-top">
                        <div class="sensor-icon">♨</div>
                        <div>
                            <h4>Sensor KY-026</h4>
                            <p>Pendeteksi indikasi api</p>
                        </div>
                    </div>

                    <div class="sensor-value" id="flameValue">-</div>
                    <div class="sensor-unit">Nilai pembacaan sensor</div>
                </div>

            </div>
        </section>

        <section id="riwayat">
            <div class="section-heading">
                <h3>Riwayat Pendeteksian</h3>
                <span>10 data terakhir</span>
            </div>

            <div class="history-card">
                <div class="history-list">

                    <div class="history-item history-head">
                        <span>Kondisi</span>
                        <span>Nilai MQ-2</span>
                        <span>Waktu</span>
                    </div>

                    <div id="historyData">
                        <div class="empty">
                            Belum ada riwayat pendeteksian.
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <div class="footer">
            FireGuard IoT &copy; {{ date('Y') }} · Sistem Pemantauan Kebakaran
        </div>

    </main>
</div>

<script>
    // ========================================
    // AUDIO
    // ========================================

    let audioContext = null;
    let soundEnabled = false;
    let currentStatus = null;
    let alarmInterval = null;
    let alarmTimers = [];

    function clearAlarmTimers() {
        alarmTimers.forEach(timer => clearTimeout(timer));
        alarmTimers = [];
    }

    function scheduleAlarm(callback, delay) {
        const timer = setTimeout(callback, delay);
        alarmTimers.push(timer);
    }

    // ========================================
    // AKTIFKAN SUARA
    // ========================================

    async function enableAlarmSound() {
        try {
            if (!audioContext) {
                audioContext = new (
                    window.AudioContext ||
                    window.webkitAudioContext
                )();
            }

            if (audioContext.state === 'suspended') {
                await audioContext.resume();
            }

            soundEnabled = true;

            const button = document.getElementById('soundButton');
            button.textContent = '♫ Suara Alarm Aktif';
            button.classList.add('enabled');

            if (currentStatus && currentStatus !== 'aman') {
                startAlarm(currentStatus);
            }

        } catch (error) {
            console.error('Gagal mengaktifkan audio:', error);
            alert('Audio tidak dapat diaktifkan. Periksa pengaturan browser.');
        }
    }

    // ========================================
    // MEMBUAT NADA ALARM
    // ========================================

    function playTone(
        frequency,
        duration,
        volume = 0.4,
        endFrequency = null
    ) {
        if (!audioContext || !soundEnabled) return;

        const oscillator = audioContext.createOscillator();
        const gain = audioContext.createGain();

        const now = audioContext.currentTime;

        oscillator.type = 'sawtooth';

        oscillator.frequency.setValueAtTime(frequency, now);

        if (endFrequency !== null) {
            oscillator.frequency.linearRampToValueAtTime(
                endFrequency,
                now + duration
            );
        }

        gain.gain.setValueAtTime(0, now);

        gain.gain.linearRampToValueAtTime(
            volume,
            now + 0.025
        );

        gain.gain.setValueAtTime(
            volume,
            now + duration * 0.75
        );

        gain.gain.linearRampToValueAtTime(
            0,
            now + duration
        );

        oscillator.connect(gain);
        gain.connect(audioContext.destination);

        oscillator.start(now);
        oscillator.stop(now + duration);
    }

    // ========================================
    // ALARM GAS
    // ========================================

    function playGasAlarm() {
        if (!soundEnabled) return;

        playTone(850, 0.25, 0.4);

        scheduleAlarm(() => {
            if (currentStatus === 'gas') {
                playTone(850, 0.25, 0.4);
            }
        }, 300);

        scheduleAlarm(() => {
            if (currentStatus === 'gas') {
                playTone(850, 0.25, 0.4);
            }
        }, 600);
    }

    // ========================================
    // ALARM API
    // ========================================

    function playFireAlarm() {
        if (!soundEnabled) return;

        playTone(750, 0.45, 0.4, 1500);

        scheduleAlarm(() => {
            if (currentStatus === 'api') {
                playTone(1500, 0.45, 0.4, 750);
            }
        }, 480);

        scheduleAlarm(() => {
            if (currentStatus === 'api') {
                playTone(750, 0.45, 0.4, 1500);
            }
        }, 960);

        scheduleAlarm(() => {
            if (currentStatus === 'api') {
                playTone(1500, 0.45, 0.4, 750);
            }
        }, 1440);
    }

    // ========================================
    // HENTIKAN ALARM
    // ========================================

    function stopAlarm() {
        if (alarmInterval) {
            clearInterval(alarmInterval);
            alarmInterval = null;
        }

        clearAlarmTimers();
    }

    // ========================================
    // MULAI ALARM
    // ========================================

    function startAlarm(status) {
        stopAlarm();

        if (!soundEnabled || status === 'aman') return;

        if (status === 'gas') {
            playGasAlarm();

            alarmInterval = setInterval(() => {
                if (currentStatus === 'gas') {
                    playGasAlarm();
                }
            }, 2000);
        }

        if (status === 'api') {
            playFireAlarm();

            alarmInterval = setInterval(() => {
                if (currentStatus === 'api') {
                    playFireAlarm();
                }
            }, 1800);
        }
    }

    // ========================================
    // FORMAT STATUS
    // ========================================

    function formatStatus(status) {
        status = String(status || 'aman').toLowerCase();

        if (status.includes('api')) return 'api';

        if (
            status.includes('gas') ||
            status.includes('asap')
        ) {
            return 'gas';
        }

        return 'aman';
    }

    function statusLabel(status) {
        if (status === 'api') return 'API TERDETEKSI';
        if (status === 'gas') return 'GAS TERDETEKSI';

        return 'AMAN';
    }

    function statusDescription(status) {
        if (status === 'api') {
            return 'Indikasi api terdeteksi. Segera periksa kondisi lingkungan.';
        }

        if (status === 'gas') {
            return 'Indikasi gas atau asap terdeteksi. Periksa kondisi lingkungan.';
        }

        return 'Belum ada indikasi gas atau api terdeteksi.';
    }

    function statusIcon(status) {
        if (status === 'api' || status === 'gas') return '!';

        return '✓';
    }

    // ========================================
    // FORMAT TANGGAL
    // ========================================

    function formatDate(date) {
        if (!date) return '-';

        const parsed = new Date(date);

        if (isNaN(parsed.getTime())) return '-';

        return parsed.toLocaleString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    // ========================================
    // UPDATE DASHBOARD
    // ========================================

    function updateDashboard(data) {
        const latest = data.latest;

        if (latest) {
            const status = formatStatus(latest.status);

            document.getElementById('statusText').textContent =
                statusLabel(status);

            document.getElementById('statusDescription').textContent =
                statusDescription(status);

            document.getElementById('statusIcon').textContent =
                statusIcon(status);

            document.getElementById('statusCard').className =
                'status-card ' + status;

            document.getElementById('mq2Value').textContent =
                latest.mq2_value ?? '-';

            document.getElementById('flameValue').textContent =
                latest.flame_value ?? '-';

            if (status !== currentStatus) {
                currentStatus = status;

                if (status === 'aman') {
                    stopAlarm();
                } else {
                    startAlarm(status);
                }
            }
        }

        // RIWAYAT
        const history = data.history || [];
        const historyContainer =
            document.getElementById('historyData');

        if (history.length === 0) {
            historyContainer.innerHTML =
                '<div class="empty">Belum ada riwayat pendeteksian.</div>';

            return;
        }

        historyContainer.innerHTML = history.map(item => {
            const status = formatStatus(item.status);

            return `
                <div class="history-item">
                    <span>
                        <span class="history-status ${status}">
                            ${statusLabel(status)}
                        </span>
                    </span>

                    <span>${item.mq2_value ?? '-'}</span>

                    <span>${formatDate(item.detected_at)}</span>
                </div>
            `;
        }).join('');
    }

    // ========================================
    // AMBIL DATA LARAVEL
    // ========================================

    async function loadDashboard() {
        try {
            const response = await fetch('/dashboard/data', {
                headers: {
                    'Accept': 'application/json'
                },
                cache: 'no-store'
            });

            if (!response.ok) {
                console.error('HTTP Error:', response.status);
                return;
            }

            const data = await response.json();

            updateDashboard(data);

        } catch (error) {
            console.error('Gagal mengambil data:', error);
        }
    }

    // ========================================
    // JALANKAN DASHBOARD
    // ========================================

    loadDashboard();

    setInterval(loadDashboard, 3000);
</script>

</body>
</html>
