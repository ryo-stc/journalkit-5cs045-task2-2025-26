# Test log

| ID | Section | Case | Expected | Result | Date |
|----|---------|------|----------|--------|------|
| DB-01 | 0 Database | Insert a transaction_type with a non-existent category_id (25) | Rejected by foreign key (#1452) | PASS | 2026-11-05 |
| DB-02 | 0 Database | Delete an account whose line is used | Blocked by foreign key (#1451) | PASS | 2026-11-05 |
| DB-03 | 0 Database | Delete a transaction_type, and then check its lines | Line is removed by ON DELETE CASCADE | PASS | 2026-11-05 |
| DB-04 | 0 Database | Insert a line with side = 'sideways' | Rejected (#1265 Data truncated) | PASS | 2026-11-05 |
| DB-05 | 0 Database | Insert an account with a name that already exists | Rejected by UNIQUE key (#1062) | PASS | 2026-11-05 |

Note: DB-01 to DB-05 were run manually in phpMyAdmin and written up afterwards.