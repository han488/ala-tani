# TODO: Implementasi Sistem ACC Booking Admin

Status: In Progress

## Steps from Approved Plan:

### 1. Update Database Schema
- [x] ALTER TABLE peminjaman MODIFY status ENUM('booking', 'dipinjam', 'dikembalikan', 'rejected') DEFAULT 'booking'; (Added to SQL script)
- Add index if needed.

### 2. Create admin/booking.php
- [x] New file: List peminjaman with approve/reject buttons. (created)
- [x] Handle POST approve: status='dipinjam'
- [x] Handle POST reject: status='rejected', stok++

### 3. Update admin/dashboard.php
- [x] Add stats for rejected. (updated)
- [x] Add card/link to Kelola Booking (admin/booking.php) (updated)

### 4. Test Flow
- [ ] User submit booking → check pending.
- [ ] Admin approve → status dipinjam, stok remains -1.
- [ ] Admin reject → status rejected, stok restore.
- [ ] Check user history shows statuses.

### 5. Optional Polish
- [ ] User dashboard: better status badges.
- [ ] Notifications? (future)

Next step: Test flow (manual: re-import db_alat_tani.sql in phpMyAdmin).

