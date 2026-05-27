# os-tro



# make dump of db
- sqlite3 data/ostro_db.sqlite .dump > data/ostro_db_dump.sql 
- gzip -f data/ostro_db_dump.sql

# code for db dump recreate
- rm -f data/ostro_db.sqlite /////
- sqlite3 data/ostro_db.sqlite < data/ostro_db_dump.sql