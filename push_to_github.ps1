$git = 'C:\Program Files\Microsoft Visual Studio\2022\Community\Common7\IDE\CommonExtensions\Microsoft\TeamFoundation\Team Explorer\Git\cmd\git.exe'
$repo = 'c:\xampp\htdocs\TugasUas-jihan'
$log = Join-Path $repo '.git_push_log.txt'
Set-Location $repo
"Starting git push process" | Set-Content $log
"Git path exists: $([System.IO.File]::Exists($git))" | Add-Content $log
if (-not (Test-Path '.git')) {
  & $git init 2>&1 | Add-Content $log
}
& $git config user.name 'Jihan' 2>&1 | Add-Content $log
& $git config user.email 'jihan@example.com' 2>&1 | Add-Content $log
@('.env','.vendor/','.node_modules/','public/hot','public/storage','storage/*.key','storage/logs/','storage/framework/cache/','storage/framework/sessions/','storage/framework/views/') | Set-Content '.gitignore'
& $git add . 2>&1 | Add-Content $log
$commitResult = & $git commit -m 'Initial commit' 2>&1
$commitResult | Add-Content $log
$remotes = & $git remote
if ($remotes -eq $null -or $remotes.Count -eq 0) {
  & $git remote add origin 'https://github.com/fybf26y5gg-debug/TugasUas-Jihan.git' 2>&1 | Add-Content $log
}
& $git branch -M main 2>&1 | Add-Content $log
$pushResult = & $git push -u origin main 2>&1
$pushResult | Add-Content $log
"Finished" | Add-Content $log
