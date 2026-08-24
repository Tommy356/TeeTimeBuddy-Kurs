#!/usr/bin/env python3
"""
TeeTimeBuddy — SFTP-Deployment
Liest Zugangsdaten aus .env, lädt alle relevanten Dateien auf den Server.
Aufruf: python3 deploy.py [--dry-run]
"""

import os
import sys
from pathlib import Path

try:
    import paramiko
except ImportError:
    print('❌  paramiko fehlt. Bitte installieren: pip3 install paramiko')
    sys.exit(1)

# ── Konfiguration ──────────────────────────────────────────────────────────────

BASE_DIR = Path(__file__).parent

# Verzeichnisse/Dateien, die NICHT hochgeladen werden
EXCLUDE = {
    # Versionskontrolle / IDE
    '.git', '.DS_Store', '__pycache__', '.vscode',
    # Serverseitige Konfiguration — nicht überschreiben!
    'config.php',        # lokale XAMPP-Credentials, Server hat eigene Version
    'config_remote.php', # serverseitige Konfiguration
    # Deployment-Dateien
    'deploy.py', '.env', '.env.example', '.gitignore',
    # Entwicklungs- und Lernmaterial — nicht auf Produktionsserver
    'archive', 'practice', 'seed', 'Prompts', 'TestsAndChecks',
    # Dokumentation und DB-Schemata (Sicherheitsrisiko wenn öffentlich erreichbar)
    'docs', 'db',
    # Work-in-progress Assets und Quell-Brandassets
    'images/WorkingOn',
    'assets/img/brand-assets',
    # Stray-Dateien
    'default_2.jpeg',
}

# uploads/-Inhalt NICHT hochladen (Nutzerdaten bleiben auf dem Server),
# aber die Verzeichnisstruktur muss existieren
UPLOAD_DIRS_ONLY = {'uploads'}

# Punkt-Dateien werden sonst pauschal übersprungen (siehe collect_files) —
# .htaccess ist aber eine Server-Konfigurationsdatei, kein Junk, und muss
# auch innerhalb von UPLOAD_DIRS_ONLY-Verzeichnissen mit hochgeladen werden.
DOTFILE_ALLOWLIST = {'.htaccess'}

# ── .env laden ─────────────────────────────────────────────────────────────────

def load_env():
    env_file = BASE_DIR / '.env'
    if not env_file.exists():
        print('❌  .env nicht gefunden. Kopiere .env.example → .env und trage deine Daten ein.')
        sys.exit(1)
    config = {}
    for line in env_file.read_text().splitlines():
        line = line.strip()
        if line and not line.startswith('#') and '=' in line:
            k, _, v = line.partition('=')
            config[k.strip()] = v.strip()
    # SFTP-Keys haben Priorität, FTP-Keys als Fallback
    for sftp_key, ftp_key in [('SFTP_HOST','FTP_HOST'), ('SFTP_USER','FTP_USER'),
                                ('SFTP_PASS','FTP_PASS'), ('SFTP_REMOTE_DIR','FTP_REMOTE_DIR'),
                                ('SFTP_PORT','FTP_PORT')]:
        if ftp_key in config and sftp_key not in config:
            config[sftp_key] = config[ftp_key]
    required = ['SFTP_HOST', 'SFTP_USER', 'SFTP_PASS', 'SFTP_REMOTE_DIR']
    for key in required:
        if not config.get(key):
            print(f'❌  {key} fehlt in .env')
            sys.exit(1)
    return config

# ── Hilfsfunktionen ────────────────────────────────────────────────────────────

def is_excluded(rel: Path) -> bool:
    parts = rel.parts
    for ex in EXCLUDE:
        ex_parts = Path(ex).parts
        if parts[:len(ex_parts)] == ex_parts:
            return True
    return False

def is_dirs_only(rel: Path) -> bool:
    rel_str = rel.as_posix()
    for d in UPLOAD_DIRS_ONLY:
        if rel_str == d or rel_str.startswith(d + '/'):
            return True
    return False

def ensure_remote_dir(sftp, remote_path: str):
    """Erstellt remote-Verzeichnis rekursiv falls es nicht existiert."""
    parts = [p for p in remote_path.split('/') if p]
    current = ''
    for part in parts:
        current += '/' + part
        try:
            sftp.stat(current)
        except FileNotFoundError:
            try:
                sftp.mkdir(current)
            except Exception:
                pass

