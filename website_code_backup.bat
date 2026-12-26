# Run wincsp to take back up of indsearch.ac website data 

@echo off
setlocal

:: 1. Configuration - Update these details
set "HOST=indsearch.ac"
set "USER=u5ukijxx8qvu"
set "PASS=Bavdhan2025@"
set "REMOTE_DIR=/public_html"
set "LOCAL_BACKUP_ROOT=E:\IIS\PHP_source_code"
set "WINSCP_PATH=C:\Program Files (x86)\WinSCP\WinSCP.com"

:: 2. Set destination directory
set "DEST_DIR=%LOCAL_BACKUP_ROOT%"

# if not exist "%DEST_DIR%" mkdir "%DEST_DIR%"

:: 3. Run WinSCP to download files recursively
echo Starting backup to %DEST_DIR%...

"%WINSCP_PATH%" ^
  /log="E:\IIS\backup_log.txt" /ini=nul ^
  /command ^
    "open ftp://%USER%:%PASS%@%HOST%/ -passive=on" ^
    "synchronize local -criteria=either ""%DEST_DIR%"" ""%REMOTE_DIR%""" ^
    "exit"

:: 4. Check if backup succeeded
if %ERRORLEVEL% equ 0 (
    echo Backup completed successfully!
) else (
    echo Backup failed! Check backup_log.txt for details.
)

endlocal
