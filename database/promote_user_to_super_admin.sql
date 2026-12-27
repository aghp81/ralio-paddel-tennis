-- Run this in phpMyAdmin after selecting the Ralio database.
-- Replace the placeholder with the exact phone stored in users.phone.

SET @target_phone = 'REPLACE_WITH_USER_PHONE';

-- Ensure the role exists when this script is used with an older database.
INSERT IGNORE INTO roles (id, code, title)
VALUES ('77777777-7777-4777-8777-777777777777', 'super_admin', 'مدیر ارشد');

-- Assign super_admin to the selected account.
INSERT IGNORE INTO user_roles (user_id, role_id)
SELECT u.id, r.id
FROM users u
INNER JOIN roles r ON r.code = 'super_admin'
WHERE u.phone = @target_phone;

-- Restore the full permission set if the role-permission seed was not imported.
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
CROSS JOIN permissions p
WHERE r.code = 'super_admin';