def collect_files():
    files = []
    dirs_to_create = set()

    for root, dirnames, filenames in os.walk(BASE_DIR):
        root_path = Path(root)
        rel_root = root_path.relative_to(BASE_DIR)

        dirnames[:] = [
            d for d in dirnames
            if not is_excluded(rel_root / d)
        ]

        for filename in filenames:
            if filename.startswith('.') and filename not in DOTFILE_ALLOWLIST:
                continue
            rel = rel_root / filename
            if is_excluded(rel):
                continue
            if is_dirs_only(rel) and filename not in DOTFILE_ALLOWLIST:
                dirs_to_create.add(rel_root.as_posix())
                continue
            files.append((str(root_path / filename), rel.as_posix()))

    dirs_to_create.add('uploads/profile_pics')
    dirs_to_create.add('uploads/club_logos')

    return files, dirs_to_create

# ── Haupt-Deployment ───────────────────────────────────────────────────────────

def deploy(dry_run=False):
    config = load_env()
    host       = config['SFTP_HOST']
    user       = config['SFTP_USER']
    password   = config['SFTP_PASS']
    remote_dir = config['SFTP_REMOTE_DIR'].rstrip('/')
    port       = int(config.get('SFTP_PORT', 22))

    print(f'\n🚀  TeeTimeBuddy SFTP-Deploy {"(DRY RUN)" if dry_run else ""}')
    print(f'    Host:   {host}:{port}')
    print(f'    User:   {user}')
    print(f'    Ziel:   {remote_dir}')
    print()

    files, dirs_to_create = collect_files()
    print(f'📦  {len(files)} Dateien gefunden, {len(dirs_to_create)} Verzeichnisse sicherstellen\n')

    if dry_run:
        print('── Dateien (dry run) ──────────────────────────────────────')
        for _, rel in sorted(files):
            print(f'  {rel}')
        print('\n── Verzeichnisse anlegen ──────────────────────────────────')
        for d in sorted(dirs_to_create):
            print(f'  {remote_dir}/{d}')
        print('\nDry run abgeschlossen — keine Änderungen vorgenommen.')
        return

    # SFTP verbinden
    try:
        transport = paramiko.Transport((host, port))
        transport.connect(username=user, password=password)
        sftp = paramiko.SFTPClient.from_transport(transport)
        print(f'✅  SFTP-Verbindung hergestellt\n')
    except Exception as e:
        print(f'❌  Verbindung fehlgeschlagen: {e}')
        sys.exit(1)

    # Verzeichnisse anlegen
    print('📁  Erstelle Verzeichnisstruktur …')
    for d in sorted(dirs_to_create):
        remote_path = f'{remote_dir}/{d}'
        ensure_remote_dir(sftp, remote_path)
        print(f'    ✓ {d}')

    # Dateien hochladen
    print(f'\n📤  Lade {len(files)} Dateien hoch …\n')
    errors = []
    for i, (local, rel) in enumerate(sorted(files), 1):
        remote_path = f'{remote_dir}/{rel}'
        remote_folder = '/'.join(remote_path.split('/')[:-1])
        ensure_remote_dir(sftp, remote_folder)
        try:
            sftp.put(local, remote_path)
            size = os.path.getsize(local)
            print(f'  [{i:3}/{len(files)}] {rel} ({size:,} Bytes)')
        except Exception as e:
            print(f'  [{i:3}/{len(files)}] ❌ FEHLER: {rel} — {e}')
            errors.append((rel, str(e)))

    sftp.close()
    transport.close()

    print(f'\n{"─"*60}')
    if errors:
        print(f'⚠️   {len(errors)} Fehler:')
        for rel, err in errors:
            print(f'    {rel}: {err}')
    else:
        print(f'✅  Deployment abgeschlossen — {len(files)} Dateien hochgeladen.')
    print(f'    Seite: https://www.teetimebuddy.de\n')

# ── Entry Point ────────────────────────────────────────────────────────────────

if __name__ == '__main__':
    dry_run = '--dry-run' in sys.argv
    deploy(dry_run=dry_run)
