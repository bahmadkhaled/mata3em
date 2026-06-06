-- Allow the app user to work with Stancl tenant databases (local Docker MySQL).
GRANT CREATE ON *.* TO 'moviyum'@'%';
GRANT ALL PRIVILEGES ON `tenant_%`.* TO 'moviyum'@'%';
FLUSH PRIVILEGES;
