WA GATEWAY (whatsapp-web.js)

1. Salin .env.example menjadi .env, lalu ubah API_KEY (bebas, bikin yang sulit ditebak).
2. Jalankan:  npm install   lalu   npm start
   (atau klik dua kali start-gateway.bat)
3. Buka http://127.0.0.1:3000/?key=ISI_API_KEY_KAMU
4. Scan QR: WhatsApp > Perangkat tertaut > Tautkan perangkat.
5. Tes kirim pesan lewat form di halaman itu.

Endpoint (semua butuh header x-api-key):
  GET  /status   -> status, QR, nomor
  POST /send     -> {"phone":"628123...","message":"halo"}
  POST /logout
  POST /restart
