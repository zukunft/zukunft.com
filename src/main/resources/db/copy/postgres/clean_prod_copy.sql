-- remove the personal data of prod from a copy of its database before the copy is used as the test database
-- executed by script/copy_prod_db.sh in one transaction, so that a copy is either clean or not used;
-- without change log, because the change log of the copy has the same personal data

-- the users whose contact data is replaced: all but the admins and the users of the program, which have a code id
CREATE TEMPORARY TABLE clean_users AS
SELECT u.user_id,
       'user_' || u.user_id || '@test.invalid'     AS test_email,
       host('2001:db8::'::inet + u.user_id)        AS test_ip
  FROM users u
 WHERE COALESCE(u.code_id, '') = ''
   AND NOT EXISTS (SELECT 1
                     FROM user_profiles p
                    WHERE p.user_profile_id = u.user_profile_id
                      AND p.code_id = 'admin');

-- the name of a user without login is the ip address and a name can be an email
UPDATE users u
   SET user_name         = CASE
                               WHEN u.user_name = u.ip_address THEN c.test_ip
                               WHEN u.user_name LIKE '%@%' THEN c.test_email
                               ELSE u.user_name END,
       ip_address        = CASE WHEN u.ip_address <> '' THEN c.test_ip END,
       email             = CASE WHEN u.email <> '' THEN c.test_email END,
       email_alternative = NULL,
       first_name        = NULL,
       last_name         = NULL,
       mobile_number     = NULL,
       official_id       = NULL
  FROM clean_users c
 WHERE c.user_id = u.user_id;

-- the passwords and keys of all users but the admins
UPDATE users u
   SET password           = NULL,
       activation_key     = NULL,
       activation_timeout = NULL
 WHERE NOT EXISTS (SELECT 1
                     FROM user_profiles p
                    WHERE p.user_profile_id = u.user_profile_id
                      AND p.code_id = 'admin');

-- the same data in the change log
UPDATE changes c
   SET old_value = NULL,
       new_value = NULL
  FROM change_fields f
  JOIN change_tables t ON t.change_table_id = f.table_id
 WHERE c.change_field_id = f.change_field_id
   AND t.change_table_name = 'users'
   AND f.change_field_name IN ('user_name', 'ip_address', 'password', 'email', 'email_alternative', 'first_name',
                               'last_name', 'mobile_number', 'activation_key', 'official_id');

-- the system log has e.g. the name typed at a failed login; the pages of the caches are created again
TRUNCATE sessions, sys_log, db_caches, db_cache_pages;

-- the open jobs, so that test never executes a job of prod
DELETE FROM jobs
 WHERE job_status_id NOT IN (SELECT job_status_id FROM job_statuum WHERE code_id IN ('done', 'failed', 'cancelled'));

-- the test scripts stop on a database of prod (test_app::start)
UPDATE config SET value = 'test' WHERE code_id = 'environment';
INSERT INTO config (code_id, value)
SELECT 'environment', 'test'
 WHERE NOT EXISTS (SELECT 1 FROM config WHERE code_id = 'environment');
