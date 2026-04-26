-- Mengambil jumlah absen berdasarkan status
SELECT 
    COUNT(*) AS total,
    status 
FROM inputabsen 
GROUP BY status;
