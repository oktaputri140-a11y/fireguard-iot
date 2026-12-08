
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
    
        /* ========================================
           FIREGUARD VISUAL REFRESH - VISUAL ONLY
           Audio, data fetching, status logic, and history scripts stay intact.
        ======================================== */
        :root {
            --fg-ink: #293b32;
            --fg-muted: #829188;
            --fg-green: #5d8a68;
            --fg-cream: #fbfaf5;
        }

        body {
            background:
                radial-gradient(circle at 8% 5%, rgba(214, 235, 215, .55), transparent 26rem),
                radial-gradient(circle at 95% 20%, rgba(255, 231, 195, .42), transparent 24rem),
                #f7f8f3;
            color: var(--fg-ink);
        }

        .sidebar {
            background: rgba(255,255,255,.88);
            backdrop-filter: blur(14px);
            border-right-color: #e8eee6;
            box-shadow: 8px 0 30px rgba(49, 75, 55, .035);
        }

        .brand-icon {
            border-radius: 16px;
            background: linear-gradient(145deg, #e3f1e4, #f5f8ed);
            box-shadow: inset 0 0 0 1px rgba(104, 143, 111, .10);
            animation: brandBob 3.5s ease-in-out infinite;
        }

        .brand h2 { letter-spacing: -.4px; }
        .menu a { transition: .22s ease; }
        .menu a:hover {
            background: #f3f7f1;
            color: #52775c;
            transform: translateX(3px);
        }

        .main { padding-top: 39px; }
        .topbar h1 { letter-spacing: -.8px; }
        .connection, .sound-button {
            box-shadow: 0 5px 16px rgba(70, 110, 78, .07);
            border: 1px solid rgba(112, 151, 116, .10);
        }
        .connection span { animation: connectionPulse 1.8s ease-in-out infinite; }
        .sound-button { font-weight: 650; }
        .sound-button.enabled { box-shadow: 0 0 0 4px rgba(108, 158, 116, .10); }

        .status-card {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            min-height: 205px;
            padding: 32px 34px;
            border-radius: 28px;
            box-shadow: 0 14px 35px rgba(63, 93, 67, .07);
        }
        .status-card::before,
        .status-card::after {
            content: "";
            position: absolute;
            z-index: -1;
            border-radius: 50%;
            pointer-events: none;
        }
        .status-card::before {
            width: 210px;
            height: 210px;
            right: 75px;
            top: -115px;
            background: rgba(255,255,255,.28);
            animation: floatBubble 7s ease-in-out infinite;
        }
        .status-card::after {
            width: 135px;
            height: 135px;
            right: -30px;
            bottom: -75px;
            background: rgba(255,255,255,.25);
            animation: floatBubble 5s ease-in-out infinite reverse;
        }
        .status-label {
            text-transform: uppercase;
            letter-spacing: 1.7px;
            font-size: 11px;
            font-weight: 750;
        }
        .status-card h2 {
            font-size: clamp(25px, 3vw, 34px);
            letter-spacing: -.8px;
        }
        .status-card p { max-width: 520px; }
        .status-icon {
            width: 112px;
            height: 112px;
            border-radius: 34px;
            font-size: 0;
            background: rgba(255,255,255,.58);
            box-shadow: 0 10px 25px rgba(68, 94, 70, .08), inset 0 0 0 1px rgba(255,255,255,.65);
            position: relative;
            animation: mascotFloat 3s ease-in-out infinite;
        }
        .status-icon::before {
            content: "🏡";
            font-size: 55px;
            line-height: 1;
            animation: mascotWiggle 4s ease-in-out infinite;
        }
        .status-card.gas {
            background: linear-gradient(120deg, #fff2df, #ffead7);
            border-color: #f5dfc5;
            box-shadow: 0 14px 35px rgba(186, 133, 68, .09);
        }
        .status-card.gas .status-icon {
            background: rgba(255,255,255,.62);
        }
        .status-card.gas .status-icon::before {
            content: "😮";
            animation: mascotSurprise .8s ease-in-out infinite alternate;
        }
        .status-card.api {
            background: linear-gradient(120deg, #ffeded, #f9dfdc);
            border-color: #f1d5d1;
            box-shadow: 0 14px 35px rgba(180, 94, 87, .10);
        }
        .status-card.api .status-icon {
            background: rgba(255,255,255,.62);
        }
        .status-card.api .status-icon::before {
            content: "🔥";
            animation: mascotFire .65s ease-in-out infinite alternate;
        }

        .section-heading h3 { letter-spacing: -.25px; }
        .sensor-card, .history-card {
            border-radius: 23px;
            border-color: #e8eee6;
            box-shadow: 0 9px 26px rgba(54, 78, 57, .045);
            transition: transform .22s ease, box-shadow .22s ease;
        }
        .sensor-card:hover, .history-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 30px rgba(54, 78, 57, .075);
        }
        .sensor-icon {
            border-radius: 15px;
            box-shadow: inset 0 0 0 1px rgba(100, 140, 106, .08);
        }
        .sensor-value {
            letter-spacing: -.8px;
            font-variant-numeric: tabular-nums;
        }
        .history-status { font-weight: 700; }
        .history-item:not(.history-head) { transition: background .2s ease; }
        .history-item:not(.history-head):hover { background: #fbfcf9; }

        @keyframes brandBob {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
        }
        @keyframes connectionPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(126,170,131,.35); }
            50% { box-shadow: 0 0 0 5px rgba(126,170,131,0); }
        }
        @keyframes mascotFloat {
            0%, 100% { transform: translateY(0) rotate(-2deg); }
            50% { transform: translateY(-8px) rotate(2deg); }
        }
        @keyframes mascotWiggle {
            0%, 100% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(-5deg) scale(1.06); }
        }
        @keyframes mascotSurprise {
            from { transform: scale(.94) rotate(-4deg); }
            to { transform: scale(1.08) rotate(4deg); }
        }
        @keyframes mascotFire {
            from { transform: scale(.95) rotate(-5deg); }
            to { transform: scale(1.12) rotate(5deg); }
        }
        @keyframes floatBubble {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(-12px, 10px); }
        }

        @media (max-width: 650px) {
            .status-card { min-height: 170px; padding: 22px; }
            .status-icon { width: 76px; height: 76px; border-radius: 25px; }
            .status-icon::before { font-size: 39px; }
            .status-card h2 { font-size: 24px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }

    
        /* FIREGUARD - CUTE MASCOT EDITION (VISUAL ONLY) */
        body {
            background:
                radial-gradient(ellipse at 8% 12%, rgba(202, 235, 205, .60), transparent 28rem),
                radial-gradient(ellipse at 92% 8%, rgba(255, 218, 183, .48), transparent 25rem),
                radial-gradient(ellipse at 75% 90%, rgba(221, 215, 250, .34), transparent 28rem),
                #f8faf5;
        }
        .sidebar {
            background: rgba(255,255,255,.92);
            border-right: 1px solid #e7eee5;
            box-shadow: 10px 0 35px rgba(64, 94, 69, .055);
        }
        .brand-icon {
            font-size: 25px;
            background: linear-gradient(145deg, #e1f4df, #f4f0ff);
            box-shadow: 0 7px 16px rgba(94, 139, 99, .13);
            animation: cuteBob 3s ease-in-out infinite;
        }
        .brand h2 { font-size: 20px; letter-spacing: -.7px; }
        .brand p { font-size: 10px; }
        .menu a {
            border: 1px solid transparent;
            transition: transform .2s ease, background .2s ease, border-color .2s ease;
        }
        .menu a:hover { transform: translateX(4px); background: #f4f8f1; }
        .menu a.active {
            background: linear-gradient(100deg, #e9f5e8, #f1f5ff);
            border-color: #e2eddf;
            box-shadow: 0 5px 14px rgba(90, 130, 93, .07);
        }
        .main { max-width: 1600px; }
        .topbar h1 { font-size: 28px; letter-spacing: -1px; }
        .topbar p { font-size: 13px; }
        .connection {
            background: #eef8ed;
            border: 1px solid #dfeddd;
            box-shadow: 0 5px 15px rgba(80, 130, 83, .07);
        }
        .sound-button {
            background: #fff4df;
            color: #a87935;
            border: 1px solid #f3e4c8;
            box-shadow: 0 5px 15px rgba(170, 127, 61, .08);
            font-weight: 700;
        }
        .sound-button:hover { background: #ffedcf; }
        .sound-button.enabled {
            background: #eaf5e8;
            color: #547c59;
            border-color: #dcebd9;
        }

        .status-card {
            min-height: 235px;
            padding: 34px 38px;
            border-radius: 30px;
            position: relative;
            isolation: isolate;
            overflow: hidden;
            box-shadow: 0 16px 36px rgba(77, 112, 78, .10);
        }
        .status-card::before {
            content: "✦";
            position: absolute;
            z-index: -1;
            right: 190px;
            top: 24px;
            color: rgba(255,255,255,.78);
            font-size: 32px;
            animation: twinkle 2.8s ease-in-out infinite;
        }
        .status-card::after {
            content: "✧";
            position: absolute;
            z-index: -1;
            right: 42%;
            bottom: 18px;
            color: rgba(255,255,255,.62);
            font-size: 25px;
            animation: twinkle 2.1s ease-in-out infinite reverse;
        }
        .status-card:not(.gas):not(.api) {
            background: linear-gradient(115deg, #e4f4e3 0%, #eff8e9 58%, #e5f0ff 100%);
            border: 1px solid #dcebd9;
        }
        .status-card.gas {
            background: linear-gradient(115deg, #fff0d9 0%, #ffeadb 60%, #fff4e8 100%);
            border: 1px solid #f3dfc4;
        }
        .status-card.api {
            background: linear-gradient(115deg, #ffe8e5 0%, #fbe1e5 58%, #f3e6ff 100%);
            border: 1px solid #f0d6d6;
        }
        .status-label {
            display: inline-flex;
            align-items: center;
            background: rgba(255,255,255,.63);
            border: 1px solid rgba(255,255,255,.75);
            border-radius: 30px;
            padding: 7px 12px;
            color: #718777;
            font-weight: 800;
            font-size: 10px;
            letter-spacing: 1.5px;
            margin-bottom: 13px;
        }
        .status-card h2 {
            font-size: clamp(27px, 3vw, 36px);
            font-weight: 800;
            letter-spacing: -.9px;
            margin-bottom: 9px;
        }
        .status-card p { max-width: 500px; font-size: 14px; }
        .status-icon {
            width: 132px;
            height: 132px;
            border-radius: 40px;
            background: rgba(255,255,255,.72);
            border: 5px solid rgba(255,255,255,.55);
            box-shadow: 0 14px 28px rgba(82, 105, 81, .12);
            font-size: 0 !important;
            animation: mascotBounce 3.2s ease-in-out infinite;
        }
        .status-icon::before {
            content: "🏡";
            font-size: 72px;
            filter: drop-shadow(0 5px 3px rgba(55,80,55,.10));
            animation: mascotWiggle 3s ease-in-out infinite;
        }
        .status-card.gas .status-icon::before {
            content: "😯";
            animation: surprised 0.85s ease-in-out infinite alternate;
        }
        .status-card.api .status-icon::before {
            content: "🚨";
            animation: alertBounce .55s ease-in-out infinite alternate;
        }
        .status-card.gas h2 { color: #b77d36; }
        .status-card.api h2 { color: #b95f67; }

        .section-heading { margin-bottom: 15px; }
        .section-heading h3 { font-size: 18px; font-weight: 800; letter-spacing: -.4px; }
        .section-heading span {
            background: #fff;
            border: 1px solid #edf0e9;
            border-radius: 20px;
            padding: 6px 10px;
        }
        .sensor-grid { gap: 20px; }
        .sensor-card {
            border: 1px solid #e8eee5;
            border-radius: 25px;
            padding: 24px;
            box-shadow: 0 10px 26px rgba(62, 91, 65, .055);
            position: relative;
            overflow: hidden;
        }
        .sensor-card::after {
            content: "✦";
            position: absolute;
            top: 18px;
            right: 20px;
            color: #dce9d9;
            font-size: 19px;
        }
        .sensor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 17px 32px rgba(62, 91, 65, .10);
        }
        .sensor-icon {
            width: 51px;
            height: 51px;
            border-radius: 17px;
            font-size: 25px;
            background: linear-gradient(145deg, #eaf5e8, #f1f0ff);
            box-shadow: 0 5px 13px rgba(82, 123, 84, .09);
        }
        .sensor-card:nth-child(2) .sensor-icon {
            background: linear-gradient(145deg, #fff0e2, #ffe8e8);
        }
        .sensor-value {
            font-size: 36px;
            font-weight: 800;
            color: #4e7257;
            letter-spacing: -1px;
        }
        .history-card {
            border: 1px solid #e8eee5;
            border-radius: 24px;
            box-shadow: 0 10px 26px rgba(62, 91, 65, .05);
        }
        .history-status { font-weight: 750; }
        .history-item:not(.history-head):hover { background: #f8fbf6; }
        .footer { letter-spacing: .2px; }

        @keyframes cuteBob {
            0%, 100% { transform: translateY(0) rotate(-3deg); }
            50% { transform: translateY(-5px) rotate(3deg); }
        }
        @keyframes mascotBounce {
            0%, 100% { transform: translateY(0) rotate(-2deg); }
            50% { transform: translateY(-9px) rotate(2deg); }
        }
        @keyframes mascotWiggle {
            0%, 100% { transform: rotate(0) scale(1); }
            50% { transform: rotate(-5deg) scale(1.06); }
        }
        @keyframes surprised {
            from { transform: scale(.94) rotate(-5deg); }
            to { transform: scale(1.12) rotate(5deg); }
        }
        @keyframes alertBounce {
            from { transform: translateY(2px) rotate(-7deg) scale(.96); }
            to { transform: translateY(-5px) rotate(7deg) scale(1.08); }
        }
        @keyframes twinkle {
            0%, 100% { opacity: .35; transform: scale(.8) rotate(0); }
            50% { opacity: 1; transform: scale(1.2) rotate(20deg); }
        }
        @media (max-width: 650px) {
            .topbar h1 { font-size: 24px; }
            .status-card { min-height: 185px; padding: 23px; border-radius: 24px; }
            .status-icon { width: 86px; height: 86px; border-radius: 28px; }
            .status-icon::before { font-size: 48px; }
            .status-card h2 { font-size: 24px; }
            .sensor-card { border-radius: 21px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }

    
        /* TYPOGRAPHY + CUSTOM VECTOR ICONS */
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=Quicksand:wght@500;600;700&display=swap');

        body { font-family: 'Nunito', 'Segoe UI', sans-serif; }
        h1, h2, h3, h4, .brand h2, .status-card h2, .sensor-value {
            font-family: 'Quicksand', 'Nunito', sans-serif;
            font-weight: 800;
        }
        .brand-icon svg {
            width: 31px; height: 31px;
            fill: none; stroke: #5c8968; stroke-width: 3;
            stroke-linecap: round; stroke-linejoin: round;
        }
        .brand-icon svg .dot { stroke-width: 5; }
        .nav-icon {
            width: 21px; height: 21px; display: inline-grid;
            place-items: center; vertical-align: middle; margin-right: 8px;
            color: currentColor;
        }
        .nav-icon svg {
            width: 20px; height: 20px; fill: none; stroke: currentColor;
            stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
        }
        .menu a { display: flex; align-items: center; }
        .sensor-icon svg {
            width: 30px; height: 30px; fill: none; stroke: #668c6d;
            stroke-width: 3; stroke-linecap: round; stroke-linejoin: round;
        }
        .sensor-card:nth-child(2) .sensor-icon svg { stroke: #d28b63; }
        .status-icon {
            display: grid; place-items: center;
            width: 142px; height: 142px; border-radius: 38px;
            background: rgba(255,255,255,.74);
            box-shadow: 0 14px 28px rgba(82,105,81,.12), inset 0 0 0 1px rgba(255,255,255,.9);
            animation: mascotFloat 3.5s ease-in-out infinite;
        }
        .mascot-svg {
            width: 116px; height: 116px; overflow: visible;
            animation: mascotWiggle 4s ease-in-out infinite;
        }
        .mascot-roof {
            fill: none; stroke: #6e9b76; stroke-width: 9;
            stroke-linecap: round; stroke-linejoin: round;
        }
        .mascot-body {
            fill: #fffdf5; stroke: #6e9b76; stroke-width: 6;
            stroke-linejoin: round;
        }
        .mascot-door { fill: #dcebdc; stroke: #6e9b76; stroke-width: 4; }
        .mascot-eye { fill: #42594a; stroke: #42594a; stroke-width: 3; stroke-linecap: round; }
        .mascot-smile { fill: none; stroke: #42594a; stroke-width: 4; stroke-linecap: round; }
        .mascot-mouth { fill: #d98582; stroke: #42594a; stroke-width: 3; }
        .mascot-cloud { fill: #fff; stroke: #d99b5c; stroke-width: 3; stroke-linecap: round; }
        .mascot-flame { fill: #f4a05e; stroke: #dc795e; stroke-width: 3; stroke-linejoin: round; }
        .mascot-sparkle { fill: none; stroke: #e5bd62; stroke-width: 4; stroke-linecap: round; }
        .mascot-gas .mascot-roof { stroke: #c79553; }
        .mascot-gas .mascot-body { stroke: #c79553; }
        .mascot-gas .mascot-door { stroke: #c79553; fill: #ffedcf; }
        .mascot-danger .mascot-roof, .mascot-danger .mascot-body { stroke: #c87578; }
        .mascot-danger .mascot-door { stroke: #c87578; fill: #ffe0df; }
        .mascot-danger .mascot-eye { stroke: #a94f59; }
        .status-card.api .status-icon { animation: dangerFloat .65s ease-in-out infinite alternate; }
        .status-card.gas .status-icon { animation: mascotFloat 1.2s ease-in-out infinite; }
        @keyframes mascotFloat {
            0%,100% { transform: translateY(0) rotate(-2deg); }
            50% { transform: translateY(-8px) rotate(2deg); }
        }
        @keyframes dangerFloat {
            from { transform: translateY(1px) rotate(-3deg); }
            to { transform: translateY(-5px) rotate(3deg); }
        }
        @media (max-width: 650px) {
            .status-icon { width: 92px; height: 92px; border-radius: 27px; }
            .mascot-svg { width: 78px; height: 78px; }
            .nav-icon { margin-right: 5px; }
        }


        /* SUPER CUTE PASTEL PLAYFUL SKIN — visual only */
        :root { --ink:#536078; --mint:#ccefe2; --pink:#ffe0e9; --lilac:#e9e2ff; --butter:#fff0c9; }
        body {
            font-family:'Nunito','Segoe UI',sans-serif;
            color:var(--ink);
            background:
              radial-gradient(circle at 8% 8%,rgba(255,218,232,.72) 0 105px,transparent 107px),
              radial-gradient(circle at 94% 84%,rgba(215,235,255,.72) 0 145px,transparent 147px),
              #fff9f7;
        }
        .sidebar {
            background:linear-gradient(180deg,#fff 0%,#fff7fb 55%,#f6f5ff 100%);
            border-right:2px dashed #eadff0;
            box-shadow:8px 0 30px rgba(153,129,164,.06);
        }
        .brand { gap:13px; margin-bottom:42px; }
        .brand-icon {
            width:52px;height:52px;border-radius:19px;
            background:linear-gradient(145deg,#d9f7eb,#e7e0ff 72%);
            box-shadow:0 7px 0 #d8d4ed,0 10px 20px rgba(155,137,184,.15);
            transform:rotate(-5deg);
        }
        .brand-icon svg { stroke:#718c9a; width:34px;height:34px; }
        .brand h2 { color:#64718a; letter-spacing:.2px; }
        .brand p { color:#b09eae; font-weight:700; }
        .menu-title { color:#b4a4b8; font-weight:900; letter-spacing:1.6px; }
        .menu { gap:10px; }
        .menu a {
            border:1.5px solid transparent; border-radius:17px; padding:14px 15px;
            color:#8792a7; font-weight:750; transition:all .22s ease;
        }
        .menu a:hover { background:#fff; border-color:#f4dce8; transform:translateX(4px); }
        .menu a.active {
            color:#697b91; background:linear-gradient(100deg,#e0f8ee,#f2eaff);
            border-color:#d9e9e8; box-shadow:0 5px 0 #e6e1f0;
        }
        .sidebar-info {
            background:linear-gradient(145deg,#fff0f5,#f0edff);
            border:1.5px dashed #e5cfe3; border-radius:20px; color:#988ca6;
            font-weight:650; position:relative;
        }
        .sidebar-info::before { content:'✦  little reminder'; display:block; color:#c18da9; font-size:11px; font-weight:900; margin-bottom:5px; }
        .main { padding-top:38px; }
        .topbar h1 { color:#63728b; font-size:29px; letter-spacing:-.7px; }
        .topbar p { color:#a6a0b1; font-weight:650; }
        .connection,.sound-button {
            border:1.5px solid #dceee7; border-radius:17px; padding:11px 16px;
            background:#effbf5; color:#6d9b87; font-weight:850;
            box-shadow:0 4px 0 #dcefe5; transition:transform .2s,box-shadow .2s;
        }
        .sound-button { background:#fff0f5; border-color:#f4dce7; color:#bd829c; box-shadow:0 4px 0 #f2dce7; }
        .sound-button:hover { background:#ffe5ee; transform:translateY(-2px); }
        .status-card {
            position:relative; overflow:hidden; border:2px solid rgba(255,255,255,.9);
            border-radius:30px; padding:32px 35px;
            background:linear-gradient(115deg,#dff8eb 0%,#e8f5ff 58%,#f2eaff 100%);
            box-shadow:0 9px 0 #e4e4ee,0 18px 34px rgba(119,137,159,.10);
        }
        .status-card::before { content:'✦'; position:absolute; right:190px; top:22px; color:#fff; font-size:27px; opacity:.95; animation:twinkle 2s ease-in-out infinite; }
        .status-card::after { content:'•'; position:absolute; right:155px; bottom:22px; color:#fff; font-size:38px; animation:twinkle 2.7s ease-in-out infinite .4s; }
        .status-label { color:#8d9bad; font-weight:900; letter-spacing:1.5px; text-transform:uppercase; font-size:11px; }
        .status-card h2 { color:#6b9a83; font-size:34px; }
        .status-card p { color:#8797a5; font-weight:650; }
        .status-icon {
            width:150px;height:150px;border-radius:42px;
            background:linear-gradient(145deg,#fff 0%,#fff8fc 100%);
            border:3px solid rgba(255,255,255,.95);
            box-shadow:0 8px 0 rgba(177,188,204,.25),0 15px 30px rgba(120,142,160,.15);
        }
        .mascot-svg { filter:drop-shadow(0 5px 2px rgba(103,129,132,.12)); }
        .status-card.gas { background:linear-gradient(115deg,#fff1d9,#ffebed 58%,#fff5e9); border-color:#fff; box-shadow:0 9px 0 #f2e3dd,0 18px 34px rgba(180,139,111,.10); }
        .status-card.gas h2 { color:#c99459; }
        .status-card.api { background:linear-gradient(115deg,#ffe3e8,#f5e5ff 60%,#ffe9e9); border-color:#fff; box-shadow:0 9px 0 #eedee9,0 18px 34px rgba(180,125,145,.12); }
        .status-card.api h2 { color:#c8798c; }
        .section-heading h3 { color:#66758d; font-size:19px; }
        .section-heading span { color:#aaa2b2; font-weight:700; }
        .sensor-grid { gap:20px; }
        .sensor-card,.history-card {
            background:rgba(255,255,255,.92); border:2px solid #fff;
            border-radius:25px; box-shadow:0 7px 0 #eeeaf2,0 14px 28px rgba(126,132,159,.07);
            transition:transform .22s ease,box-shadow .22s ease;
        }
        .sensor-card { position:relative; overflow:hidden; }
        .sensor-card::after { content:'✿'; position:absolute; right:16px; top:12px; color:#f3d8e4; font-size:19px; }
        .sensor-card:hover,.history-card:hover { transform:translateY(-4px); box-shadow:0 10px 0 #eeeaf2,0 18px 30px rgba(126,132,159,.10); }
        .sensor-icon { border-radius:19px; background:linear-gradient(145deg,#e1f8ed,#e9e4ff); box-shadow:0 4px 0 #e2e4ed; }
        .sensor-card:nth-child(2) .sensor-icon { background:linear-gradient(145deg,#fff0dc,#ffe2e8); }
        .sensor-value { color:#66758d; }
        .sensor-unit { color:#a7a2b2; font-weight:750; }
        .history-card { padding:22px; }
        .history-item { border-bottom:1px dashed #eee5ef; }
        .history-status { border-radius:30px; padding:7px 12px; background:#eff9f3; color:#78a38b; }
        .empty { color:#aaa2b2; }
        .footer { color:#b1a8b6; font-weight:700; }
        @keyframes twinkle { 0%,100%{opacity:.45;transform:scale(.85) rotate(0)} 50%{opacity:1;transform:scale(1.2) rotate(18deg)} }
        @keyframes cuteBob { 0%,100%{transform:translateY(0) rotate(-2deg)} 50%{transform:translateY(-9px) rotate(2deg)} }
        .status-icon { animation:cuteBob 3s ease-in-out infinite; }
        @media(max-width:650px) {
            .main { padding:23px 17px; }
            .topbar h1 { font-size:24px; }
            .status-card { padding:22px; }
            .status-card::before { right:120px; }
            .status-icon { width:95px;height:95px;border-radius:29px; }
            .mascot-svg { width:79px;height:79px; }
        }

    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon" aria-label="FireGuard"><svg viewBox="0 0 64 64" aria-hidden="true"><path d="M8 29 32 9l24 20" /><path d="M15 27v27h34V27" /><path d="M26 54V37h12v17" /><path d="M43 16h6v9" /><path d="M21 31h.1M43 31h.1" class="dot"/></svg></div>
            <div>
                <h2>FireGuard</h2>
                <p>Sistem Pemantauan Kebakaran</p>
            </div>
        </div>

        <p class="menu-title">Menu Utama</p>

        <nav class="menu">
            <a href="/" class="active"><span class="nav-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/></svg></span> Dashboard</a>
            <a href="#sensor"><span class="nav-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v2M5.6 5.6 7 7M3 12h2m14 0h2m-2.6-6.4L17 7"/><path d="M7 17a7 7 0 1 1 10 0l-1.2 1.2V21H8.2v-2.8z"/><path d="M9 21h6"/></svg></span> Data Sensor</a>
            <a href="#riwayat"><span class="nav-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12a9 9 0 1 0 2.6-6.4L3 8"/><path d="M3 3v5h5m4-1v5l3 2"/></svg></span> Riwayat</a>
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

            <div class="status-icon" id="statusIcon" aria-label="Ilustrasi kondisi"><svg class="mascot-svg" viewBox="0 0 160 160" aria-hidden="true"><path class="mascot-roof" d="M27 73 80 29l53 44" /><path class="mascot-body" d="M39 68v61h82V68" /><path class="mascot-door" d="M68 129V94h24v35" /><circle class="mascot-eye" cx="65" cy="84" r="4"/><circle class="mascot-eye" cx="95" cy="84" r="4"/><path class="mascot-smile" d="M69 101q11 12 22 0"/></svg></div>
        </section>

        <section id="sensor">
            <div class="section-heading">
                <h3>Pemantauan Sensor</h3>
                <span>Data terbaru</span>
            </div>

            <div class="sensor-grid">

                <div class="sensor-card">
                    <div class="sensor-top">
                        <div class="sensor-icon" aria-label="Sensor gas"><svg viewBox="0 0 64 64" aria-hidden="true"><path d="M18 48c-8-5-7-17 1-21-2 7 4 8 5 3 2-8 8-13 16-18-2 10 9 15 9 27 0 9-7 16-17 16-5 0-10-2-14-7Z"/><path d="M27 47c-3-5 1-10 6-14 0 6 7 8 5 14-1 4-8 5-11 0Z"/></svg></div>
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
                        <div class="sensor-icon" aria-label="Sensor api"><svg viewBox="0 0 64 64" aria-hidden="true"><path d="M33 7c3 12-7 14-5 24 2-3 5-5 8-7 1 7 11 11 11 21a16 16 0 0 1-32 0c0-9 6-15 10-22 1 8 4 9 5 10 3-8 1-16 3-26Z"/><path d="M31 54c-5-4-3-10 2-15 0 5 7 7 5 12-1 4-4 5-7 3Z"/></svg></div>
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
        if (status === 'api') {
            return `<svg class="mascot-svg mascot-danger" viewBox="0 0 160 160" aria-hidden="true">
                <path class="mascot-roof" d="M27 73 80 29l53 44"/>
                <path class="mascot-body" d="M39 68v61h82V68"/>
                <path class="mascot-door" d="M68 129V94h24v35"/>
                <path class="mascot-eye" d="m59 82 9 8m0-8-9 8m31-8 9 8m0-8-9 8"/>
                <path class="mascot-mouth" d="M72 108q8-12 16 0"/>
                <path class="mascot-flame" d="M120 44q-8-13 2-24 0 9 8 12 8 9 0 17"/>
            </svg>`;
        }
        if (status === 'gas') {
            return `<svg class="mascot-svg mascot-gas" viewBox="0 0 160 160" aria-hidden="true">
                <path class="mascot-roof" d="M27 73 80 29l53 44"/>
                <path class="mascot-body" d="M39 68v61h82V68"/>
                <path class="mascot-door" d="M68 129V94h24v35"/>
                <circle class="mascot-eye" cx="65" cy="84" r="4"/>
                <circle class="mascot-eye" cx="95" cy="84" r="4"/>
                <ellipse class="mascot-mouth" cx="80" cy="103" rx="6" ry="9"/>
                <path class="mascot-cloud" d="M20 48q-9-9 1-17 1-12 14-9 9 2 7 12 11 8 1 16"/>
                <path class="mascot-cloud" d="M119 34q-7-7 1-13 1-9 10-7 7 2 5 9 8 6 1 11"/>
            </svg>`;
        }
        return `<svg class="mascot-svg mascot-safe" viewBox="0 0 160 160" aria-hidden="true">
            <path class="mascot-roof" d="M27 73 80 29l53 44"/>
            <path class="mascot-body" d="M39 68v61h82V68"/>
            <path class="mascot-door" d="M68 129V94h24v35"/>
            <circle class="mascot-eye" cx="65" cy="84" r="4"/>
            <circle class="mascot-eye" cx="95" cy="84" r="4"/>
            <path class="mascot-smile" d="M69 101q11 12 22 0"/>
            <path class="mascot-sparkle" d="M23 42v14m-7-7h14m94-24v13m-6-6h12"/>
        </svg>`;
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

            document.getElementById('statusIcon').innerHTML =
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
