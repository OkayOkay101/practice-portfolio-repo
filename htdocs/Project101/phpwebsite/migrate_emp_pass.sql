-- Project101: widen emp_pass so it can hold password_hash() output.
-- Run once on the live database (phpMyAdmin > SQL). Safe to re-run.
-- Existing MD5 values keep working; each one is upgraded to password_hash
-- the next time that employee logs in (see chk.php).
ALTER TABLE `employee` MODIFY `emp_pass` VARCHAR(255) NOT NULL;
