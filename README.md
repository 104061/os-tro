# os-tro

# make dump of db
- macOS/Linux:
  - sqlite3 data/ostro_db.sqlite .dump > data/ostro_db_dump.sql
  - gzip -f data/ostro_db_dump.sql
- Windows (PowerShell):
  - sqlite3 data\ostro_db.sqlite .dump > data\ostro_db_dump.sql

# code for db dump recreate
- macOS/Linux:
  - rm -f data/ostro_db.sqlite
  - sqlite3 data/ostro_db.sqlite < data/ostro_db_dump.sql
- Windows (PowerShell):
  - Remove-Item -Force .\data\ostro_db.sqlite
  - Get-Content data\ostro_db_dump.sql | sqlite3 data\ostro_db.sqlite
