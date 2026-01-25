-- Update admin roles
-- admin@balaiindustri.go.id should be 'superadmin'
-- adminberitabbkkp@gmail.com should be 'media'

-- Check current admins
SELECT id, name, email, role FROM admins;

-- Update roles
UPDATE admins SET role = 'superadmin' WHERE email = 'admin@balaiindustri.go.id';
UPDATE admins SET role = 'media' WHERE email = 'adminberitabbkkp@gmail.com';

-- Verify updates
SELECT id, name, email, role FROM admins;
