@echo off
setlocal
set GIT_EXE="C:\Program Files\Microsoft Visual Studio\2022\Community\Common7\IDE\CommonExtensions\Microsoft\TeamFoundation\Team Explorer\Git\cmd\git.exe"
set REPO_DIR=c:\xampp\htdocs\TugasUas-jihan
set LOG_FILE=%REPO_DIR%\push_log.txt
cd /d %REPO_DIR%
(
  echo Starting
  echo Repo dir: %REPO_DIR%
  %GIT_EXE% --version
  echo.
  if not exist .git (
    %GIT_EXE% init
  )
  %GIT_EXE% config user.name Jihan
  %GIT_EXE% config user.email jihan@example.com
  echo. > .gitignore
  echo .env >> .gitignore
  echo .vendor/ >> .gitignore
  echo node_modules/ >> .gitignore
  echo public/hot >> .gitignore
  echo public/storage >> .gitignore
  echo storage/*.key >> .gitignore
  echo storage/logs/ >> .gitignore
  echo storage/framework/cache/ >> .gitignore
  echo storage/framework/sessions/ >> .gitignore
  echo storage/framework/views/ >> .gitignore
  %GIT_EXE% add .
  %GIT_EXE% commit -m "Initial commit"
  %GIT_EXE% branch -M main
  %GIT_EXE% remote remove origin 2>nul
  %GIT_EXE% remote add origin https://github.com/fybf26y5gg-debug/TugasUas-Jihan.git
  echo.
  echo Pushing...
  %GIT_EXE% push -u origin main
) > %LOG_FILE% 2>&1
exit /b 0
