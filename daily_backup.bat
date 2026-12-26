@echo off
E:
chdir E:\IIS\Daily_SQL_Backup
C:\Users\INDSEARCH\anaconda3\python E:\IIS\daily_backup.py
for /f %%i in ('powershell -NoProfile -Command "Get-Date -Format yyyy-MM-dd"') do set foldername=%%i
mkdir "%foldername%"
chdir "%foldername%"
move "C:\Users\INDSEARCH\Downloads\indsearch*.sql"
chdir C:\

