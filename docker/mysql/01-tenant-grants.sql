-- Allow the app user to work with Stancl tenant databases (local Docker MySQL).
GRANT CREATE ON *.* TO 'Mata3em'@'%';
GRANT ALL PRIVILEGES ON `tenant_%`.* TO 'Mata3em'@'%';
FLUSH PRIVILEGES;
