# Laboratory 29: Database Backup and Recovery

## Objective

Back up the Hospital Management System database, restore it into a separate test
database, and verify that patient, admission, treatment, and billing records
were recovered.

## Requirements

- XAMPP with MySQL running
- phpMyAdmin (usually `http://localhost/phpmyadmin`)
- The HMS database, normally named `hms_db`
- A backup location outside the web root, such as `C:\xampp\hms-backups`

> **Protect patient data:** Use test data for this exercise. Treat database
> exports as sensitive: keep them outside `htdocs`, restrict access, and store
> an additional copy only on an approved encrypted drive or secure storage.
> Never commit a backup to Git or upload it to a public service.

## Procedure

### 1. Prepare the database

1. Start Apache and MySQL from the XAMPP Control Panel.
2. Open phpMyAdmin and select `hms_db`.
3. Confirm that the database contains the HMS tables, including `patients`,
   `admissions`, `treatments`, and `bills`.
4. For a consistent backup, pause changes to the HMS while exporting.

### 2. Create and verify a backup

1. In File Explorer, create `C:\xampp\hms-backups`. This is outside
   `C:\xampp\htdocs`, so the backup is not served as a website file.
2. In phpMyAdmin, select `hms_db` and open **Export**.
3. Choose **Custom** export and select all tables.
4. Keep the export format as **SQL** and include both table structure and data.
   If the database uses routines, triggers, or events, include them as well.
5. Leave **Add CREATE DATABASE / USE statement** unchecked. This allows the
   same export to be imported into the isolated test database below.
6. Click **Export** and save the file in `C:\xampp\hms-backups`, for example
   `hms_db_2026-11-21.sql`.
7. Confirm that the file exists and is not empty. Keep the original export
   unchanged.

### 3. Record the original record counts

1. In phpMyAdmin, select `hms_db` and open the **SQL** tab.
2. Run this query and record the four counts:

   ```sql
   SELECT 'patients' AS table_name, COUNT(*) AS record_count FROM patients
   UNION ALL
   SELECT 'admissions', COUNT(*) FROM admissions
   UNION ALL
   SELECT 'treatments', COUNT(*) FROM treatments
   UNION ALL
   SELECT 'bills', COUNT(*) FROM bills;
   ```

### 4. Restore the backup to a separate test database

1. In phpMyAdmin, open the **SQL** tab and create a disposable test database:

   ```sql
   CREATE DATABASE hms_db_restore_test
     CHARACTER SET utf8mb4
     COLLATE utf8mb4_general_ci;
   ```

2. Select `hms_db_restore_test` in the database list.
3. Open **Import**, choose the `.sql` backup from
   `C:\xampp\hms-backups`, keep the format as **SQL**, and click **Import**.
4. Confirm that phpMyAdmin reports a successful import and that the four HMS
   tables are present.
5. Select `hms_db_restore_test`, open **SQL**, and run the count query from
   Step 3 again. Compare every count with the original `hms_db` counts. They
   should match.
6. If the database has records, inspect a known patient and related admission,
   treatment, and bill in the restored database. Do not copy real patient
   details into the lab report.

### 5. Simulate data loss and recover the test database

> **Safety check:** The next commands delete only the disposable
> `hms_db_restore_test` database. Do not change the database name to `hms_db`.
> Never simulate data loss against the working HMS database.

1. In phpMyAdmin's **SQL** tab, run:

   ```sql
   DROP DATABASE hms_db_restore_test;
   ```

2. Recreate the empty test database using the `CREATE DATABASE` statement in
   Step 4.
3. Select `hms_db_restore_test` and import the same backup file again.
4. Run the four-table count query against the restored test database.
5. Confirm the counts match those recorded from `hms_db` and inspect the same
   test records again.

### 6. Secure the backup and document the result

1. Restrict access to `C:\xampp\hms-backups` to the appropriate users.
2. Keep a second copy in approved encrypted storage, separate from the
   computer running XAMPP.
3. Record the backup filename, date and time, source database, test database,
   whether import succeeded, and whether all four record counts matched.
4. Keep the report free of patient names, contact details, and other personal
   health information.
5. After recording the results, remove the disposable test database if it is
   no longer needed:

   ```sql
   DROP DATABASE hms_db_restore_test;
   ```

## Expected result

An SQL backup is stored outside the web root, and a recovery test restores
patient, admission, treatment, and billing data into a separate database. The
record counts match the original database, and the recovery steps are
documented.

## Troubleshooting

- **Import file is too large:** Increase phpMyAdmin's upload limit or use the
  MySQL command-line client with an administrator. Do not edit the original
  backup to work around an import error.
- **Unknown database or table errors:** Confirm that the test database is
  selected before importing and that **Add CREATE DATABASE / USE statement**
  was unchecked during export.
- **Counts differ:** Do not call the recovery test successful. Check the
  phpMyAdmin import result for errors, create a fresh test database, and repeat
  the import from the unchanged backup.
