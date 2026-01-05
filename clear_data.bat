@echo off
mysql -h 127.0.0.1 -u root -p "" si_inventaris -e "TRUNCATE TABLE log_aktivitas; TRUNCATE TABLE barang;"
echo.
echo Berhasil menghapus semua data dari:
echo - log_aktivitas
echo - barang
echo.
echo Sistem siap untuk input data baru!
pause
