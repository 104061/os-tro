# os-tro


# code for db dump 
rm -f data/ostro_db.sqlite
sqlite3 data/ostro_db.sqlite < data/ostro_db_dump.sql